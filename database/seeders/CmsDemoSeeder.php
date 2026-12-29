<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\CmsDownload;
use App\Models\CmsFaq;
use App\Models\CmsGalleryAlbum;
use App\Models\CmsMenu;
use App\Models\CmsPage;
use App\Models\CmsPost;
use App\Models\CmsSlider;
use App\Models\CmsTestimonial;
use App\Models\User;
use App\Support\PdfRenderer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CmsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $mainBranchId = Branch::query()->where('code', 'DHK-MAIN')->value('id');
        $adminId = User::query()->where('email', 'admin@darulihsan.org.bd')->value('id');

        // 1. Header Navigation Menu
        $headerMenu = CmsMenu::query()->firstOrCreate(
            ['location' => 'header'],
            ['name' => 'Main Header Navigation']
        );

        if ($headerMenu->items()->count() === 0) {
            $items = [
                ['label_bn' => 'হোম', 'label_en' => 'Home', 'url' => '/', 'module_key' => null, 'sort_order' => 1],
                ['label_bn' => 'আমাদের সম্পর্কে', 'label_en' => 'About', 'url' => '/about', 'module_key' => null, 'sort_order' => 2],
                ['label_bn' => 'শিক্ষা বিভাগ', 'label_en' => 'Academics', 'url' => '/academics', 'module_key' => 'academics', 'sort_order' => 3],
                ['label_bn' => 'নোটিশ', 'label_en' => 'Notices', 'url' => '/notices', 'module_key' => 'cms', 'sort_order' => 4],
                ['label_bn' => 'সংবাদ', 'label_en' => 'News', 'url' => '/news', 'module_key' => 'cms', 'sort_order' => 5],
                ['label_bn' => 'ডাউনলোড', 'label_en' => 'Downloads', 'url' => '/downloads', 'module_key' => 'cms', 'sort_order' => 6],
                ['label_bn' => 'যোগাযোগ', 'label_en' => 'Contact', 'url' => '/contact', 'module_key' => null, 'sort_order' => 7],
            ];
            foreach ($items as $item) {
                $headerMenu->items()->create($item + ['is_active' => true]);
            }
        }

        // 2. Hero Sliders
        CmsSlider::query()->updateOrCreate(
            ['sort_order' => 1],
            [
                'branch_id' => $mainBranchId,
                'arabic_ayah' => 'وَيَسْأَلُونَكَ عَنِ الْيَتَامَىٰ ۖ قُلْ إِصْلَاحٌ لَّهُمْ خَيْرٌ',
                'title_bn' => 'এতিম শিশুদের মর্যাদাপূর্ণ আশ্রয় ও মানসম্মত দ্বীনি শিক্ষা',
                'title_en' => 'Dignified Care & Quality Islamic Education for Orphan Children',
                'subtitle_bn' => '২০১২ সাল থেকে নূরানী, হিফজ, কিতাব ও সাধারণ শিক্ষার সমন্বয়ে নিরাপদ আবাসন ও পুষ্টিকর খাদ্য নিশ্চিত করে আসছি।',
                'subtitle_en' => 'Providing safe boarding, nutritious meals, and integrated Quranic and general education since 2012.',
                'cta_label_bn' => 'যাকাত হিসাব করুন',
                'cta_label_en' => 'Calculate Zakat',
                'cta_url' => '/zakat-calculator',
                'secondary_cta_label_bn' => 'আমাদের সম্পর্কে জানুন',
                'secondary_cta_label_en' => 'Learn About Us',
                'secondary_cta_url' => '/about',
                'is_active' => true,
            ]
        );

        CmsSlider::query()->updateOrCreate(
            ['sort_order' => 2],
            [
                'branch_id' => $mainBranchId,
                'arabic_ayah' => 'أَنَا وَكَافِلُ الْيَتِيمِ فِي الْجَنَّةِ هَكَذَا',
                'title_bn' => 'স্বচ্ছ তহবিল ব্যবস্থাপনা ও শরিয়াহ-সম্মত যাকাত ব্যয়',
                'title_en' => 'Transparent Fund Governance & Shariah-Compliant Zakat Stewardship',
                'subtitle_bn' => 'যাকাত, ফিতরা, সাদাকাহ, লিল্লাহ ও নির্মাণ তহবিল সম্পূর্ণ আলাদাভাবে সংরক্ষিত ও নিরীক্ষিত হয়।',
                'subtitle_en' => 'Zakat, Fitra, Sadaqah, Lillah, and Construction funds are strictly segregated and audited.',
                'cta_label_bn' => 'যোগাযোগ ও অনুদান হিসাব',
                'cta_label_en' => 'Official Accounts & Contact',
                'cta_url' => '/contact#donate-accounts',
                'secondary_cta_label_bn' => 'শিশু সুরক্ষা নীতি',
                'secondary_cta_label_en' => 'Child Protection Policy',
                'secondary_cta_url' => '/privacy-policy',
                'is_active' => true,
            ]
        );

        // 3. System CMS Pages (About, Academics, Privacy & Child Protection)
        CmsPage::query()->updateOrCreate(
            ['slug' => 'about'],
            [
                'branch_id' => $mainBranchId,
                'title_bn' => 'আমাদের ইতিহাস, লক্ষ্য ও মুহতামিমের বাণী',
                'title_en' => 'Our History, Mission & Message from the Muhtamim',
                'body_bn' => '<h2>প্রতিষ্ঠানের ইতিহাস ও লক্ষ্য</h2><p>দারুল ইহসান এতিমখানা ও মাদ্রাসা ২০১২ সালে ঢাকার মোহাম্মদপুরে ৩৫ জন এতিম সন্তানকে নিয়ে যাত্রা শুরু করে। আমাদের লক্ষ্য প্রতিটি এতিম ও অসহায় শিশুকে মাতৃস্নেহে নিরাপদ আবাসন, বিশুদ্ধ দ্বীনি শিক্ষা এবং যুগের চাহিদা অনুযায়ী সাধারণ শিক্ষায় গড়ে তোলা।</p><h3>মুহতামিমের বাণী</h3><p>আসসালামু আলাইকুম ওয়া রাহমাতুল্লাহ। এতিমদের প্রতিপালন আমাদের ওপর মহান আল্লাহর আমানত। আমরা প্রতিটি শিশুর আত্মমর্যাদা, সুস্বাস্থ্য ও উজ্জ্বল ভবিষ্যৎ রক্ষায় বদ্ধপরিকর। আমাদের সকল আর্থিক হিসাব নিরীক্ষিত ও সর্বসাধারণের জন্য উন্মুক্ত।</p>',
                'body_en' => '<h2>History & Mission</h2><p>Founded in 2012 in Mohammadpur, Dhaka with 35 orphan children, Darul Ihsan Orphanage & Madrasa provides safe residential care, balanced nutrition, authentic Quranic and Islamic education, and essential general subjects.</p><h3>Message from the Principal (Muhtamim)</h3><p>Assalamu Alaikum wa Rahmatullah. Caring for orphans is a sacred trust (Amanah). We uphold every child’s dignity, privacy, and academic excellence while maintaining complete financial transparency.</p>',
                'body_ar' => 'اللَّهُمَّ بَارِكْ لَنَا فِي أَيْتَامِنَا وَطَلَبَةِ الْعِلْمِ وَاجْعَلْهُمْ قُرَّةَ أَعْيُنٍ لِلْأُمَّةِ',
                'is_published' => true,
                'is_system' => true,
            ]
        );

        CmsPage::query()->updateOrCreate(
            ['slug' => 'academics'],
            [
                'branch_id' => $mainBranchId,
                'title_bn' => 'পাঠ্যক্রম, দৈনিক রুটিন ও ছুটি',
                'title_en' => 'Curriculum, Daily Routine & Academic Calendar',
                'body_bn' => '<h3>দৈনিক আবাসিক রুটিন (সংক্ষিপ্ত)</h3><ul><li>ফজর ও সকালের সবক: ভোর ৫:০০ — ৭:৩০</li><li>সকালের নাশতা ও বিশ্রাম: ৭:৩০ — ৮:৩০</li><li>শ্রেণি পাঠদান (কুরআন ও সাধারণ বিষয়): ৮:৩০ — ১:০০</li><li>যুহর, দুপুরের খাবার ও কাইলুলা: ১:০০ — ৩:৩০</li><li>আসর, খেলাধুলা ও মাগরিবের পর মানজিল রিভিশন: ৪:০০ — ৮:৩০</li></ul>',
                'body_en' => '<h3>Daily Residential Routine (Summary)</h3><ul><li>Fajr & Morning Sabak: 5:00 AM – 7:30 AM</li><li>Breakfast & Rest: 7:30 AM – 8:30 AM</li><li>Class Sessions (Islamic & General Subjects): 8:30 AM – 1:00 PM</li><li>Zuhr, Lunch & Midday Rest: 1:00 PM – 3:30 PM</li><li>Asr, Recreation & Evening Manzil Revision: 4:00 PM – 8:30 PM</li></ul>',
                'is_published' => true,
                'is_system' => true,
            ]
        );

        CmsPage::query()->updateOrCreate(
            ['slug' => 'privacy-child-protection'],
            [
                'branch_id' => $mainBranchId,
                'title_bn' => 'গোপনীয়তা ও শিশু সুরক্ষা নীতিমালা',
                'title_en' => 'Privacy & Mandatory Child Protection Policy',
                'body_bn' => '<h2>আমাদের অঙ্গীকার</h2><ul><li>কোনো এতিম শিশুর পূর্ণ নাম, মুখের ছবি, পারিবারিক ঠিকানা, জন্মনিবন্ধন বা স্বাস্থ্য-নথি কখনোই পাবলিক ওয়েবসাইটে প্রকাশ করা হয় না।</li><li>স্পন্সরশিপ (কাফালাত) প্রোফাইলে শুধুমাত্র কোড (যেমন STU-014), বয়সসীমা, শ্রেণি ও পরিচয়-মুক্ত সারসংক্ষেপ দেখানো হয়।</li><li>অভ্যন্তরীণ যেকোনো ছবির জন্য অভিভাবকের লিখিত সম্মতি বাধ্যতামূলক এবং আপলোডের সময় EXIF মেটাডেটা স্বয়ংক্রিয়ভাবে মুছে ফেলা হয়।</li><li>দাতাদের কাছে শিশুর ব্যক্তিগত যোগাযোগের তথ্য প্রদান করা হয় না।</li><li>সকল সংবেদনশীল নথি প্রাইভেট স্টোরেজে সংরক্ষিত এবং প্রতিটি দর্শন অডিট লগে লিপিবদ্ধ হয়।</li></ul>',
                'body_en' => '<h2>Our Mandatory Safeguards</h2><ul><li>We never publish an orphan’s full name, face photo, home address, family history, or medical documents on the public website.</li><li>Public sponsorship profiles display only an anonymized code (e.g., STU-014), age group, class, and a non-identifying summary.</li><li>Any internal photo requires recorded guardian consent, defaults to hidden, and has EXIF metadata automatically stripped on upload.</li><li>Donors never receive a child’s private contact details or direct unmoderated messaging access.</li><li>All sensitive documents are stored privately, served only via short-lived signed URLs, and every view is logged in our audit trail.</li></ul>',
                'is_published' => true,
                'is_system' => true,
            ]
        );

        // 4. Notices, News & Events
        $posts = [
            [
                'type' => CmsPost::TYPE_NOTICE,
                'slug' => 'new-academic-year-admission-notice-2027',
                'title_bn' => 'নতুন শিক্ষাবর্ষে এতিম ও সাধারণ বিভাগে ভর্তি বিজ্ঞপ্তি',
                'title_en' => 'Admission Notice for New Academic Session (Orphan & General)',
                'excerpt_bn' => 'নূরানী, নাযেরা, হিফজ ও কিতাব বিভাগে সীমিত আসনে ভর্তি আবেদন গ্রহণ চলছে। এতিম শিক্ষার্থীদের জন্য সম্পূর্ণ ফ্রি আবাসন ও শিক্ষা।',
                'excerpt_en' => 'Applications are open for Nurani, Nazera, Hifz, and Kitab departments. Full Lillah boarding and education are free for eligible orphan children.',
                'body_bn' => '<p>আগামী শিক্ষাবর্ষে নতুন ছাত্র ভর্তির জন্য আবেদন গ্রহণ শুরু হয়েছে। এতিম শিক্ষার্থীদের জন্য লিল্লাহ বোর্ডিং, খাবার, পোশাক ও চিকিৎসা সম্পূর্ণ বিনামূল্যে প্রদান করা হয়।</p>',
                'body_en' => '<p>Applications for the upcoming academic year are now open. Eligible orphan children receive 100% free boarding, meals, clothing, and tuition through our Lillah Boarding fund.</p>',
                'is_pinned' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'type' => CmsPost::TYPE_NOTICE,
                'slug' => 'ramadan-zakat-nisab-update',
                'title_bn' => 'হালনাগাদ স্বর্ণ ও রূপার যাকাত নিসাব হার প্রকাশিত',
                'title_en' => 'Updated Gold & Silver Zakat Nisab Rates Published',
                'excerpt_bn' => 'আমাদের অনলাইন যাকাত ক্যালকুলেটরে বর্তমান বাজারদর অনুযায়ী নিসাব হার হালনাগাদ করা হয়েছে।',
                'excerpt_en' => 'Current BAJUS gold and silver market rates have been updated in our Zakat Calculator.',
                'body_bn' => '<p>সম্মানিত দাতাবৃন্দ এখন আমাদের ওয়েবসাইটের যাকাত ক্যালকুলেটর ব্যবহার করে সহজেই বাৎসরিক যাকাত হিসাব করতে পারবেন।</p>',
                'body_en' => '<p>Donors can now calculate their annual Zakat obligation accurately using our updated nisab rates.</p>',
                'is_pinned' => false,
                'published_at' => now()->subDays(5),
            ],
            [
                'type' => CmsPost::TYPE_NEWS,
                'slug' => 'annual-hifz-dastarbandi-ceremony',
                'title_bn' => 'বার্ষিক পাগড়ি প্রদান ও দোয়া মাহফিল সম্পন্ন',
                'title_en' => 'Annual Hifz Completion & Dua Ceremony Held',
                'excerpt_bn' => 'আলহামদুলিল্লাহ, এ বছর আমাদের দুই শাখা থেকে ১৮ জন ছাত্র পূর্ণ কুরআন হিফজ সম্পন্ন করেছে।',
                'excerpt_en' => 'Alhamdulillah, 18 students across our two campuses completed memorization of the Holy Quran this year.',
                'body_bn' => '<p>অভিভাবক, শিক্ষকমণ্ডলী ও এলাকার গণ্যমান্য ব্যক্তিবর্গের উপস্থিতিতে শান্ত ও ভাবগম্ভীর পরিবেশে বার্ষিক পাগড়ি প্রদান ও দোয়া মাহফিল অনুষ্ঠিত হয়।</p>',
                'body_en' => '<p>The annual completion ceremony was held with prayers, academic awards, and warm participation from guardians and local scholars.</p>',
                'is_pinned' => false,
                'published_at' => now()->subDays(8),
            ],
            [
                'type' => CmsPost::TYPE_EVENT,
                'slug' => 'annual-waaz-and-orphan-dua-mahfil',
                'title_bn' => 'বার্ষিক ইসলামী মহাসম্মেলন ও এতিমদের জন্য দোয়া মাহফিল',
                'title_en' => 'Annual Islamic Conference & Special Dua Mahfil',
                'excerpt_bn' => 'মাদ্রাসা প্রাঙ্গণে বাদ আসর থেকে দেশবরেণ্য ওলামায়ে কেরামের বয়ান ও বিশেষ দোয়া।',
                'excerpt_en' => 'Join respected scholars at our main campus courtyard after Asr for reminders and Dua.',
                'body_bn' => '<p>সকল শুভাকাঙ্ক্ষী, অভিভাবক ও এলাকাবাসীকে বার্ষিক দোয়া মাহফিলে উপস্থিত থাকার জন্য বিনীত আহ্বান জানানো যাচ্ছে।</p>',
                'body_en' => '<p>All well-wishers, guardians, and community members are warmly invited to attend our annual Dua Mahfil.</p>',
                'event_starts_at' => now()->addDays(15)->setTime(16, 0),
                'event_location_bn' => 'মূল ক্যাম্পাস প্রাঙ্গণ, মোহাম্মদপুর, ঢাকা',
                'event_location_en' => 'Main Campus Courtyard, Mohammadpur, Dhaka',
                'is_pinned' => false,
                'published_at' => now()->subDay(),
            ],
        ];

        foreach ($posts as $post) {
            CmsPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post + ['branch_id' => $mainBranchId, 'is_published' => true, 'author_id' => $adminId]
            );
        }

        // 5. Child-Safe Campus Gallery Album
        CmsGalleryAlbum::query()->updateOrCreate(
            ['slug' => 'campus-and-library'],
            [
                'branch_id' => $mainBranchId,
                'title_bn' => 'মসজিদ, গ্রন্থাগার ও পাঠদান কক্ষ',
                'title_en' => 'Mosque, Library & Classrooms',
                'description_bn' => 'শিশু সুরক্ষা নীতি মেনে কেবল ক্যাম্পাস অবকাঠামো ও গ্রন্থাগারের ছবি সংরক্ষিত।',
                'description_en' => 'Campus facilities and library spaces curated strictly under our Child Protection Policy.',
                'child_safe_verified' => true,
                'is_published' => true,
                'sort_order' => 1,
            ]
        );

        // 6. FAQs
        $faqs = [
            [
                'category' => 'zakat',
                'question_bn' => 'আমার যাকাতের টাকা কি মাদ্রাসার ভবন নির্মাণে ব্যয় হয়?',
                'question_en' => 'Is my Zakat ever spent on building construction or utilities?',
                'answer_bn' => 'না। আমাদের হিসাব ব্যবস্থায় যাকাত তহবিল সম্পূর্ণ আলাদাভাবে সংরক্ষিত থাকে এবং শরিয়াহ নিয়ম অনুযায়ী কেবল হকদার এতিম ও দরিদ্র ছাত্রদের তামলিক (খাবার, পোশাক, চিকিৎসা ও শিক্ষা উপকরণ) খাতেই ব্যয় করা হয়।',
                'answer_en' => 'No. Our accounting engine strictly isolates Zakat funds and blocks spending outside scholar-approved eligible heads for qualifying orphans and poor students.',
                'sort_order' => 1,
            ],
            [
                'category' => 'sponsorship',
                'question_bn' => 'ওয়েবসাইটে এতিম শিশুদের ছবি ও পূর্ণ নাম দেওয়া হয় না কেন?',
                'question_en' => 'Why are orphan photos and full names not displayed publicly?',
                'answer_bn' => 'প্রতিটি শিশুর আত্মমর্যাদা ও নিরাপত্তা আমাদের প্রথম অগ্রাধিকার। তাই আমরা কোড নম্বর ও পরিচয়-মুক্ত তথ্য ব্যবহার করি।',
                'answer_en' => 'Every child’s dignity and safety come first. We strictly use anonymized codes and curated non-identifying summaries.',
                'sort_order' => 2,
            ],
            [
                'category' => 'admission',
                'question_bn' => 'এতিম শিশু ভর্তির জন্য কী কী কাগজপত্র প্রয়োজন?',
                'question_en' => 'What documents are required for orphan admission?',
                'answer_bn' => 'জন্মনিবন্ধন সনদ, অভিভাবকের জাতীয় পরিচয়পত্র (NID) এবং পিতা/মাতার মৃত্যুসনদ (প্রযোজ্য ক্ষেত্রে)। সকল নথি সুরক্ষিত প্রাইভেট স্টোরেজে সংরক্ষিত থাকে।',
                'answer_en' => 'Birth registration certificate, guardian NID copy, and death certificate where applicable. All files are stored privately and never shared publicly.',
                'sort_order' => 3,
            ],
        ];

        foreach ($faqs as $faq) {
            CmsFaq::query()->updateOrCreate(
                ['question_en' => $faq['question_en']],
                $faq + ['is_published' => true]
            );
        }

        // 7. Testimonials
        $testimonials = [
            [
                'author_name_bn' => 'ডা. মাহফুজুর রহমান',
                'author_name_en' => 'Dr. Mahfuzur Rahman',
                'author_role_bn' => 'নিয়মিত দাতা ও শুভাকাঙ্ক্ষী',
                'author_role_en' => 'Regular Donor & Well-Wisher',
                'quote_bn' => 'এতিম শিশুদের মর্যাদা রক্ষা করে এত স্বচ্ছ ও শরিয়াহ-সম্মত তহবিল পরিচালনা বাংলাদেশে সত্যিই প্রশংসনীয়।',
                'quote_en' => 'Protecting every orphan’s dignity while maintaining full Shariah-compliant financial transparency is truly inspiring.',
                'sort_order' => 1,
            ],
            [
                'author_name_bn' => 'মোঃ সাইফুল ইসলাম',
                'author_name_en' => 'Md. Saiful Islam',
                'author_role_bn' => 'অভিভাবক (হিফজ বিভাগ)',
                'author_role_en' => 'Guardian (Hifz Department)',
                'quote_bn' => 'দৈনিক হিফজ তদারকি ও শিক্ষকদের স্নেহময় আচরণে আমার সন্তান অল্প সময়েই চমৎকার উন্নতি করেছে।',
                'quote_en' => 'Thanks to daily Hifz supervision and caring teachers, my child has made remarkable progress.',
                'sort_order' => 2,
            ],
        ];

        foreach ($testimonials as $t) {
            CmsTestimonial::query()->updateOrCreate(
                ['author_name_en' => $t['author_name_en']],
                $t + ['is_published' => true]
            );
        }

        // 8. Sample Bangla+Arabic PDF Prospectus Download (generated with mPDF!)
        $pdfPath = 'cms/downloads/madrasa-prospectus-2027.pdf';
        if (! Storage::disk('public')->exists($pdfPath)) {
            $html = '<html lang="bn"><body style="font-family: hindsiliguri, sans-serif; color: #1B2A24;">'
                .'<div style="text-align:center; border-bottom: 2px solid #0F4C3A; padding-bottom: 10px;">'
                .'<p style="font-family: amiri, serif; font-size: 18pt; color: #0F4C3A;" dir="rtl">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>'
                .'<h1 style="color:#0F4C3A; margin: 4px 0;">দারুল ইহসান এতিমখানা ও মাদ্রাসা</h1>'
                .'<p>Darul Ihsan Orphanage &amp; Madrasa — Prospectus 2027</p>'
                .'</div>'
                .'<h3>আমাদের বিভাগসমূহ</h3>'
                .'<ul><li>নূরানী ও মক্তব বিভাগ</li><li>নাযেরা বিভাগ</li><li>হিফজুল কুরআন বিভাগ</li><li>কিতাব ও সাধারণ শিক্ষা বিভাগ</li></ul>'
                .'<p><strong>শিশু সুরক্ষা অঙ্গীকার:</strong> প্রতিটি এতিম সন্তানের মর্যাদা ও গোপনীয়তা আমাদের সর্বোচ্চ অগ্রাধিকার।</p>'
                .'</body></html>';

            $binary = app(PdfRenderer::class)->renderHtml($html);
            Storage::disk('public')->put($pdfPath, $binary);
        }

        CmsDownload::query()->updateOrCreate(
            ['file_path' => $pdfPath],
            [
                'branch_id' => $mainBranchId,
                'category' => 'prospectus',
                'title_bn' => 'মাদ্রাসা পরিচিতি ও ভর্তি প্রসপেক্টাস ২০২৭ (PDF)',
                'title_en' => 'Madrasa Prospectus & Admission Guide 2027 (PDF)',
                'description_bn' => 'বিভাগসমূহ, আবাসিক নিয়মাবলি ও ভর্তি নির্দেশিকা।',
                'description_en' => 'Departments, boarding guidelines, and admission instructions.',
                'file_size_bytes' => Storage::disk('public')->size($pdfPath),
                'is_published' => true,
            ]
        );
    }
}
