@extends('layouts.public', ['metaTitle' => $post->localized('title'), 'metaDescription' => $post->localized('excerpt')])

@section('content')
    @php use App\Support\BanglaNumeral; @endphp

    <div class="bg-[var(--color-madrasa-green)] text-white py-10 islamic-pattern">
        <div class="mx-auto max-w-4xl px-4">
            <div class="text-xs uppercase tracking-wider text-amber-200">
                {{ $post->published_at ? BanglaNumeral::formatDate($post->published_at, includeWeekday: true) : '' }}
            </div>
            <h1 class="mt-2 text-2xl sm:text-4xl font-bold">{{ $post->localized('title') }}</h1>
        </div>
    </div>

    <div class="mx-auto max-w-4xl px-4 py-10 space-y-8">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs prose max-w-none">
            {!! $post->localized('body') !!}

            @if (! empty($post->body_ar))
                <div dir="rtl" lang="ar" class="mt-6 rounded-xl bg-emerald-50/70 p-5 font-arabic text-xl text-right text-emerald-950">
                    {{ $post->body_ar }}
                </div>
            @endif
        </article>

        @if ($related->isNotEmpty())
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 class="text-lg font-bold text-[var(--color-madrasa-green)] mb-3">
                    {{ app()->getLocale() === 'bn' ? 'আরও দেখুন' : 'Related Posts' }}
                </h2>
                <ul class="divide-y divide-slate-100">
                    @foreach ($related as $item)
                        <li class="py-2.5">
                            <a href="{{ route('posts.show', $item->slug) }}" class="text-sm font-medium text-slate-800 hover:text-[var(--color-madrasa-green)]">
                                {{ $item->localized('title') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
@endsection
