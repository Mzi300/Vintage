<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return view('welcome');
});

// Temporary route for deployment - DELETE THIS AFTER RUNNING
Route::get('/deploy-setup', function () {
    Artisan::call('migrate:fresh --seed --force');
    return "Database migrations and seeding finished!";
});
