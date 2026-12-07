<?php

use App\Http\Middleware\EnsureRole;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => EnsureRole::class]);

        // User yang sudah login & membuka /login atau /register diarahkan ke beranda.
        $middleware->redirectUsersTo('/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Semua error pada /api/* dikembalikan sebagai JSON { success:false, message } (dibaca app.js).
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*') || $request->expectsJson());

        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $status = match (true) {
                $e instanceof ValidationException => 422,
                $e instanceof AuthenticationException => 401,
                $e instanceof AuthorizationException => 403,
                $e instanceof ModelNotFoundException => 404,
                $e instanceof TokenMismatchException => 419,
                $e instanceof HttpExceptionInterface => $e->getStatusCode(),
                default => null,
            };

            if ($status === null) {
                return null; // error server (500) ditangani handler bawaan
            }

            $custom = trim((string) $e->getMessage());

            $message = match (true) {
                $e instanceof ValidationException => $e->validator->errors()->first(),
                $status === 401 => 'Silakan login terlebih dahulu.',
                $status === 419 => 'Sesi kedaluwarsa, muat ulang halaman lalu coba lagi.',
                $status === 404 => $custom !== '' && ! str_contains($custom, 'No query results') && $custom !== 'Not Found'
                    ? $custom : 'Data tidak ditemukan.',
                $status === 405 => 'Method tidak diizinkan.',
                $status === 429 => 'Terlalu banyak permintaan, coba lagi sebentar.',
                $status === 403 => $custom !== '' && $custom !== 'This action is unauthorized.' && $custom !== 'Forbidden'
                    ? $custom : 'Anda tidak memiliki akses.',
                default => $custom !== '' ? $custom : 'Permintaan gagal.',
            };

            return response()->json(['success' => false, 'message' => $message], $status);
        });
    })->create();
