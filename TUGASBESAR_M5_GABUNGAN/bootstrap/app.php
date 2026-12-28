<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'cek.login' => \App\Http\Middleware\CekLogin::class,
            'role' => \App\Http\Middleware\CekRole::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (QueryException $e, Request $request) {
    if (! $request->isMethod('DELETE') ||
        (int) ($e->errorInfo[1] ?? 0) !== 1451) {
        return null;
    }

    $pesan = 'Data masih digunakan. Penghapusan dibatalkan.';

    if ($request->is('api/*') || $request->expectsJson()) {
        return response()->json([
            'success' => false,
            'message' => $pesan,
            'data' => null,
        ], 409);
    }

    return back()->with('relasi_gagal', $pesan);
});
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
