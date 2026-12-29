<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $mainBranch = Branch::query()->where('code', 'DHK-MAIN')->first();
        $gazipurBranch = Branch::query()->where('code', 'GZP-02')->first();

        $users = [
            ['name' => 'Maulana Abdur Rahman (Super Admin)', 'email' => 'admin@darulihsan.org.bd', 'phone' => '01711000001', 'role' => 'Super Admin', 'branch' => $mainBranch, 'all_branches' => true],
            ['name' => 'Mufti Mahmudul Hasan (Muhtamim)', 'email' => 'principal@darulihsan.org.bd', 'phone' => '01711000002', 'role' => 'Principal', 'branch' => $mainBranch, 'all_branches' => true],
            ['name' => 'Haji Shamsul Alam (Committee)', 'email' => 'committee@darulihsan.org.bd', 'phone' => '01711000003', 'role' => 'Committee Member', 'branch' => $mainBranch, 'all_branches' => true],
            ['name' => 'Md. Rafiqul Islam (Accountant)', 'email' => 'accountant@darulihsan.org.bd', 'phone' => '01711000004', 'role' => 'Accountant', 'branch' => $mainBranch, 'all_branches' => false],
            ['name' => 'Maulana Tariqul Islam (Admission)', 'email' => 'admission@darulihsan.org.bd', 'phone' => '01711000005', 'role' => 'Admission Officer', 'branch' => $mainBranch, 'all_branches' => false],
            ['name' => 'Hafez Zakaria (Hifz Teacher)', 'email' => 'teacher@darulihsan.org.bd', 'phone' => '01711000006', 'role' => 'Teacher', 'branch' => $mainBranch, 'all_branches' => false],
            ['name' => 'Maulana Imran Hossain (Hostel Sup.)', 'email' => 'hostel@darulihsan.org.bd', 'phone' => '01711000007', 'role' => 'Hostel Superintendent', 'branch' => $mainBranch, 'all_branches' => false],
            ['name' => 'Md. Kamrul Hasan (Storekeeper)', 'email' => 'store@darulihsan.org.bd', 'phone' => '01711000008', 'role' => 'Storekeeper', 'branch' => $mainBranch, 'all_branches' => false],
            ['name' => 'Md. Mizanur Rahman (Collector)', 'email' => 'collector@darulihsan.org.bd', 'phone' => '01711000009', 'role' => 'Donation Collector', 'branch' => $gazipurBranch ?? $mainBranch, 'all_branches' => false],
            ['name' => 'Engr. Farhan Ahmed (Donor)', 'email' => 'donor@darulihsan.org.bd', 'phone' => '01711000010', 'role' => 'Donor', 'branch' => $mainBranch, 'all_branches' => false],
            ['name' => 'Mrs. Rahima Begum (Guardian)', 'email' => 'guardian@darulihsan.org.bd', 'phone' => '01711000011', 'role' => 'Guardian', 'branch' => $mainBranch, 'all_branches' => false],
        ];

        foreach ($users as $data) {
            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'branch_id' => $data['branch']?->id,
                    'password' => Hash::make('Password@123'),
                    'locale' => 'bn',
                    'is_active' => true,
                    'can_view_all_branches' => $data['all_branches'],
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$data['role']]);
        }
    }
}
