<?php

use App\Http\Middleware\PoliceMan;
use App\Http\Middleware\SetLocale;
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
        //

        // على صفحات معينة  من خلال الراوت
    //  $middleware->alias([
    //      'PoliceMan'=>PoliceMan::class
    //  ]);

        // على كل الصفحات    عام
    //   $middleware->append(PoliceMan::class);

        // على كل الصفحات عام  لاضافة  تبديل اللغة
          $middleware->web(append:[ SetLocale::class]);


    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();