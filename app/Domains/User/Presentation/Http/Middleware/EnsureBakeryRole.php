<?php

namespace Domains\User\Presentation\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBakeryRole
{
    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();
        abort_unless($user !== null, 403);
        if ($role === 'legacy-api') {
            abort_unless(
                $user->bakery_id === null && in_array($user->role->value, ['admin', 'manager'], true),
                403,
            );
        } else {
            abort_unless($user->status->value === 'verify', 403);
            abort_unless(
                $user->role->value === match ($role) {
                    'admin', 'baker' => $role,
                    'store' => 'user',
                    default => '',
                },
                403,
            );
        }

        return $next($request);
    }
}
