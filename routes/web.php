<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OwnerController;

Route::get('/', function () {
    return redirect('/owners');
});

Auth::routes();

Route::resource('owners', OwnerController::class)->middleware('auth');
