<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Enforces mandatory 2FA (TOTP App Authentication) for Super Admin, Principal, and Accountant roles.
 */
class RequireMandatoryTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('madrasa.enforce_mandatory_2fa', true)) {
            return $next($request);
        }

        /** @var User|null $user */
        $user = $request->user();

        if ($user === null || ! $user->requiresMandatoryTwoFactor() || $user->hasTwoFactorEnabled()) {
            return $next($request);
        }

        $routeName = (string) ($request->route()?->getName() ?? '');

        // Allow profile setup, logout, and Livewire updates while setting up 2FA
        if (
            str_contains($routeName, 'auth.profile')
            || str_contains($routeName, 'auth.logout')
            || $request->is('livewire/*')
            || $request->is('admin/profile*')
        ) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, __('madrasa.security.two_factor_required'));
        }

        return redirect()
            ->to('/admin/profile')
            ->with('warning', __('madrasa.security.two_factor_required'));
    }
}
