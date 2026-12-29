@extends('layouts.public', ['metaTitle' => __('madrasa.zakat.title')])

@section('content')
    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4">
            <h1 class="text-3xl font-bold">{{ __('madrasa.zakat.title') }}</h1>
            <p class="mt-2 text-emerald-100 text-sm sm:text-base">{{ __('madrasa.zakat.subtitle') }}</p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-10">
        <livewire:public.zakat-calculator />
    </div>
@endsection
