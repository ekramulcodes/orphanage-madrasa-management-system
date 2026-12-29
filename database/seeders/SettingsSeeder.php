<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ZakatNisabRate;
use App\Support\SettingsManager;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = app(SettingsManager::class);

        $general = [
            'madrasa_name_bn' => 'দারুল ইহসান এতিমখানা ও মাদ্রাসা',
            'madrasa_name_en' => 'Darul Ihsan Orphanage & Madrasa',
            'tagline_bn' => 'এতিমদের আশ্রয়, দ্বীনি শিক্ষা ও মানবসেবার বিশ্বস্ত প্রতিষ্ঠান',
            'tagline_en' => 'A Trusted Home for Orphans, Sacred Knowledge & Dignified Care',
            'address_bn' => 'বাড়ি ১২, রোড ৪, বসিলা রোড, মোহাম্মদপুর, ঢাকা-১২০৭, বাংলাদেশ',
            'address_en' => 'House 12, Road 4, Bosila Road, Mohammadpur, Dhaka-1207, Bangladesh',
            'phone' => '+8801711-000111',
            'whatsapp_number' => '8801711000111',
            'email' => 'info@darulihsan-madrasa.org.bd',
            'dss_registration_no' => 'DSS-DHK-2012-0482',
            'board_affiliation_no' => 'BEFAQ-DHK-09412',
            'map_embed_url' => 'https://www.openstreetmap.org/export/embed.html?bbox=90.3450%2C23.7450%2C90.3700%2C23.7650&layer=mapnik',
        ];

        foreach ($general as $key => $val) {
            $settings->set('general', $key, $val);
        }
        $settings->set('general', 'hijri_date_offset', 0, 'int');

        $settings->set('appearance', 'primary_color', '#0F4C3A');
        $settings->set('appearance', 'accent_color', '#C89B3C');
        $settings->set('appearance', 'bg_color', '#FAF8F5');

        $settings->set('payments', 'bkash_merchant', '01711-000111 (Payment)');
        $settings->set('payments', 'nagad_merchant', '01711-000112 (Merchant)');
        $settings->set('payments', 'rocket_merchant', '01711-000113-4');
        $settings->set('payments', 'bank_account_info_bn', "ইসলামী ব্যাংক বাংলাদেশ পিএলসি\nহিসাবের নাম: দারুল ইহসান এতিমখানা ও মাদ্রাসা\nহিসাব নং: ২০৫০-১২৩৪৫-৬৭৮৯০\nশাখা: মোহাম্মদপুর, ঢাকা");
        $settings->set('payments', 'bank_account_info_en', "Islami Bank Bangladesh PLC\nAccount Name: Darul Ihsan Orphanage & Madrasa\nAccount No: 2050-12345-67890\nBranch: Mohammadpur, Dhaka");

        $settings->set('homepage', 'show_home_stats', true, 'bool');
        $settings->set('homepage', 'stat_orphans', 185, 'int');
        $settings->set('homepage', 'stat_huffaz', 340, 'int');
        $settings->set('homepage', 'stat_teachers', 28, 'int');
        $settings->set('homepage', 'show_home_notices', true, 'bool');
        $settings->set('homepage', 'show_home_news', true, 'bool');
        $settings->set('homepage', 'show_home_gallery', true, 'bool');
        $settings->set('homepage', 'show_home_testimonials', true, 'bool');

        ZakatNisabRate::query()->updateOrCreate(
            ['is_active' => true],
            [
                'gold_price_per_gram_paisa' => 1_240_000, // ৳12,400/g
                'silver_price_per_gram_paisa' => 19_000,  // ৳190/g
                'gold_nisab_grams' => 87.480,
                'silver_nisab_grams' => 612.360,
                'default_basis' => 'silver',
                'source_note_bn' => 'বাংলাদেশ জুয়েলার্স অ্যাসোসিয়েশন (বাজুস) নির্ধারিত ২২ ক্যারেট স্বর্ণ ও রূপার দরের ভিত্তিতে।',
                'source_note_en' => 'Based on BAJUS published 22K gold and silver market rates in Bangladesh.',
                'effective_at' => now(),
            ]
        );
    }
}
