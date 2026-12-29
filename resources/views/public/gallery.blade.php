@extends('layouts.public', ['metaTitle' => __('madrasa.app.gallery')])

@section('content')
    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4">
            <h1 class="text-3xl font-bold">{{ __('madrasa.app.gallery') }}</h1>
            <p class="mt-2 text-emerald-100 text-sm">{{ __('madrasa.home.child_protection_banner_body') }}</p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-10 space-y-8">
        @forelse ($albums as $album)
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-xl font-bold text-[var(--color-madrasa-green)]">{{ $album->localized('title') }}</h2>
                @if ($album->localized('description') !== '')
                    <p class="mt-1 text-sm text-slate-600">{{ $album->localized('description') }}</p>
                @endif
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($album->items as $item)
                        <figure class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                            <img
                                src="{{ str_starts_with($item->path_or_url, 'http') ? $item->path_or_url : asset('storage/' . $item->path_or_url) }}"
                                alt="{{ $item->localized('caption') ?: $album->localized('title') }}"
                                loading="lazy"
                                class="h-52 w-full object-cover"
                            >
                            @if ($item->localized('caption') !== '')
                                <figcaption class="p-3 text-xs text-slate-700">{{ $item->localized('caption') }}</figcaption>
                            @endif
                        </figure>
                    @empty
                        <p class="text-sm text-slate-500 col-span-full">{{ __('madrasa.app.empty_state') }}</p>
                    @endforelse
                </div>
            </section>
        @empty
            <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-slate-500">
                {{ __('madrasa.app.empty_state') }}
            </div>
        @endforelse
    </div>
@endsection
