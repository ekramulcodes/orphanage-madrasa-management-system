<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $moduleCrudKeys = [
            'students', 'academics', 'exams', 'attendance', 'hostel', 'kitchen', 'health',
            'donors', 'donations', 'collectors', 'sponsorship', 'campaigns', 'inventory',
            'accounting', 'staff', 'fees', 'assets', 'library', 'communication', 'cms', 'reports',
        ];

        $allPermissions = [
            'system.branches.view', 'system.branches.create', 'system.branches.update', 'system.branches.delete',
            'system.users.view', 'system.users.create', 'system.users.update', 'system.users.delete',
            'system.settings.manage',
            'system.modules.manage',
            'system.roles.manage',
            'system.audit.view',
            'system.backups.manage',
            'child_protection.view_sensitive_files',
            'child_protection.manage_sensitive_files',
            'donations.approve',
            'accounting.approve_vouchers',
            'accounting.reverse_entries',
            'exams.publish_lock',
            'sponsorship.approve_reports',
        ];

        foreach ($moduleCrudKeys as $mod) {
            foreach (['view', 'create', 'update', 'delete'] as $action) {
                $allPermissions[] = "{$mod}.{$action}";
            }
        }

        foreach ($allPermissions as $name) {
            Permission::query()->firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $roleMatrix = [
            'Super Admin' => $allPermissions,
            'Principal' => array_values(array_diff($allPermissions, [
                'system.modules.manage',
                'system.roles.manage',
                'system.backups.manage',
            ])),
            'Committee Member' => [
                'students.view', 'academics.view', 'exams.view', 'attendance.view',
                'hostel.view', 'kitchen.view', 'donors.view', 'donations.view',
                'collectors.view', 'sponsorship.view', 'campaigns.view', 'inventory.view',
                'accounting.view', 'staff.view', 'fees.view', 'assets.view',
                'library.view', 'reports.view', 'system.audit.view',
            ],
            'Accountant' => [
                'students.view', 'kitchen.view', 'donors.view', 'donors.create', 'donors.update',
                'donations.view', 'donations.create', 'donations.update', 'donations.approve',
                'collectors.view', 'collectors.create', 'collectors.update',
                'sponsorship.view', 'sponsorship.update', 'campaigns.view', 'inventory.view',
                'accounting.view', 'accounting.create', 'accounting.update', 'accounting.reverse_entries',
                'staff.view', 'staff.update', 'fees.view', 'fees.create', 'fees.update',
                'assets.view', 'assets.create', 'assets.update',
                'communication.view', 'communication.create', 'reports.view',
            ],
            'Admission Officer' => [
                'students.view', 'students.create', 'students.update',
                'academics.view', 'hostel.view', 'fees.view',
                'communication.view', 'communication.create',
                'child_protection.view_sensitive_files', 'child_protection.manage_sensitive_files',
                'reports.view',
            ],
            'Teacher' => [
                'students.view',
                'academics.view', 'academics.create', 'academics.update',
                'exams.view', 'exams.create', 'exams.update',
                'attendance.view', 'attendance.create', 'attendance.update',
                'sponsorship.view', 'sponsorship.create', 'sponsorship.update',
                'library.view', 'library.create', 'library.update',
                'reports.view',
            ],
            'Hostel Superintendent' => [
                'students.view',
                'attendance.view', 'attendance.create', 'attendance.update',
                'hostel.view', 'hostel.create', 'hostel.update', 'hostel.delete',
                'kitchen.view', 'kitchen.create', 'kitchen.update',
                'health.view', 'health.create', 'health.update',
                'inventory.view',
                'communication.view', 'communication.create',
                'child_protection.view_sensitive_files',
                'reports.view',
            ],
            'Storekeeper' => [
                'kitchen.view', 'kitchen.create', 'kitchen.update',
                'inventory.view', 'inventory.create', 'inventory.update', 'inventory.delete',
                'assets.view', 'assets.create', 'assets.update',
                'reports.view',
            ],
            'Donation Collector' => [
                'donors.view', 'donors.create', 'donors.update',
                'donations.view', 'donations.create',
                'collectors.view', 'collectors.create',
                'campaigns.view',
                'inventory.view', 'inventory.create',
                'reports.view',
            ],
            'Donor' => [
                'donors.view',
                'donations.view', 'donations.create',
                'sponsorship.view',
                'campaigns.view',
                'kitchen.view',
            ],
            'Guardian' => [
                'students.view',
                'academics.view',
                'exams.view',
                'attendance.view',
                'hostel.view',
                'health.view',
                'fees.view',
            ],
        ];

        foreach ($roleMatrix as $roleName => $perms) {
            $role = Role::query()->firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($perms);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
