<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class EnsureUserHasRole
{
    /**
     * Restrict access to users with one of the given roles.
     *
     * Route example:
     *   Route::middleware(['auth', 'role:super_admin,admin'])->group(...);
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            throw new HttpException(401, 'Unauthenticated.');
        }

        $allowed = array_map(
            fn (string $role) => Role::from($role),
            $roles,
        );

        if (! $user->hasAnyRole($allowed)) {
            throw new HttpException(403, 'You are not authorized to access this resource.');
        }

        return $next($request);
    }
}
