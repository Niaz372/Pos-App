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
    ->withMiddleware(function (Middleware $middleware): void {
        // 🎯 ল্যাঙ্গুয়েজের মিডলওয়্যারটি এখান থেকে সম্পূর্ণ রিমুভ করে ক্লিন করা হলো
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();