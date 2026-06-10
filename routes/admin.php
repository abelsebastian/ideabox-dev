<?php

use App\Http\Livewire\Admin\Application\ApplicationList;
use App\Http\Livewire\Admin\Application\ApplicationShow;
use App\Http\Livewire\Admin\Application\Dashboard;
use App\Http\Livewire\Admin\Cohort\CohortForm;
use App\Http\Livewire\Admin\Cohort\CohortPage;
use App\Http\Livewire\Admin\Expert\ExpertForm;
use App\Http\Livewire\Admin\Expert\ExpertPage;

use App\Http\Livewire\Admin\Cluster\ClusterPage;
use App\Http\Livewire\Admin\Cluster\ClusterForm;


use App\Http\Livewire\Admin\Role\RoleForm;
use App\Http\Livewire\Admin\Role\RolePage;
use App\Http\Livewire\Admin\User\UserForm;
use App\Http\Livewire\Admin\User\UserPage;
use Illuminate\Support\Facades\Route;

Route::get('/users', UserPage::class)->middleware('can:admin:users:view')->name('users');
Route::get('/users/create', UserForm::class)->middleware('can:admin:users:create')->name('users.create');
Route::get('/users/{model}', UserForm::class)->middleware('can:admin:users:update')->name('users.update');

Route::get('/roles', RolePage::class)->middleware('can:admin:roles:view')->name('roles');
Route::get('/roles/create', RoleForm::class)->middleware('can:admin:roles:create')->name('roles.create');
Route::get('/roles/{model}', RoleForm::class)->middleware('can:admin:roles:update')->name('roles.update');

Route::get('/applications', Dashboard::class)->middleware('can:admin:applications:view')->name('applications');
Route::get('/applications/view', ApplicationList::class)->middleware('can:admin:applications:view')->name('applications.list');
Route::get('/applications/view/{application}', ApplicationShow::class)->middleware('can:admin:applications:view')->name('applications.show');

Route::get('/cohorts', CohortPage::class)->middleware('can:admin:cohorts:view')->name('cohorts');
Route::get('/cohorts/create', CohortForm::class)->middleware('can:admin:cohorts:create')->name('cohorts.create');
Route::get('/cohorts/{model}', CohortForm::class)->middleware('can:admin:cohorts:update')->name('cohorts.update');

Route::get('/experts', ExpertPage::class)->middleware('can:admin:experts:view')->name('experts');
Route::get('/experts/create', ExpertForm::class)->middleware('can:admin:experts:create')->name('experts.create');
Route::get('/experts/{model}', ExpertForm::class)->middleware('can:admin:experts:update')->name('experts.update');


Route::get('/cluster', ClusterPage::class)->middleware('can:admin:cluster:view')->name('cluster');
Route::get('/cluster/create', ClusterForm::class)->middleware('can:admin:cluster:create')->name('cluster.create');
Route::get('/cluster/{model}', ClusterForm::class)->middleware('can:admin:cluster:update')->name('cluster.update');