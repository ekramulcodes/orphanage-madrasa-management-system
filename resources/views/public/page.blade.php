@extends('layouts.public', ['metaTitle' => $page?->localized('meta_title') ?: ($page?->localized('title') ?: $fallbackTitle), 'metaDescription' => $page?->localized('meta_description') ?: ''])

@section('content')
    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-4xl px-4">
            <h1 class="text-3xl font-bold">{{ $page?->localized('title') ?: $fallbackTitle }}</h1>
        </div>
    </div>

    <div class="mx-auto max-w-4xl px-4 py-10">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs prose max-w-none">
            @if ($page)
                {!! $page->localized('body') !!}
                @if (! empty($page->body_ar))
                    <div dir="rtl" lang="ar" class="mt-6 rounded-xl bg-emerald-50/70 p-5 font-arabic text-xl text-right text-emerald-950">
                        {{ $page->body_ar }}
                    </div>
                @endif
            @else
                <p class="text-slate-600">{{ __('madrasa.app.empty_state') }}</p>
            @endif
        </article>
    </div>
@endsection
