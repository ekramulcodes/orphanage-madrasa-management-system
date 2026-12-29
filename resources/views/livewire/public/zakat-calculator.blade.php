@php
    use App\Support\BanglaNumeral;
    $locale = app()->getLocale();
    $rate = $result['rate'];
@endphp

<div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
    {{-- Input Form --}}
    <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs space-y-6">
        <div class="rounded-xl border border-amber-300/60 bg-amber-50/70 p-4 text-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 font-bold text-amber-950">
                <span>{{ __('madrasa.zakat.nisab_info') }}</span>
                <span class="text-xs font-semibold text-emerald-900">
                    {{ __('madrasa.zakat.last_updated') }}:
                    {{ $rate->effective_at ? BanglaNumeral::formatDate($rate->effective_at) : BanglaNumeral::formatDate(now()) }}
                </span>
            </div>
            <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2 text-xs text-slate-800">
                <div>{{ __('madrasa.zakat.gold_rate') }}: <strong>{{ $goldRateMoney->format() }}</strong></div>
                <div>{{ __('madrasa.zakat.silver_rate') }}: <strong>{{ $silverRateMoney->format() }}</strong></div>
                <div>{{ __('madrasa.zakat.gold_nisab') }}: <strong>{{ $goldNisabMoney->format() }}</strong></div>
                <div>{{ __('madrasa.zakat.silver_nisab') }}: <strong>{{ $silverNisabMoney->format() }}</strong></div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-800 mb-2">{{ __('madrasa.zakat.basis_label') }}</label>
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                <label class="flex items-start gap-2 rounded-xl border p-3 cursor-pointer {{ $basis === 'silver' ? 'border-emerald-700 bg-emerald-50/60' : 'border-slate-200' }}">
                    <input type="radio" wire:model.live="basis" value="silver" class="mt-1 text-emerald-700" />
                    <span class="text-xs sm:text-sm">{{ __('madrasa.zakat.basis_silver') }}</span>
                </label>
                <label class="flex items-start gap-2 rounded-xl border p-3 cursor-pointer {{ $basis === 'gold' ? 'border-emerald-700 bg-emerald-50/60' : 'border-slate-200' }}">
                    <input type="radio" wire:model.live="basis" value="gold" class="mt-1 text-emerald-700" />
                    <span class="text-xs sm:text-sm">{{ __('madrasa.zakat.basis_gold') }}</span>
                </label>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="gold_grams" class="block text-sm font-medium text-slate-700">{{ __('madrasa.zakat.gold_weight') }}</label>
                <input id="gold_grams" type="text" inputmode="decimal" wire:model.live.debounce.300ms="gold_grams" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-none" />
            </div>
            <div>
                <label for="silver_grams" class="block text-sm font-medium text-slate-700">{{ __('madrasa.zakat.silver_weight') }}</label>
                <input id="silver_grams" type="text" inputmode="decimal" wire:model.live.debounce.300ms="silver_grams" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-none" />
            </div>
            <div>
                <label for="cash_taka" class="block text-sm font-medium text-slate-700">{{ __('madrasa.zakat.cash_in_hand') }}</label>
                <input id="cash_taka" type="text" inputmode="decimal" wire:model.live.debounce.300ms="cash_taka" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-none" />
            </div>
            <div>
                <label for="bank_taka" class="block text-sm font-medium text-slate-700">{{ __('madrasa.zakat.bank_balance') }}</label>
                <input id="bank_taka" type="text" inputmode="decimal" wire:model.live.debounce.300ms="bank_taka" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-none" />
            </div>
            <div>
                <label for="business_goods_taka" class="block text-sm font-medium text-slate-700">{{ __('madrasa.zakat.business_goods') }}</label>
                <input id="business_goods_taka" type="text" inputmode="decimal" wire:model.live.debounce.300ms="business_goods_taka" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-none" />
            </div>
            <div>
                <label for="receivables_taka" class="block text-sm font-medium text-slate-700">{{ __('madrasa.zakat.receivables') }}</label>
                <input id="receivables_taka" type="text" inputmode="decimal" wire:model.live.debounce.300ms="receivables_taka" class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-700 focus:outline-none" />
            </div>
            <div class="sm:col-span-2">
                <label for="liabilities_taka" class="block text-sm font-medium text-red-800">{{ __('madrasa.zakat.liabilities') }}</label>
                <input id="liabilities_taka" type="text" inputmode="decimal" wire:model.live.debounce.300ms="liabilities_taka" class="mt-1 w-full rounded-xl border border-red-200 px-3.5 py-2.5 text-sm focus:border-red-500 focus:outline-none" />
            </div>
        </div>

        <div class="flex justify-end">
            <button type="button" wire:click="resetCalculator" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                {{ __('madrasa.zakat.reset_btn') }}
            </button>
        </div>
    </div>

    {{-- Live Summary Panel --}}
    <div class="space-y-4">
        <div class="rounded-2xl border border-emerald-900/15 bg-white p-6 shadow-sm space-y-4">
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-600">{{ __('madrasa.zakat.total_assets') }}</span>
                    <span class="font-semibold">{{ $totalAssetsMoney->format() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">{{ __('madrasa.zakat.total_liabilities') }}</span>
                    <span class="font-semibold text-red-700">- {{ $totalLiabilitiesMoney->format() }}</span>
                </div>
                <div class="flex justify-between border-t border-slate-100 pt-2">
                    <span class="font-bold text-slate-900">{{ __('madrasa.zakat.net_wealth') }}</span>
                    <span class="font-bold text-slate-900">{{ $netWealthMoney->format() }}</span>
                </div>
            </div>

            <div class="rounded-xl p-4 {{ $result['is_zakat_payable'] ? 'bg-[var(--color-madrasa-green)] text-white' : 'bg-slate-100 text-slate-800' }}">
                <div class="text-xs uppercase tracking-wider {{ $result['is_zakat_payable'] ? 'text-amber-200' : 'text-slate-500' }}">
                    {{ __('madrasa.zakat.payable_zakat') }}
                </div>
                <div class="mt-1 text-2xl sm:text-3xl font-bold">
                    {{ $zakatDueMoney->format() }}
                </div>
                @if ($result['is_zakat_payable'])
                    <div class="mt-2 text-xs text-emerald-100">
                        {{ __('madrasa.zakat.in_words') }}: {{ $zakatDueMoney->toWords() }}
                    </div>
                @endif
            </div>

            <p class="text-xs leading-relaxed text-slate-700">
                {{ $result['is_zakat_payable'] ? __('madrasa.zakat.status_payable') : __('madrasa.zakat.status_not_payable') }}
            </p>
        </div>

        <div class="rounded-2xl border border-amber-300/70 bg-amber-50 p-5 text-xs leading-relaxed text-amber-950">
            <h3 class="font-bold text-sm mb-1">{{ __('madrasa.zakat.scholar_note_title') }}</h3>
            <p>{{ __('madrasa.zakat.scholar_note') }}</p>
        </div>
    </div>
</div>
