<?php

use App\Helpers\HtmlToDoc;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\SubmissionController;
use App\Http\Livewire\User\LinkUid;
use App\Http\Livewire\User\Profile;
use App\Models\Application;
use Hashids\Hashids;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::get('dashboard', function(){
    if(auth()->user()->can('admin:applications:view')){
        return redirect()->route('admin.applications');
    }
   elseif(auth()->user()->can('clusterco:dashboard:view')){
    return redirect()->route('cluster.dashboard');
}
    elseif(auth()->user()->can('expert:dashboard:view')){
        return redirect()->route('expert.dashboard');
    }
    elseif(auth()->user()->can('user:dashboard:view')){
        return redirect()->route('user.dashboard');
    }

})->middleware(['auth'])->name('dashboard');

Route::redirect('expert.dashboard', 'expert/dashboard');
Route::redirect('cluster.dashboard', 'cluster/dashboard');


Route::get('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('profile', Profile::class)->middleware(['auth', 'uid-status'])->name('profile');
Route::get('linkuid', LinkUid::class)->middleware(['auth', 'no-uid'])->name('linkuid');

Route::get('playbook/{application}/download', [PdfController::class, 'download'])->middleware(['auth', 'signed'])->name('playbook');

Route::get('storage/application/{form}/{file}', function($form, $file){
    $url = Storage::disk('local')->response('application/'.$form.'/'.$file, Carbon::now()->addMinutes(5));
    return $url;
    // return redirect($url);
})->name('storage')->middleware('signed');

Route::get('storage/{folder}/{file}', function($folder, $file){
    $url = Storage::disk('local')->response($folder.'/'.$file, Carbon::now()->addMinutes(5));
    return $url;
    // return redirect($url);
})->name('storage');

Route::get('/submissions/{application}', [ SubmissionController::class, 'view' ])->middleware('signed')->name('submissions.view');

Route::get('test', function(){

    $htd = new HtmlToDoc();

    $htmlContent = ' 
    <h1>Hello World!</h1> 
    <p>This document is created from HTML.</p>';

    return $htd->createDoc($htmlContent, "my-document.docx", true);

    $application = Application::first();
    return URL::signedRoute('submissions.view', [$application->hid]);

    $q = User::query()->byHash('gMbKm9Dm7YR1pVMXMg5');

    dd($q);

    // $perms = config('perms');
    // dd($perms);

    $user  = User::first();

    return $user;

    $hashid = new Hashids('users', 5);
    dd($hashid->encode(1));
});


Route::get(
    '/admin/experts/status/{id}',
    [\App\Http\Controllers\Admin\ExpertStatusController::class, 'toggle']
)->name('admin.experts.status');