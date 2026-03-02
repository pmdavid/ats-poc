<?php

use App\Livewire\ApplicationDetail;
use App\Livewire\ApplicationList;
use App\Livewire\JobApplicationForm;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', JobApplicationForm::class)->name('apply');
Route::get('/applications', ApplicationList::class)->name('applications.index');
Route::get('/applications/{id}', ApplicationDetail::class)->name('applications.show');
