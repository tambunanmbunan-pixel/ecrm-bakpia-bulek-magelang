<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('checkout')) {
                $request->session()->flash('access_notice', 'Silakan login atau daftar akun terlebih dahulu agar pesanan, ulasan, dan poin loyalitas tercatat di akun Anda.');
                $request->session()->put('url.intended', route('checkout'));
            }
            if ($request->is('member/testimoni', 'member/pengaduan')) {
                $request->session()->flash('access_notice', 'Silakan login atau daftar akun terlebih dahulu agar ulasan, pengaduan, dan poin loyalitas tercatat di akun Anda.');
                $request->session()->put('url.intended', url($request->path()));
            }

            return $request->is('admin', 'admin/*', 'owner', 'owner/*')
                ? route('staff.login')
                : route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
