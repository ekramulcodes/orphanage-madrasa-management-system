@extends('layouts.public', ['metaTitle' => __('madrasa.app.about')])

@section('content')
    @php
        use App\Support\BanglaNumeral;
        use App\Support\SettingsManager;

        $settings = app(SettingsManager::class);
        $locale = app()->getLocale();
    @endphp

    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4">
            <h1 class="text-3xl font-bold">{{ $page?->localized('title') ?: __('madrasa.app.about') }}</h1>
            <p class="mt-2 text-emerald-100 text-sm sm:text-base">
                {{ $settings->getLocalized('general', 'tagline', __('madrasa.app.tagline')) }}
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-10 space-y-10">
        @if ($page)
            <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs prose max-w-none">
                {!! $page->localized('body') !!}
                @if (! empty($page->body_ar))
                    <div dir="rtl" lang="ar" class="mt-6 rounded-xl bg-emerald-50/70 p-5 font-arabic text-xl text-right text-emerald-950">
                        {{ $page->body_ar }}
                    </div>
                @endif
            </article>
        @endif

        <section>
            <h2 class="text-2xl font-bold text-[var(--color-madrasa-green)] mb-4">
                {{ $locale === 'bn' ? 'আমাদের শাখাসমূহ ও নিবন্ধন' : 'Our Campuses & Registration' }}
            </h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($branches as $branch)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-lg font-bold text-slate-900">{{ $branch->localizedName() }}</h3>
                            @if ($branch->is_main)
                                <span class="rounded-full bg-emerald-100 px-3 py-0.5 text-xs font-bold text-emerald-900">
                                    {{ $locale === 'bn' ? 'মূল ক্যাম্পাস' : 'Main Campus' }}
                                </span>
                            @endif
                        </div>
                        <p class="mt-2 text-sm text-slate-600">{{ $branch->localizedAddress() }}</p>
                        @if ($branch->phone)
                            <p class="mt-2 text-sm text-slate-700">{{ __('madrasa.contact.phone_label') }}: {{ BanglaNumeral::localize($branch->phone) }}</p>
                        @endif
                        @if ($branch->registration_no)
                            <p class="mt-1 text-xs font-semibold text-amber-800">{{ __('madrasa.contact.reg_label') }}: {{ BanglaNumeral::localize($branch->registration_no) }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
