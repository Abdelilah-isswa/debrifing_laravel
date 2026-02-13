<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    private string $role;

    public function __construct(string $role = '')
    {
        $this->role = $role;
    }

    public function handle($request, Closure $next, $role)
    {
        if (!Auth::check() || Auth::user()->role !== $role) {
            abort(403);
        }
        return $next($request);
    }
}
