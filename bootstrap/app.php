<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Set PHP timezone to Pakistan
date_default_timezone_set('Asia/Karachi');

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'check.role' => \App\Http\Middleware\CheckRole::class,
            'check.credits' => \App\Http\Middleware\CheckUserCredits::class,
            'track.credits' => \App\Http\Middleware\TrackCreditUsage::class,
            'validate.session' => \App\Http\Middleware\ValidateUserSession::class,
            'session.validity' => \App\Http\Middleware\CheckSessionValidity::class,
            'session.validity.simple' => \App\Http\Middleware\CheckSessionValiditySimple::class,
            'enhanced.session' => \App\Http\Middleware\EnhancedSessionValidation::class,
            'viewer.permissions' => \App\Http\Middleware\CheckViewerPermissions::class,
            'global.credit.restriction' => \App\Http\Middleware\GlobalCreditRestriction::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();