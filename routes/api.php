<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "hola";
});

Route::resource("users", \App\Http\Controllers\UserController::class, ["except" => ["create", "edit"]]);
Route::post("users/{user}/upload-image", [\App\Http\Controllers\UserController::class, "uploadImage"])->name("upload-image");
