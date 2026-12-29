<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::query()->updateOrCreate(
            ['code' => 'DHK-MAIN'],
            [
                'name_bn' => 'মূল ক্যাম্পাস — মোহাম্মদপুর, ঢাকা',
                'name_en' => 'Main Campus — Mohammadpur, Dhaka',
                'address_bn' => 'বাড়ি ১২, রোড ৪, বসিলা রোড, মোহাম্মদপুর, ঢাকা-১২০৭',
                'address_en' => 'House 12, Road 4, Bosila Road, Mohammadpur, Dhaka-1207',
                'phone' => '+8801711-000111',
                'email' => 'dhaka@darulihsan-madrasa.org.bd',
                'registration_no' => 'DSS-DHK-2012-0482',
                'is_main' => true,
                'is_active' => true,
            ]
        );

        Branch::query()->updateOrCreate(
            ['code' => 'GZP-02'],
            [
                'name_bn' => 'গাজীপুর হিফজ ক্যাম্পাস',
                'name_en' => 'Gazipur Hifz Campus',
                'address_bn' => 'বোর্ড বাজার, গাজীপুর সদর, গাজীপুর-১৭০৪',
                'address_en' => 'Board Bazar, Gazipur Sadar, Gazipur-1704',
                'phone' => '+8801711-000222',
                'email' => 'gazipur@darulihsan-madrasa.org.bd',
                'registration_no' => 'DSS-GZP-2019-0194',
                'is_main' => false,
                'is_active' => true,
            ]
        );
    }
}
