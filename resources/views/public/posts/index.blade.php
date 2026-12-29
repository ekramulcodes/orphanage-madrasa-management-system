@extends('layouts.public', ['metaTitle' => __('madrasa.app.' . ($type === 'notice' ? 'notices' : ($type === 'event' ? 'events' : 'news')))])

@section('content')
    @php
        use App\Support\BanglaNumeral;
        $headingKey = match ($type) {
            'notice' => 'madrasa.app.notices',
            'event' => 'madrasa.app.events',
            default => 'madrasa.app.news',
        };
    @endphp

    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4">
            <h1 class="text-3xl font-bold">{{ __($headingKey) }}</h1>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="space-y-4">
            @forelse ($posts as $post)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="text-xs text-slate-500">
                            {{ $post->published_at ? BanglaNumeral::formatDate($post->published_at) : '' }}
                            @if ($post->event_starts_at)
                                &bull; {{ BanglaNumeral::formatDate($post->event_starts_at) }}
                            @endif
                        </div>
                        <h2 class="mt-1 text-lg font-bold text-slate-900">
                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-[var(--color-madrasa-green)]">
                                {{ $post->localized('title') }}
                            </a>
                        </h2>
                        @if ($post->localized('excerpt') !== '')
                            <p class="mt-1 text-sm text-slate-600">{{ $post->localized('excerpt') }}</p>
                        @endif
                    </div>
                    <a href="{{ route('posts.show', $post->slug) }}" class="shrink-0 inline-flex items-center rounded-lg border border-emerald-800/20 bg-emerald-50 px-4 py-2 text-xs font-bold text-[var(--color-madrasa-green)] hover:bg-emerald-100">
                        {{ __('madrasa.app.read_more') }}
                    </a>
                </article>
            @empty
                <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center text-slate-500">
                    {{ __('madrasa.app.empty_state') }}
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
@endsection
