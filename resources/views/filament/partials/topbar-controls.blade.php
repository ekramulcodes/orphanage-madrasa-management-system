@php
    use App\Models\Branch;
    use App\Support\BanglaNumeral;
    use App\Support\BranchContext;
    use App\Support\HijriDate;

    $currentLocale = app()->getLocale();
    $nextLocale = $currentLocale === 'bn' ? 'en' : 'bn';
    $user = auth()->user();
    $branchContext = app(BranchContext::class);
    $activeBranchId = $branchContext->activeBranchId();
    $branches = $user?->canViewAllBranches()
        ? Branch::query()->where('is_active', true)->orderByDesc('is_main')->orderBy('name_en')->get()
        : collect();
@endphp

<div class="flex items-center gap-3 text-xs sm:text-sm">
    <div class="hidden lg:flex flex-col text-right leading-tight text-gray-600 dark:text-gray-300">
        <span class="font-medium">{{ BanglaNumeral::formatDate(now()) }}</span>
        <span class="text-xs text-emerald-700 dark:text-emerald-400">{{ HijriDate::format() }}</span>
    </div>

    @if ($user?->canViewAllBranches() && $branches->count() > 0)
        <form method="POST" action="{{ route('admin.branch.switch') }}" class="flex items-center">
            @csrf
            <select
                name="branch_id"
                onchange="this.form.submit()"
                aria-label="Switch branch"
                class="rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-xs focus:border-emerald-600 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
            >
                <option value="all" @selected($activeBranchId === null)>{{ __('madrasa.app.all_branches') }}</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected($activeBranchId === $branch->id)>
                        {{ $branch->localizedName() }}
                    </option>
                @endforeach
            </select>
        </form>
    @endif

    <a
        href="{{ route('locale.switch', ['locale' => $nextLocale]) }}"
        class="inline-flex items-center rounded-lg border border-emerald-700/30 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100 dark:border-emerald-500/40 dark:bg-emerald-950 dark:text-emerald-200"
    >
        {{ __('madrasa.app.switch_language') }}
    </a>
</div>
