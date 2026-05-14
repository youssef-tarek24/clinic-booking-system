<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\SanctumLoginContoller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(DoctorController::class)->group(function () {
    Route::get('/doctors', 'index');
    Route::post('/doctors', 'store');
    Route::get('/doctors/{id}', 'show');
    Route::put('/doctors/{id}', 'update');
    Route::delete('/doctors/{id}', 'delete');
    Route::delete('/doctors/{id}/force', 'forceDelete');
    Route::post('/doctors/{id}/restore', 'restore');
    Route::delete('/doctor/{id}/delete/image', 'deleteDoctorImage');
    Route::post('/doctor/{id}/add/image', 'addDoctorImage');
    Route::post('/doctor/{id}/clear/images', 'clearDoctorImages');
});

Route::controller(BookingController::class)->group(function () {
    Route::get('/booking', 'index');
    Route::get('/booking/{id}', 'show');
    Route::post('/booking/{locale}', 'store');
});

Route::post('/login', [SanctumLoginContoller::class, 'login']);
Route::get('/profile', function (Request $request) {
    return $request->user();
    // return Auth::user();
})->middleware('auth:sanctum');
