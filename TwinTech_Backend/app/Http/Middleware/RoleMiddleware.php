<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Exceptions\ForbiddenException;
use App\Exceptions\UnauthorizedException;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::guard('api')->user();

        if ($user === null) {
            throw new UnauthorizedException;
        }

        $userRoles = $user->roles()
            ->pluck('role')
            ->map(fn ($role) => $role instanceof UserRole ? $role->value : $role)
            ->all();

        $hasValidRole = collect($userRoles)->contains(fn (string $role) => in_array($role, $roles, true));

        if (! $hasValidRole) {
            throw new ForbiddenException('You do not have permission to access this resource');
        }

        return $next($request);
    }
}
