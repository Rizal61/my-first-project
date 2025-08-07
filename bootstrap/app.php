<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\AdminMiddleware; // Import middleware Anda
use App\Http\Middleware\PegawaiMiddleware; // Import middleware Anda
use App\Http\Middleware\RedirectIfAuthenticated; // Pastikan ini juga diimport

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Daftarkan middleware alias di sini
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'pegawai' => PegawaiMiddleware::class,
            // Jika Anda juga ingin memodifikasi RedirectIfAuthenticated, pastikan aliasnya ada di sini
            'redirect_if_authenticated' => RedirectIfAuthenticated::class,
        ]);

        // Anda juga bisa menambahkan middleware ke grup web atau api jika diperlukan
        // $middleware->web(append: [
        //     \App\Http\Middleware\HandleInertiaRequests::class,
        //     \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        // ]);

        // Atau tambahkan middleware global di sini
        // $middleware->append(
        //     \App\Http\Middleware\TrustProxies::class,
        // );

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

