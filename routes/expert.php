<?php

use App\Http\Livewire\Expert\ApplicationShow;
use App\Http\Livewire\Expert\Dashboard;
use App\Http\Livewire\Expert\MilestoneShow;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', Dashboard::class)->middleware(['expert.active','can:expert:dashboard:view' ])->name('dashboard');

Route::get('/applications/view/{application}', ApplicationShow::class)->middleware(['expert.active','can:expert:applications:view' ])->name('applications.show');
Route::get('/milestone/{application}', MilestoneShow::class)->middleware(['expert.active','can:expert:applications:view' ])->name('milestones.show');

