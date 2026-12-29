<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\ModuleRegistry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleEnabled
{
    public function __construct(private readonly ModuleRegistry $modules) {}

    public function handle(Request $request, Closure $next, string $moduleKey): Response
    {
        if (! $this->modules->isEnabled($moduleKey)) {
            abort(404);
        }

        return $next($request);
    }
}
