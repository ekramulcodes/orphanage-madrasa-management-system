<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\CmsPage;
use App\Models\User;
use Database\Seeders\BranchSeeder;
use Database\Seeders\ModuleSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SettingsSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionAndTwoFactorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            BranchSeeder::class,
            ModuleSeeder::class,
            RolePermissionSeeder::class,
            SettingsSeeder::class,
        ]);
    }

    public function test_all_eleven_roles_are_seeded_and_donor_guardian_blocked_from_admin_panel(): void
    {
        $expectedRoles = [
            'Super Admin', 'Principal', 'Committee Member', 'Accountant',
            'Admission Officer', 'Teacher', 'Hostel Superintendent',
            'Storekeeper', 'Donation Collector', 'Donor', 'Guardian',
        ];

        foreach ($expectedRoles as $role) {
            $this->assertTrue(Role::query()->where('name', $role)->exists(), "Role missing: {$role}");
        }

        $panel = Filament::getPanel('admin');

        $donor = User::factory()->create(['is_active' => true]);
        $donor->assignRole('Donor');
        $this->assertFalse($donor->canAccessPanel($panel));

        $guardian = User::factory()->create(['is_active' => true]);
        $guardian->assignRole('Guardian');
        $this->assertFalse($guardian->canAccessPanel($panel));

        $accountant = User::factory()->create(['is_active' => true]);
        $accountant->assignRole('Accountant');
        $this->assertTrue($accountant->canAccessPanel($panel));
    }

    public function test_committee_member_is_read_only_and_cannot_create_cms_pages(): void
    {
        $committee = User::factory()->create(['is_active' => true]);
        $committee->assignRole('Committee Member');

        $this->assertFalse($committee->can('create', CmsPage::class));
        $this->assertFalse($committee->can('system.settings.manage'));
        $this->assertTrue($committee->can('reports.view'));
    }

    public function test_mandatory_2fa_redirects_accountant_without_2fa_and_allows_when_configured(): void
    {
        $branch = Branch::query()->firstOrFail();

        $accountant = User::factory()->create([
            'branch_id' => $branch->id,
            'is_active' => true,
        ]);
        $accountant->assignRole('Accountant');

        // Without 2FA secret, accessing /admin redirects to /admin/profile to set up TOTP 2FA
        $this->actingAs($accountant)
            ->get('/admin')
            ->assertRedirect('/admin/profile');

        // Once 2FA secret is configured, accessing /admin succeeds
        $accountant->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $this->actingAs($accountant->fresh())
            ->get('/admin')
            ->assertOk();
    }
}
