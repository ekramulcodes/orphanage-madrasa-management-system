<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Domain\ChildProtection\SecureMediaService;
use App\Models\Branch;
use App\Models\SensitiveFileAccessLog;
use App\Models\User;
use Database\Seeders\BranchSeeder;
use Database\Seeders\ModuleSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChildProtectionMediaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('private');
        $this->seed([
            BranchSeeder::class,
            ModuleSeeder::class,
            RolePermissionSeeder::class,
        ]);
    }

    public function test_private_image_strips_exif_converts_to_webp_and_audits_authorized_access(): void
    {
        $branch = Branch::query()->where('code', 'DHK-MAIN')->firstOrFail();

        $principal = User::factory()->create(['branch_id' => $branch->id, 'is_active' => true]);
        $principal->assignRole('Principal');

        $donor = User::factory()->create(['branch_id' => $branch->id, 'is_active' => true]);
        $donor->assignRole('Donor');

        $service = app(SecureMediaService::class);
        $upload = UploadedFile::fake()->image('orphan-doc.jpg', 400, 300);

        $media = $service->storePrivateUpload(
            file: $upload,
            collection: 'student_documents',
            requiresConsent: true,
            uploader: $principal,
            branchId: $branch->id,
        );

        $this->assertSame('private', $media->disk);
        $this->assertSame('image/webp', $media->mime_type);
        $this->assertTrue($media->exif_stripped);
        Storage::disk('private')->assertExists($media->path);

        $signedUrl = $service->temporarySignedUrl($media);

        // 1. Unauthenticated visitor cannot access even with a signed URL
        $this->get($signedUrl)->assertRedirect();

        // 2. Unsigned URL is rejected with 403
        $this->actingAs($principal)
            ->get(route('secure-media.show', ['media' => $media->uuid]))
            ->assertForbidden();

        // 3. Donor is strictly denied sensitive child files even with signed URL
        $this->actingAs($donor)
            ->get($signedUrl)
            ->assertForbidden();

        // 4. Authorized Principal succeeds and access is permanently logged
        $this->actingAs($principal)
            ->get($signedUrl)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/webp');

        $this->assertSame(1, SensitiveFileAccessLog::query()
            ->where('private_media_id', $media->id)
            ->where('user_id', $principal->id)
            ->count());
    }

    public function test_branch_restricted_officer_cannot_view_other_branch_private_file(): void
    {
        $dhaka = Branch::query()->where('code', 'DHK-MAIN')->firstOrFail();
        $gazipur = Branch::query()->where('code', 'GZP-02')->firstOrFail();

        $officer = User::factory()->create([
            'branch_id' => $dhaka->id,
            'is_active' => true,
            'can_view_all_branches' => false,
        ]);
        $officer->assignRole('Admission Officer');

        $service = app(SecureMediaService::class);
        $media = $service->storePrivateUpload(
            file: UploadedFile::fake()->create('birth-cert.pdf', 100, 'application/pdf'),
            collection: 'student_documents',
            uploader: $officer,
            branchId: $gazipur->id,
        );

        $signedUrl = $service->temporarySignedUrl($media);

        $this->actingAs($officer)
            ->get($signedUrl)
            ->assertForbidden();
    }
}
