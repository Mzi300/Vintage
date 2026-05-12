<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return view('welcome');
});

// Temporary route for deployment - DELETE THIS AFTER RUNNING
Route::get('/deploy-setup', function () {
    // Generate APP_KEY if it's empty
    if (!env('APP_KEY')) {
        Artisan::call('key:generate', ['--force' => true]);
    }
    
    Artisan::call('migrate:fresh --seed --force');
    return "Application key generated, database migrations and seeding finished!";
});
