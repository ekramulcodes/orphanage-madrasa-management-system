<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Filament\Resources\CmsPostResource;
use App\Models\User;
use App\Support\ModuleRegistry;
use Database\Seeders\BranchSeeder;
use Database\Seeders\CmsDemoSeeder;
use Database\Seeders\ModuleSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\SettingsSeeder;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleToggleTest extends TestCase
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
            CmsDemoSeeder::class,
        ]);
    }

    public function test_disabling_cms_module_hides_routes_and_filament_resources(): void
    {
        $this->get('/notices')->assertOk();

        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole('Super Admin');
        $this->actingAs($admin);

        $this->assertTrue(CmsPostResource::canAccess());

        app(ModuleRegistry::class)->setEnabled('cms', false);

        $this->get('/notices')->assertNotFound();
        $this->assertFalse(CmsPostResource::canAccess());
        $this->assertFalse(CmsPostResource::shouldRegisterNavigation());
    }

    public function test_cannot_disable_module_with_enabled_dependents(): void
    {
        $this->expectException(DomainException::class);

        // donations depends on donors
        app(ModuleRegistry::class)->setEnabled('donors', false);
    }

    public function test_cannot_disable_core_system_module(): void
    {
        $this->expectException(DomainException::class);

        app(ModuleRegistry::class)->setEnabled('system', false);
    }
}
