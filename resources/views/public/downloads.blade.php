@extends('layouts.public', ['metaTitle' => __('madrasa.app.downloads')])

@section('content')
    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4">
            <h1 class="text-3xl font-bold">{{ __('madrasa.app.downloads') }}</h1>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="rounded-2xl border border-slate-200 bg-white divide-y divide-slate-100 shadow-xs">
            @forelse ($downloads as $dl)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="inline-block rounded bg-emerald-100 px-2 py-0.5 text-xs font-bold uppercase text-emerald-900">
                            {{ $dl->category }}
                        </span>
                        <h2 class="mt-1 font-bold text-slate-900">{{ $dl->localized('title') }}</h2>
                        @if ($dl->localized('description') !== '')
                            <p class="text-sm text-slate-600">{{ $dl->localized('description') }}</p>
                        @endif
                    </div>
                    <a href="{{ route('downloads.file', $dl) }}" class="shrink-0 inline-flex items-center rounded-lg bg-[var(--color-madrasa-green)] px-4 py-2 text-xs font-bold text-white hover:brightness-110">
                        {{ __('madrasa.app.downloads') }} (PDF)
                    </a>
                </div>
            @empty
                <div class="p-10 text-center text-slate-500">{{ __('madrasa.app.empty_state') }}</div>
            @endforelse
        </div>
    </div>
@endsection
