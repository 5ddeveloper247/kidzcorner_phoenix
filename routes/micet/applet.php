<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:1,2', 'section:applet'])->group(function () {

    Route::get('/applet', function () {

        if (view()->exists('applet.index')) {
            return view('applet.index');
        }

        abort(404);

    });


    Route::get('/applet/{path}', function ($path) {

        $view = 'applet.' . str_replace('/', '.', $path);

        if (view()->exists($view)) {
            return view($view);
        }

        abort(404);

    })->where('path', '.*');

});
