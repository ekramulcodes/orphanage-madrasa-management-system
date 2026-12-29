@extends('layouts.public', ['metaTitle' => __('madrasa.app.contact')])

@section('content')
    @php
        use App\Support\BanglaNumeral;
        use App\Support\SettingsManager;

        $settings = app(SettingsManager::class);
        $whatsapp = preg_replace('/[^0-9]/', '', (string) $settings->get('general', 'whatsapp_number', ''));
        $mapUrl = (string) $settings->get('general', 'map_embed_url', '');
        $bankInfo = $settings->getLocalized('payments', 'bank_account_info', '');
        $bkash = (string) $settings->get('payments', 'bkash_merchant', '');
        $nagad = (string) $settings->get('payments', 'nagad_merchant', '');
        $rocket = (string) $settings->get('payments', 'rocket_merchant', '');
    @endphp

    <div class="bg-[var(--color-madrasa-green)] text-white py-12 islamic-pattern">
        <div class="mx-auto max-w-7xl px-4">
            <h1 class="text-3xl font-bold">{{ __('madrasa.contact.title') }}</h1>
            <p class="mt-2 text-emerald-100 text-sm sm:text-base">{{ __('madrasa.contact.subtitle') }}</p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-10 grid grid-cols-1 gap-8 lg:grid-cols-2">
        {{-- Contact Form --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
            @if (session('contact_success'))
                <div class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm font-medium text-emerald-900">
                    {{ session('contact_success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                @csrf
                <input type="text" name="website" value="" class="hidden" tabindex="-1" autocomplete="off">

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">{{ __('madrasa.contact.name') }} *</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" />
                    @error('name') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700">{{ __('madrasa.contact.phone') }} *</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" />
                        @error('phone') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">{{ __('madrasa.contact.email') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" />
                        @error('email') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                @if ($branches->count() > 1)
                    <div>
                        <label for="branch_id" class="block text-sm font-medium text-slate-700">{{ __('madrasa.contact.branch') }}</label>
                        <select id="branch_id" name="branch_id" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                            <option value="">{{ __('madrasa.app.all_branches') }}</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->localizedName() }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label for="subject" class="block text-sm font-medium text-slate-700">{{ __('madrasa.contact.subject') }} *</label>
                    <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm" />
                    @error('subject') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-slate-700">{{ __('madrasa.contact.message') }} *</label>
                    <textarea id="message" name="message" rows="4" required class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full rounded-xl bg-[var(--color-madrasa-green)] px-6 py-3 text-sm font-bold text-white hover:brightness-110 transition">
                    {{ __('madrasa.contact.submit') }}
                </button>
            </form>
        </div>

        {{-- Campus Info, Payment Accounts & Map --}}
        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
                @foreach ($branches as $branch)
                    <div class="border-b border-slate-100 pb-3 last:border-b-0 last:pb-0">
                        <h2 class="font-bold text-[var(--color-madrasa-green)]">{{ $branch->localizedName() }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $branch->localizedAddress() }}</p>
                        @if ($branch->phone)
                            <p class="text-sm text-slate-700">{{ __('madrasa.contact.phone_label') }}: {{ BanglaNumeral::localize($branch->phone) }}</p>
                        @endif
                    </div>
                @endforeach

                @if ($whatsapp !== '')
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">
                        {{ __('madrasa.app.whatsapp_chat') }}
                    </a>
                @endif
            </div>

            <div id="donate-accounts" class="rounded-2xl border border-amber-300/70 bg-amber-50/70 p-6 space-y-2 text-sm">
                <h2 class="font-bold text-amber-950 text-base">
                    {{ app()->getLocale() === 'bn' ? 'অফিশিয়াল ব্যাংক ও মোবাইল ব্যাংকিং হিসাব' : 'Official Bank & Mobile Banking Accounts' }}
                </h2>
                @if ($bkash !== '') <div><strong>bKash Merchant:</strong> {{ BanglaNumeral::localize($bkash) }}</div> @endif
                @if ($nagad !== '') <div><strong>Nagad Merchant:</strong> {{ BanglaNumeral::localize($nagad) }}</div> @endif
                @if ($rocket !== '') <div><strong>Rocket Merchant:</strong> {{ BanglaNumeral::localize($rocket) }}</div> @endif
                @if ($bankInfo !== '') <p class="pt-2 text-slate-800 whitespace-pre-line">{{ $bankInfo }}</p> @endif
            </div>

            @if ($mapUrl !== '')
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                    <iframe src="{{ $mapUrl }}" class="h-64 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Campus location map"></iframe>
                </div>
            @endif
        </div>
    </div>
@endsection
