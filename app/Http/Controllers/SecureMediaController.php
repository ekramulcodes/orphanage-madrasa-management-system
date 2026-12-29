<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\ChildProtection\SecureMediaService;
use App\Models\PrivateMedia;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Serves private/sensitive files exclusively over valid signed URLs after strict Policy authorization,
 * logging every view/download to sensitive_file_access_logs.
 */
class SecureMediaController extends Controller
{
    public function __construct(private readonly SecureMediaService $mediaService) {}

    public function show(Request $request, PrivateMedia $media): StreamedResponse
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user === null) {
            abort(403);
        }

        Gate::forUser($user)->authorize('view', $media);

        return $this->mediaService->streamAndLog(
            media: $media,
            viewer: $user,
            request: $request,
            download: $request->boolean('download'),
        );
    }
}
