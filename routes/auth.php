<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Livewire\Auth\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('login', Login::class)->name('login');
// Route::post('login', [LoginController::class, 'authenticate']);
// Route::get('verify-login/{user}/{token}', [LoginController::class, 'verify'])->name('verify-login');

