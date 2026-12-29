@php
    use App\Models\CmsMenu;
    use App\Support\BanglaNumeral;
    use App\Support\HijriDate;
    use App\Support\ModuleRegistry;
    use App\Support\SettingsManager;

    $settings = app(SettingsManager::class);
    $modules = app(ModuleRegistry::class);
    $locale = app()->getLocale();
    $nextLocale = $locale === 'bn' ? 'en' : 'bn';

    $siteName = $settings->getLocalized('general', 'madrasa_name', (string) config('app.name'));
    $tagline = $settings->getLocalized('general', 'tagline', __('madrasa.app.tagline'));
    $primaryColor = (string) $settings->get('appearance', 'primary_color', '#0F4C3A');
    $accentColor = (string) $settings->get('appearance', 'accent_color', '#C89B3C');
    $bgColor = (string) $settings->get('appearance', 'bg_color', '#FAF8F5');
    $phone = (string) $settings->get('general', 'phone', '');
    $whatsapp = preg_replace('/[^0-9]/', '', (string) $settings->get('general', 'whatsapp_number', ''));
    $email = (string) $settings->get('general', 'email', '');
    $address = $settings->getLocalized('general', 'address', '');
    $dssReg = (string) $settings->get('general', 'dss_registration_no', '');
    $boardReg = (string) $settings->get('general', 'board_affiliation_no', '');

    $headerMenu = CmsMenu::query()
        ->where('location', 'header')
        ->with(['items' => static fn ($q) => $q->where('is_active', true)->whereNull('parent_id')->orderBy('sort_order')])
        ->first();

    $navItems = ($headerMenu?->items ?? collect())->filter(
        static fn ($item): bool => empty($item->module_key) || $modules->isEnabled($item->module_key)
    );

    $pageTitle = isset($metaTitle) && $metaTitle !== '' ? "{$metaTitle} — {$siteName}" : $siteName;
    $pageDescription = $metaDescription ?? $tagline;
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $siteName }}">

    {{-- JSON-LD Structured Data --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'EducationalOrganization',
            'name' => $siteName,
            'description' => $tagline,
            'url' => url('/'),
            'telephone' => $phone,
            'email' => $email,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressCountry' => 'BD',
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        :root {
            --color-madrasa-green: {{ $primaryColor }};
            --color-madrasa-gold: {{ $accentColor }};
            --color-madrasa-cream: {{ $bgColor }};
        }
    </style>
</head>
<body class="min-h-screen bg-[var(--color-madrasa-cream)] text-madrasa-ink antialiased flex flex-col">
    {{-- Top Utility Bar: Dates (Gregorian + Hijri), Phone & Language Switcher --}}
    <div class="bg-[var(--color-madrasa-green)] text-emerald-50 text-xs sm:text-sm border-b border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                <span>{{ BanglaNumeral::formatDate(now(), includeWeekday: true) }}</span>
                <span class="text-white/40">|</span>
                <span class="font-medium text-amber-200">{{ HijriDate::format() }}</span>
            </div>
            <div class="flex items-center gap-3">
                @if ($phone !== '')
                    <a href="tel:{{ $phone }}" class="hidden sm:inline hover:text-amber-200">{{ BanglaNumeral::localize($phone) }}</a>
                @endif
                @if ($whatsapp !== '')
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="hidden md:inline text-amber-200 hover:underline">
                        WhatsApp
                    </a>
                @endif
                <a
                    href="{{ route('locale.switch', ['locale' => $nextLocale]) }}"
                    class="rounded border border-amber-300/50 bg-white/10 px-2.5 py-0.5 font-semibold text-white hover:bg-white/20"
                >
                    {{ __('madrasa.app.switch_language') }}
                </a>
                <a href="/admin" class="text-emerald-100 hover:text-white underline-offset-2 hover:underline">
                    {{ __('madrasa.app.admin_login') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Main Navigation Header --}}
    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-emerald-900/10 shadow-xs">
        <div class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[var(--color-madrasa-green)] text-amber-300 font-arabic text-2xl shadow-xs">
                    د
                </div>
                <div class="min-w-0">
                    <div class="truncate text-base sm:text-lg font-bold text-[var(--color-madrasa-green)] leading-snug">
                        {{ $siteName }}
                    </div>
                    <div class="truncate text-xs text-slate-600 hidden sm:block">
                        {{ $tagline }}
                    </div>
                </div>
            </a>

            <nav aria-label="Main navigation" class="hidden lg:flex items-center gap-5 text-sm font-medium text-slate-700">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item->url }}"
                        @if ($item->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                        class="hover:text-[var(--color-madrasa-green)] transition"
                    >
                        {{ $item->localized('label') }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @if ($modules->isEnabled('donations'))
                    <a
                        href="{{ route('zakat') }}"
                        class="hidden sm:inline-flex items-center rounded-lg border border-[var(--color-madrasa-green)] px-3.5 py-2 text-xs sm:text-sm font-semibold text-[var(--color-madrasa-green)] hover:bg-emerald-50 transition"
                    >
                        {{ __('madrasa.app.zakat_calculator') }}
                    </a>
                    <a
                        href="{{ route('contact') }}#donate-accounts"
                        class="inline-flex items-center rounded-lg bg-[var(--color-madrasa-gold)] px-4 py-2 text-xs sm:text-sm font-bold text-slate-950 shadow-xs hover:brightness-95 transition"
                    >
                        {{ __('madrasa.app.donate_now') }}
                    </a>
                @endif

                <button
                    type="button"
                    @click="open = !open"
                    class="lg:hidden inline-flex items-center justify-center rounded-lg border border-slate-300 p-2 text-slate-700"
                    aria-label="Toggle navigation"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-transition class="lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2">
            @foreach ($navItems as $item)
                <a href="{{ $item->url }}" class="block rounded-md px-3 py-2 text-sm font-medium text-slate-800 hover:bg-emerald-50">
                    {{ $item->localized('label') }}
                </a>
            @endforeach
            @if ($modules->isEnabled('donations'))
                <a href="{{ route('zakat') }}" class="block rounded-md px-3 py-2 text-sm font-semibold text-[var(--color-madrasa-green)] bg-emerald-50">
                    {{ __('madrasa.app.zakat_calculator') }}
                </a>
            @endif
        </div>
    </header>

    {{-- Main Page Body --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-16 bg-[var(--color-madrasa-green)] text-emerald-50 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4 py-12 grid grid-cols-1 gap-8 md:grid-cols-3">
            <div>
                <h2 class="text-lg font-bold text-white">{{ $siteName }}</h2>
                <p class="mt-2 text-sm text-emerald-100/90 leading-relaxed">{{ $tagline }}</p>
                @if ($dssReg !== '' || $boardReg !== '')
                    <div class="mt-4 space-y-1 text-xs text-amber-200">
                        @if ($dssReg !== '')
                            <div>{{ __('madrasa.contact.reg_label') }} (DSS): {{ BanglaNumeral::localize($dssReg) }}</div>
                        @endif
                        @if ($boardReg !== '')
                            <div>Board Affiliation: {{ BanglaNumeral::localize($boardReg) }}</div>
                        @endif
                    </div>
                @endif
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-300">
                    {{ $locale === 'bn' ? 'গুরুত্বপূর্ণ লিংক' : 'Quick Links' }}
                </h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-amber-200">{{ __('madrasa.app.about') }}</a></li>
                    @if ($modules->isEnabled('academics'))
                        <li><a href="{{ route('academics') }}" class="hover:text-amber-200">{{ __('madrasa.app.academics') }}</a></li>
                    @endif
                    @if ($modules->isEnabled('donations'))
                        <li><a href="{{ route('zakat') }}" class="hover:text-amber-200">{{ __('madrasa.app.zakat_calculator') }}</a></li>
                    @endif
                    @if ($modules->isEnabled('cms'))
                        <li><a href="{{ route('notices') }}" class="hover:text-amber-200">{{ __('madrasa.app.notices') }}</a></li>
                        <li><a href="{{ route('downloads') }}" class="hover:text-amber-200">{{ __('madrasa.app.downloads') }}</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-amber-200">{{ __('madrasa.app.faq') }}</a></li>
                    @endif
                    <li><a href="{{ route('privacy') }}" class="hover:text-amber-200">{{ __('madrasa.app.privacy') }}</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-300">{{ __('madrasa.app.contact') }}</h3>
                <div class="mt-3 space-y-2 text-sm text-emerald-100">
                    @if ($address !== '')
                        <p>{{ $address }}</p>
                    @endif
                    @if ($phone !== '')
                        <p>{{ __('madrasa.contact.phone_label') }}: <a href="tel:{{ $phone }}" class="underline">{{ BanglaNumeral::localize($phone) }}</a></p>
                    @endif
                    @if ($email !== '')
                        <p>{{ __('madrasa.contact.email_label') }}: <a href="mailto:{{ $email }}" class="underline">{{ $email }}</a></p>
                    @endif
                    @if ($whatsapp !== '')
                        <a
                            href="https://wa.me/{{ $whatsapp }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-3 inline-flex items-center rounded-lg bg-amber-400/95 px-4 py-2 text-xs font-bold text-slate-950 hover:bg-amber-300"
                        >
                            {{ __('madrasa.app.whatsapp_chat') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-t border-white/15 bg-black/20">
            <div class="mx-auto max-w-7xl px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-emerald-100/80">
                <p>&copy; {{ BanglaNumeral::localize(now()->year) }} {{ $siteName }}.</p>
                <p>{{ __('madrasa.home.child_protection_banner_title') }} — <a href="{{ route('privacy') }}" class="underline hover:text-amber-200">{{ __('madrasa.app.read_more') }}</a></p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
