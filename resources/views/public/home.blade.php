@extends('layouts.public')

@section('content')
    @php
        use App\Support\BanglaNumeral;
        use App\Support\ModuleRegistry;
        use App\Support\SettingsManager;

        $settings = app(SettingsManager::class);
        $modules = app(ModuleRegistry::class);
        $locale = app()->getLocale();
        $firstSlide = $sliders->first();
    @endphp

    {{-- Hero Section (with Alpine slide switcher when multiple slides exist) --}}
    <section
        x-data="{ active: 0, total: {{ max(1, $sliders->count()) }} }"
        class="relative overflow-hidden bg-[var(--color-madrasa-green)] text-white islamic-pattern"
    >
        <div class="mx-auto max-w-7xl px-4 py-14 sm:py-20">
            @forelse ($sliders as $index => $slide)
                <div x-show="active === {{ $index }}" x-transition class="max-w-3xl">
                    @if (! empty($slide->arabic_ayah))
                        <p dir="rtl" lang="ar" class="font-arabic text-xl sm:text-2xl text-amber-200 mb-3">
                            {{ $slide->arabic_ayah }}
                        </p>
                    @endif
                    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-white leading-tight">
                        {{ $slide->localized('title') }}
                    </h1>
                    @if ($slide->localized('subtitle') !== '')
                        <p class="mt-4 text-base sm:text-lg text-emerald-100 leading-relaxed">
                            {{ $slide->localized('subtitle') }}
                        </p>
                    @endif
                    <div class="mt-7 flex flex-wrap gap-3">
                        @if ($slide->cta_url)
                            <a href="{{ $slide->cta_url }}" class="inline-flex items-center rounded-xl bg-[var(--color-madrasa-gold)] px-6 py-3 text-sm sm:text-base font-bold text-slate-950 shadow-sm hover:brightness-95 transition">
                                {{ $slide->localized('cta_label') ?: __('madrasa.app.donate_now') }}
                            </a>
                        @endif
                        @if ($slide->secondary_cta_url)
                            <a href="{{ $slide->secondary_cta_url }}" class="inline-flex items-center rounded-xl border border-white/40 bg-white/10 px-6 py-3 text-sm sm:text-base font-semibold text-white hover:bg-white/20 transition">
                                {{ $slide->localized('secondary_cta_label') ?: __('madrasa.app.about') }}
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="max-w-3xl">
                    <p class="text-amber-200 text-sm font-semibold mb-2">{{ __('madrasa.home.intro_badge') }}</p>
                    <h1 class="text-3xl sm:text-5xl font-bold leading-tight">
                        {{ $settings->getLocalized('general', 'madrasa_name', (string) config('app.name')) }}
                    </h1>
                    <p class="mt-4 text-base sm:text-lg text-emerald-100">
                        {{ $settings->getLocalized('general', 'tagline', __('madrasa.app.tagline')) }}
                    </p>
                </div>
            @endforelse

            @if ($sliders->count() > 1)
                <div class="mt-8 flex items-center gap-2">
                    @foreach ($sliders as $index => $slide)
                        <button
                            type="button"
                            @click="active = {{ $index }}"
                            :class="active === {{ $index }} ? 'bg-amber-300 w-8' : 'bg-white/40 w-2.5'"
                            class="h-2.5 rounded-full transition-all"
                            aria-label="Slide {{ $index + 1 }}"
                        ></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Admin-Controlled Live Statistics --}}
    @if ($settings->get('homepage', 'show_home_stats', true))
        <section class="mx-auto max-w-7xl px-4 -mt-7 relative z-10">
            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                <div class="rounded-2xl border border-emerald-900/10 bg-white p-5 shadow-sm text-center">
                    <div class="text-2xl sm:text-3xl font-bold text-[var(--color-madrasa-green)]">
                        {{ BanglaNumeral::formatSouthAsianNumber((int) $settings->get('homepage', 'stat_orphans', 185)) }}+
                    </div>
                    <div class="mt-1 text-xs sm:text-sm font-medium text-slate-600">{{ __('madrasa.home.stat_orphans') }}</div>
                </div>
                <div class="rounded-2xl border border-emerald-900/10 bg-white p-5 shadow-sm text-center">
                    <div class="text-2xl sm:text-3xl font-bold text-[var(--color-madrasa-green)]">
                        {{ BanglaNumeral::formatSouthAsianNumber((int) $settings->get('homepage', 'stat_huffaz', 340)) }}+
                    </div>
                    <div class="mt-1 text-xs sm:text-sm font-medium text-slate-600">{{ __('madrasa.home.stat_huffaz') }}</div>
                </div>
                <div class="rounded-2xl border border-emerald-900/10 bg-white p-5 shadow-sm text-center">
                    <div class="text-2xl sm:text-3xl font-bold text-[var(--color-madrasa-green)]">
                        {{ BanglaNumeral::formatSouthAsianNumber((int) $settings->get('homepage', 'stat_teachers', 28)) }}
                    </div>
                    <div class="mt-1 text-xs sm:text-sm font-medium text-slate-600">{{ __('madrasa.home.stat_teachers') }}</div>
                </div>
                <div class="rounded-2xl border border-emerald-900/10 bg-white p-5 shadow-sm text-center">
                    <div class="text-2xl sm:text-3xl font-bold text-[var(--color-madrasa-green)]">
                        {{ BanglaNumeral::localize($branchesCount) }}
                    </div>
                    <div class="mt-1 text-xs sm:text-sm font-medium text-slate-600">{{ __('madrasa.home.stat_branches') }}</div>
                </div>
            </div>
        </section>
    @endif

    {{-- Child Protection & Dignified Care Commitment --}}
    <section class="mx-auto max-w-7xl px-4 mt-10">
        <div class="rounded-2xl border border-emerald-800/15 bg-emerald-50/70 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-[var(--color-madrasa-green)]">
                    {{ __('madrasa.home.child_protection_banner_title') }}
                </h2>
                <p class="mt-1 text-sm text-slate-700 leading-relaxed">
                    {{ __('madrasa.home.child_protection_banner_body') }}
                </p>
            </div>
            <a href="{{ route('privacy') }}" class="shrink-0 inline-flex items-center rounded-lg border border-[var(--color-madrasa-green)] px-4 py-2 text-sm font-semibold text-[var(--color-madrasa-green)] hover:bg-white transition">
                {{ __('madrasa.app.read_more') }}
            </a>
        </div>
    </section>

    {{-- Notices & Upcoming Events --}}
    @if ($notices->isNotEmpty() || $events->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 mt-12 grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-xl font-bold text-[var(--color-madrasa-green)]">{{ __('madrasa.home.notices_heading') }}</h2>
                    <a href="{{ route('notices') }}" class="text-sm font-semibold text-amber-800 hover:underline">{{ __('madrasa.app.view_all') }}</a>
                </div>
                <ul class="mt-4 divide-y divide-slate-100">
                    @forelse ($notices as $notice)
                        <li class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <a href="{{ route('posts.show', $notice->slug) }}" class="font-medium text-slate-900 hover:text-[var(--color-madrasa-green)]">
                                @if ($notice->is_pinned)
                                    <span class="mr-1.5 inline-block rounded bg-amber-100 px-2 py-0.5 text-xs font-bold text-amber-900">
                                        {{ $locale === 'bn' ? 'জরুরি' : 'Pinned' }}
                                    </span>
                                @endif
                                {{ $notice->localized('title') }}
                            </a>
                            <span class="text-xs text-slate-500 shrink-0">
                                {{ $notice->published_at ? BanglaNumeral::formatDate($notice->published_at) : '' }}
                            </span>
                        </li>
                    @empty
                        <li class="py-4 text-sm text-slate-500">{{ __('madrasa.app.empty_state') }}</li>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-xl font-bold text-[var(--color-madrasa-green)]">{{ __('madrasa.home.events_heading') }}</h2>
                    <a href="{{ route('events') }}" class="text-sm font-semibold text-amber-800 hover:underline">{{ __('madrasa.app.view_all') }}</a>
                </div>
                <div class="mt-4 space-y-4">
                    @forelse ($events as $event)
                        <a href="{{ route('posts.show', $event->slug) }}" class="block rounded-xl border border-slate-100 bg-[var(--color-madrasa-cream)] p-4 hover:border-emerald-700/30 transition">
                            <div class="text-xs font-semibold text-amber-800">
                                {{ $event->event_starts_at ? BanglaNumeral::formatDate($event->event_starts_at) : '' }}
                            </div>
                            <h3 class="mt-1 font-bold text-slate-900">{{ $event->localized('title') }}</h3>
                            @if ($event->localized('event_location') !== '')
                                <p class="mt-1 text-xs text-slate-600">{{ $event->localized('event_location') }}</p>
                            @endif
                        </a>
                    @empty
                        <p class="text-sm text-slate-500">{{ __('madrasa.app.empty_state') }}</p>
                    @endforelse
                </div>
            </div>
        </section>
    @endif

    {{-- News Section --}}
    @if ($news->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 mt-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-[var(--color-madrasa-green)]">{{ __('madrasa.home.news_heading') }}</h2>
                <a href="{{ route('news') }}" class="text-sm font-semibold text-amber-800 hover:underline">{{ __('madrasa.app.view_all') }}</a>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($news as $item)
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs flex flex-col justify-between">
                        <div>
                            <div class="text-xs text-slate-500">
                                {{ $item->published_at ? BanglaNumeral::formatDate($item->published_at) : '' }}
                            </div>
                            <h3 class="mt-2 text-lg font-bold text-slate-900">
                                <a href="{{ route('posts.show', $item->slug) }}" class="hover:text-[var(--color-madrasa-green)]">
                                    {{ $item->localized('title') }}
                                </a>
                            </h3>
                            <p class="mt-2 text-sm text-slate-600 line-clamp-3">
                                {{ $item->localized('excerpt') }}
                            </p>
                        </div>
                        <a href="{{ route('posts.show', $item->slug) }}" class="mt-4 inline-flex text-sm font-semibold text-[var(--color-madrasa-green)] hover:underline">
                            {{ __('madrasa.app.read_more') }} &rarr;
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Calm Donate & Zakat CTA --}}
    @if ($modules->isEnabled('donations'))
        <section class="mx-auto max-w-7xl px-4 mt-14">
            <div class="rounded-3xl bg-[var(--color-madrasa-green)] text-white p-8 sm:p-12 islamic-pattern flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <h2 class="text-2xl sm:text-3xl font-bold">{{ __('madrasa.home.donate_cta_title') }}</h2>
                    <p class="mt-3 text-emerald-100 text-sm sm:text-base leading-relaxed">{{ __('madrasa.home.donate_cta_body') }}</p>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('zakat') }}" class="rounded-xl bg-[var(--color-madrasa-gold)] px-6 py-3 text-sm font-bold text-slate-950 hover:brightness-95">
                        {{ __('madrasa.app.zakat_calculator') }}
                    </a>
                    <a href="{{ route('contact') }}#donate-accounts" class="rounded-xl border border-white/40 bg-white/10 px-6 py-3 text-sm font-semibold text-white hover:bg-white/20">
                        {{ __('madrasa.app.donate_now') }}
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Testimonials --}}
    @if ($testimonials->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 mt-14">
            <h2 class="text-2xl font-bold text-[var(--color-madrasa-green)] mb-6">{{ __('madrasa.home.testimonials_heading') }}</h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <blockquote class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                        <p class="text-sm text-slate-700 leading-relaxed">“{{ $testimonial->localized('quote') }}”</p>
                        <footer class="mt-4 pt-3 border-t border-slate-100">
                            <div class="font-bold text-slate-900 text-sm">{{ $testimonial->localized('author_name') }}</div>
                            <div class="text-xs text-slate-500">{{ $testimonial->localized('author_role') }}</div>
                        </footer>
                    </blockquote>
                @endforeach
            </div>
        </section>
    @endif
@endsection
