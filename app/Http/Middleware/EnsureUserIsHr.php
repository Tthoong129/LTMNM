<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsHr
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isHr()) {
            return redirect()->route('dashboard')->with('error', 'Bạn không có quyền truy cập chức năng này dành riêng cho Quản trị viên Nhân sự (HR).');
        }

        return $next($request);
    }
}

