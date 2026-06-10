<?php

use App\Http\Livewire\Cluster\ApplicationShow;
use App\Http\Livewire\Cluster\Dashboard;
use App\Http\Livewire\Cluster\Dashboardview;
use App\Http\Livewire\Cluster\ApplicationList;
use App\Http\Livewire\Cluster\ExpertForm;
use App\Http\Livewire\Cluster\ExpertPage;

use Illuminate\Support\Facades\Route;

Route::get('applications', Dashboard::class)->middleware('can:clusterco:dashboard:view')->name('applications');

Route::get('/applications/view', ApplicationList::class)->middleware('can:clusterco:applications:view')->name('applications.list');

Route::get('/applications/view/{application}', ApplicationShow::class)->middleware('can:clusterco:applications:view')->name('applications.show');

Route::get('dashboard', Dashboardview::class)->middleware('can:clusterco:dashboard:view')->name('dashboard');


Route::get('/experts', ExpertPage::class)->middleware('can:clusterco:expertadd:view')->name('experts');
Route::get('/experts/create', ExpertForm::class)->middleware('can:clusterco:expertadd:create')->name('experts.create');
Route::get('/experts/{model}', ExpertForm::class)->middleware('can:clusterco:expertadd:update')->name('experts.update');