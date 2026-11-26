<?php

use App\Http\Middleware\Checkrole;
use App\Http\Middleware\DecodeSafeContentMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            DecodeSafeContentMiddleware::class,
        ]);
        $middleware->alias([
            'checkrole' => Checkrole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            $msg = 'Peringatan: Ukuran file yang diunggah melebihi batas ketentuan maksimal (Maks. 20 MB per file). Silakan pilih file dengan ukuran lebih kecil.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 413);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['foto' => $msg])
                ->with('upload_warning', $msg);
        });
    })->create();
