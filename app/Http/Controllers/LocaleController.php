<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        $supported = array_keys((array) config('madrasa.locales', ['bn' => 'বাংলা', 'en' => 'English']));

        if (in_array($locale, $supported, true)) {
            $request->session()->put('locale', $locale);

            if ($request->user() !== null) {
                $request->user()->update(['locale' => $locale]);
            }
        }

        return back();
    }
}
