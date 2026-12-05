<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // InfinityFree terminates TLS at the edge proxy before forwarding to Apache.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'hr' => \App\Http\Middleware\EnsureUserIsHr::class,
            'manager_or_hr' => \App\Http\Middleware\EnsureUserCanManageTeam::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request): Response {
            if ($response->getStatusCode() === 419 && ! $request->expectsJson()) {
                if ($request->is('login')) {
                    return redirect()
                        ->route('login')
                        ->withInput($request->only('email'))
                        ->withErrors(['email' => 'Phiên làm việc đã hết hạn, hệ thống vừa làm mới. Vui lòng đăng nhập lại.']);
                }

                return redirect()
                    ->back()
                    ->withInput($request->except(['password', 'password_confirmation', '_token']))
                    ->with('error', 'Phiên làm việc đã hết hạn, vui lòng thử lại.');
            }

            return $response;
        });
    })->create();
