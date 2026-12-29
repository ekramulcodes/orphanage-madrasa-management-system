<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-4">
                {{ app()->getLocale() === 'bn' ? 'প্রতিষ্ঠানের মৌলিক তথ্য ও হিজরি তারিখ' : 'Institution Identity & Hijri Calendar' }}
            </h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name (Bangla)</label>
                    <input type="text" wire:model="formData.madrasa_name_bn" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" required />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name (English)</label>
                    <input type="text" wire:model="formData.madrasa_name_en" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" required />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tagline (Bangla)</label>
                    <input type="text" wire:model="formData.tagline_bn" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tagline (English)</label>
                    <input type="text" wire:model="formData.tagline_en" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address (Bangla)</label>
                    <input type="text" wire:model="formData.address_bn" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address (English)</label>
                    <input type="text" wire:model="formData.address_en" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone</label>
                    <input type="text" wire:model="formData.phone" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">WhatsApp Number (8801...)</label>
                    <input type="text" wire:model="formData.whatsapp_number" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                    <input type="email" wire:model="formData.email" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Hijri Date Offset (-2 to +2 days)</label>
                    <select wire:model="formData.hijri_date_offset" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800">
                        <option value="-2">-2 days</option>
                        <option value="-1">-1 day</option>
                        <option value="0">0 (Default)</option>
                        <option value="1">+1 day</option>
                        <option value="2">+2 days</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">DSS / Social Services Registration No.</label>
                    <input type="text" wire:model="formData.dss_registration_no" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Madrasa Board Affiliation No.</label>
                    <input type="text" wire:model="formData.board_affiliation_no" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Google Maps Embed URL</label>
                    <input type="url" wire:model="formData.map_embed_url" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-4">
                {{ app()->getLocale() === 'bn' ? 'রঙ ও হোমপেজ পরিসংখ্যান নিয়ন্ত্রণ' : 'Theme Colors & Homepage Section Controls' }}
            </h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Primary Color (Deep Green)</label>
                    <input type="color" wire:model="formData.primary_color" class="mt-1 h-10 w-24 rounded border border-gray-300" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Accent Color (Warm Gold)</label>
                    <input type="color" wire:model="formData.accent_color" class="mt-1 h-10 w-24 rounded border border-gray-300" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Background (Off-White)</label>
                    <input type="color" wire:model="formData.bg_color" class="mt-1 h-10 w-24 rounded border border-gray-300" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Resident Orphans Count</label>
                    <input type="number" wire:model="formData.stat_orphans" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Graduated Huffaz Count</label>
                    <input type="number" wire:model="formData.stat_huffaz" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Teachers & Staff Count</label>
                    <input type="number" wire:model="formData.stat_teachers" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
            </div>
            <div class="mt-4 flex flex-wrap gap-6">
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="formData.show_home_stats" class="rounded text-emerald-700" /> Show Stats
                </label>
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="formData.show_home_notices" class="rounded text-emerald-700" /> Show Notices
                </label>
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="formData.show_home_news" class="rounded text-emerald-700" /> Show News
                </label>
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="formData.show_home_gallery" class="rounded text-emerald-700" /> Show Gallery
                </label>
                <label class="inline-flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="formData.show_home_testimonials" class="rounded text-emerald-700" /> Show Testimonials
                </label>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-4">
                {{ app()->getLocale() === 'bn' ? 'পেমেন্ট ও ব্যাংক হিসাবের তথ্য' : 'Payment & Bank Accounts (Public Display)' }}
            </h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">bKash Merchant</label>
                    <input type="text" wire:model="formData.bkash_merchant" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nagad Merchant</label>
                    <input type="text" wire:model="formData.nagad_merchant" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Rocket Merchant</label>
                    <input type="text" wire:model="formData.rocket_merchant" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800" />
                </div>
                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bank Details (Bangla)</label>
                    <textarea wire:model="formData.bank_account_info_bn" rows="2" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800"></textarea>
                </div>
                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bank Details (English)</label>
                    <textarea wire:model="formData.bank_account_info_en" rows="2" class="mt-1 w-full rounded-lg border-gray-300 text-sm dark:border-gray-700 dark:bg-gray-800"></textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <x-filament::button type="submit" color="primary" size="lg">
                {{ app()->getLocale() === 'bn' ? 'সেটিংস সংরক্ষণ করুন' : 'Save Settings' }}
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
