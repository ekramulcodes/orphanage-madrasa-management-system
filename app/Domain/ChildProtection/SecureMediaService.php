<?php

declare(strict_types=1);

namespace App\Domain\ChildProtection;

use App\Models\PrivateMedia;
use App\Models\SensitiveFileAccessLog;
use App\Models\User;
use App\Support\BranchContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Enforces mandatory child protection rules for all sensitive files & photos:
 * - Strips EXIF metadata and converts uploaded images to WebP.
 * - Stores exclusively on the private filesystem disk (never publicly reachable).
 * - Serves only via short-lived signed URLs after policy checks.
 * - Logs every view/download to sensitive_file_access_logs.
 */
final class SecureMediaService
{
    /** @var array<int, string> */
    private const array ALLOWED_IMAGE_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    /** @var array<int, string> */
    private const array ALLOWED_DOCUMENT_MIMES = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public function storePrivateUpload(
        UploadedFile $file,
        ?Model $mediable = null,
        string $collection = 'documents',
        bool $requiresConsent = true,
        ?User $uploader = null,
        ?int $branchId = null,
    ): PrivateMedia {
        $mime = (string) ($file->getMimeType() ?? $file->getClientMimeType());

        if (! in_array($mime, self::ALLOWED_DOCUMENT_MIMES, true)) {
            throw new InvalidArgumentException("Unsupported private file MIME type: {$mime}");
        }

        $uuid = (string) Str::uuid();
        $isImage = in_array($mime, self::ALLOWED_IMAGE_MIMES, true);
        $directory = 'protected/'.trim($collection, '/').'/'.now()->format('Y/m');
        $exifStripped = false;

        if ($isImage) {
            $binary = $this->stripExifAndConvertToWebp($file->getRealPath());
            $path = "{$directory}/{$uuid}.webp";
            Storage::disk('private')->put($path, $binary);
            $storedMime = 'image/webp';
            $sizeBytes = strlen($binary);
            $exifStripped = true;
        } else {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $path = "{$directory}/{$uuid}.{$ext}";
            Storage::disk('private')->putFileAs($directory, $file, "{$uuid}.{$ext}");
            $storedMime = $mime;
            $sizeBytes = (int) ($file->getSize() ?: 0);
        }

        return PrivateMedia::query()->create([
            'uuid' => $uuid,
            'branch_id' => $branchId ?? app(BranchContext::class)->activeBranchId(),
            'mediable_type' => $mediable?->getMorphClass(),
            'mediable_id' => $mediable?->getKey(),
            'collection' => $collection,
            'disk' => 'private',
            'path' => $path,
            'original_name' => Str::limit($file->getClientOriginalName(), 240, ''),
            'mime_type' => $storedMime,
            'size_bytes' => $sizeBytes,
            'exif_stripped' => $exifStripped,
            'requires_consent' => $requiresConsent,
            'uploaded_by' => $uploader?->id,
        ]);
    }

    /**
     * Strip EXIF metadata from any public CMS image and convert to WebP on the public disk.
     */
    public function storePublicWebpImage(UploadedFile $file, string $directory = 'cms'): string
    {
        $mime = (string) ($file->getMimeType() ?? $file->getClientMimeType());

        if (! in_array($mime, self::ALLOWED_IMAGE_MIMES, true)) {
            throw new InvalidArgumentException("Unsupported public image MIME type: {$mime}");
        }

        $binary = $this->stripExifAndConvertToWebp($file->getRealPath(), maxWidth: 1600);
        $path = trim($directory, '/').'/'.Str::uuid().'.webp';
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    public function stripExifAndConvertToWebp(string $absolutePath, int $maxWidth = 1400, int $quality = 82): string
    {
        $manager = ImageManager::usingDriver(GdDriver::class);
        $image = $manager->decodePath($absolutePath);

        if ($image->width() > $maxWidth) {
            $image->scaleDown(width: $maxWidth);
        }

        // Re-encoding to WebP with strip: true strips all EXIF, GPS, camera, and IPTC metadata.
        return $image->encode(new WebpEncoder(quality: $quality, strip: true))->toString();
    }

    public function temporarySignedUrl(PrivateMedia $media, int $minutes = 15, bool $download = false): string
    {
        return URL::temporarySignedRoute(
            'secure-media.show',
            now()->addMinutes($minutes),
            array_filter([
                'media' => $media->uuid,
                'download' => $download ? 1 : null,
            ])
        );
    }

    public function streamAndLog(
        PrivateMedia $media,
        ?User $viewer,
        Request $request,
        bool $download = false,
    ): StreamedResponse {
        SensitiveFileAccessLog::query()->create([
            'private_media_id' => $media->id,
            'user_id' => $viewer?->id,
            'action' => $download ? 'download' : 'view',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
            'viewed_at' => now(),
        ]);

        $disk = Storage::disk($media->disk);

        if (! $disk->exists($media->path)) {
            abort(404);
        }

        if ($download) {
            return $disk->download($media->path, $media->original_name, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        return $disk->response($media->path, $media->original_name, [
            'Content-Type' => $media->mime_type,
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
