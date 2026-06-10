<?php

use App\Http\Livewire\User\ApplicationView;
use App\Http\Livewire\User\Dashboard;
use App\Http\Livewire\User\Form;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', Dashboard::class)->middleware('can:user:dashboard:view')->name('dashboard');

Route::get('form/{type}', Form::class)->middleware('can:user:form:view')->name('form.ffs')->where('type', 'ideabox|f0|f1|f2|f3');

Route::get('application/{application}', ApplicationView::class)->name('application.view');