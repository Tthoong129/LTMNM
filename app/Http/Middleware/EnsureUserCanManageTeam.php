<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanManageTeam
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->canManageTeam()) {
            return redirect()->route('dashboard')->with('error', 'Bạn không có quyền truy cập chức năng quản lý này.');
        }

        return $next($request);
    }
}
