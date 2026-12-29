@extends('layouts.public', ['metaTitle' => __('madrasa.app.faq')])

@section('content')
    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4">
            <h1 class="text-3xl font-bold">{{ __('madrasa.app.faq') }}</h1>
        </div>
    </div>

    <div class="mx-auto max-w-4xl px-4 py-10 space-y-6">
        @forelse ($faqGroups as $category => $faqs)
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-sm font-bold uppercase tracking-wider text-amber-800 mb-4">{{ $category }}</h2>
                <div class="divide-y divide-slate-100">
                    @foreach ($faqs as $faq)
                        <div x-data="{ open: false }" class="py-3">
                            <button
                                type="button"
                                @click="open = !open"
                                class="flex w-full items-center justify-between text-left font-bold text-slate-900"
                            >
                                <span>{{ $faq->localized('question') }}</span>
                                <span x-text="open ? '−' : '+'" class="ml-4 text-lg text-[var(--color-madrasa-green)]"></span>
                            </button>
                            <div x-show="open" x-transition class="mt-2 text-sm text-slate-700 leading-relaxed">
                                {{ $faq->localized('answer') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-slate-500">
                {{ __('madrasa.app.empty_state') }}
            </div>
        @endforelse
    </div>
@endsection
