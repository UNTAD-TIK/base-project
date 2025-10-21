<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SwitchRoleController;

Route::get('/', function () {
    return view('welcome');
});

// Switch Role route
Route::post('/switch-role', [SwitchRoleController::class, 'switch'])->middleware('auth')->name('switch-role');
