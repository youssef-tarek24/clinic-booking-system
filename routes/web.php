<?php

use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\UserController;
use App\Models\Major;
use Illuminate\Support\Facades\Auth;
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

Route::get('/home', [UserController::class, 'index']);

Route::middleware('auth')->group(function () { // middleware group
    Route::get('/majors', [MajorController::class, 'index'])->name('major.index')->middleware('auth');
    Route::delete('/majors/{id}', [MajorController::class, 'destroy'])->name('majors.delete');
    Route::get('/majors/{id}/edit', [MajorController::class, 'edit'])->name('major.edit');
    Route::post('/majors/{id}', [MajorController::class, 'update'])->name('major.update');
    Route::get('/major/create', [MajorController::class, 'create'])->name('major.create');
    Route::post('/majors', [MajorController::class, 'store'])->name('major.store');
    Route::resource('doctor', DoctorController::class);
    Route::get('/majors/{major}', [MajorController::class, 'show'])->name('major.show');
});

// Route::post('/login', [CustomLoginController::class, 'login'])->name('login'); // whom perform the logic
// Route::get('/login', [CustomLoginController::class, 'loginView'])->name('login.view')->middleware('guest'); // whom return the view
// Route::post('/logout', [CustomLoginController::class, 'logout'])->name('logout.view');

Auth::routes();
// Auth::routes(['verify' => true]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
