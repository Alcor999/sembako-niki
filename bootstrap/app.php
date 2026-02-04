<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'check.admin' => \App\Http\Middleware\CheckAdmin::class,
            'check.kasir' => \App\Http\Middleware\CheckKasir::class,
            'check.pelanggan' => \App\Http\Middleware\CheckPelanggan::class,
            'check.role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('notify:low-stock')->dailyAt('08:00');
        $schedule->command('report:monthly')->monthlyOn(1, '08:15');
        $schedule->command('remind:pending-checkout')->hourly();
        $schedule->command('orders:cancel-expired')->hourly();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
