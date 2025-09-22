<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('one', [\App\Http\Controllers\AppController::class, "one"])-> name("one");
Route::get('two', [\App\Http\Controllers\AppController::class, "two"])-> name("two");
