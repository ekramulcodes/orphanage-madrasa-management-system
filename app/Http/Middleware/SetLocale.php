<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys((array) config('madrasa.locales', ['bn' => 'বাংলা', 'en' => 'English']));

        $locale = $request->query('lang');

        if (is_string($locale) && in_array($locale, $supported, true)) {
            $request->session()->put('locale', $locale);
        } else {
            $locale = $request->session()->get('locale');
        }

        if (! is_string($locale) || ! in_array($locale, $supported, true)) {
            $userLocale = $request->user()?->locale;
            $locale = (is_string($userLocale) && in_array($userLocale, $supported, true))
                ? $userLocale
                : (string) config('app.locale', 'bn');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
