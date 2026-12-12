<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();
        if (!$user || !$user->role) {
            abort(403, 'Bạn không có quyền truy cập.');
        }
        $roleName = $user->role->role_name;
        if (!in_array($roleName, $roles, true)) {
            abort(403, 'Bạn không có quyền thực hiện chức năng này.');
        }
        return $next($request);
    }
}