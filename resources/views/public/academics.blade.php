@extends('layouts.public', ['metaTitle' => __('madrasa.app.academics')])

@section('content')
    @php $locale = app()->getLocale(); @endphp

    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4">
            <h1 class="text-3xl font-bold">{{ __('madrasa.app.academics') }}</h1>
            <p class="mt-2 text-emerald-100 text-sm sm:text-base">
                {{ $locale === 'bn' ? 'নূরানী, নাযেরা, হিফজ, কিতাব ও সাধারণ শিক্ষার সমন্বিত পাঠ্যক্রম' : 'Integrated Nurani, Nazera, Hifz, Kitab & General Education Curriculum' }}
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-10 space-y-10">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @php
                $departments = [
                    ['bn' => 'নূরানী ও মক্তব বিভাগ', 'en' => 'Nurani & Maktab', 'ar' => 'قسم النوراني', 'desc_bn' => 'বিশুদ্ধ তাজবিদ, আরবি বর্ণমালা, দোয়া-মাসআলা ও প্রাথমিক বাংলা-ইংরেজি-গণিত।', 'desc_en' => 'Foundational Tajweed, Arabic literacy, daily duas, plus primary Bangla, English, and Math.'],
                    ['bn' => 'নাযেরা বিভাগ', 'en' => 'Nazera Department', 'ar' => 'قسم الناظرة', 'desc_bn' => 'পূর্ণ কুরআন শরীফ দেখে শুদ্ধ তিলাওয়াত ও মাখরাজ অনুশীলন।', 'desc_en' => 'Fluent sight-reading of the complete Holy Quran with proper Makharij and Tajweed.'],
                    ['bn' => 'হিফজুল কুরআন বিভাগ', 'en' => 'Hifz-ul-Quran Department', 'ar' => 'قسم حفظ القرآن', 'desc_bn' => 'দৈনিক সবক, সবকি ও মানজিল তত্ত্বাবধানে পূর্ণ ৩০ পারা কুরআন মুখস্থকরণ।', 'desc_en' => 'Structured memorization of all 30 Juz with daily Sabak, Sabqi, and Manzil tracking.'],
                    ['bn' => 'কিতাব বিভাগ', 'en' => 'Kitab Department', 'ar' => 'قسم الكتب', 'desc_bn' => 'আরবি ব্যাকরণ (নাহু-সরফ), ফিকহ, তাফসির ও হাদিসের ধারাবাহিক পাঠদান।', 'desc_en' => 'Classical Islamic sciences: Arabic grammar, Fiqh, Tafsir, and Hadith studies.'],
                    ['bn' => 'সাধারণ শিক্ষা ও দক্ষতা', 'en' => 'General Subjects & Life Skills', 'ar' => 'التعليم العام', 'desc_bn' => 'বাংলা, ইংরেজি, গণিত, বিজ্ঞান ও কম্পিউটার সাক্ষরতা যেন প্রতিটি এতিম স্বাবলম্বী হতে পারে।', 'desc_en' => 'Bangla, English, Mathematics, Science, and basic computing for dignified self-reliance.'],
                ];
            @endphp

            @foreach ($departments as $dept)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                    <div dir="rtl" lang="ar" class="font-arabic text-lg text-amber-800">{{ $dept['ar'] }}</div>
                    <h2 class="mt-1 text-xl font-bold text-[var(--color-madrasa-green)]">
                        {{ $locale === 'bn' ? $dept['bn'] : $dept['en'] }}
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        {{ $locale === 'bn' ? $dept['desc_bn'] : $dept['desc_en'] }}
                    </p>
                </div>
            @endforeach
        </div>

        @if ($page)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs prose max-w-none">
                {!! $page->localized('body') !!}
            </article>
        @endif

        @if ($downloads->isNotEmpty())
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-xl font-bold text-[var(--color-madrasa-green)] mb-4">
                    {{ $locale === 'bn' ? 'সিলেবাস, রুটিন ও ছুটির তালিকা' : 'Syllabus, Routine & Holiday Downloads' }}
                </h2>
                <div class="divide-y divide-slate-100">
                    @foreach ($downloads as $dl)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div>
                                <div class="font-semibold text-slate-900">{{ $dl->localized('title') }}</div>
                                <div class="text-xs text-slate-500">{{ $dl->localized('description') }}</div>
                            </div>
                            <a href="{{ route('downloads.file', $dl) }}" class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-[var(--color-madrasa-green)] hover:bg-emerald-100">
                                {{ __('madrasa.app.downloads') }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
