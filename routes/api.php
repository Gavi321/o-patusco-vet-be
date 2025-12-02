<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\VetController;
use App\Http\Controllers\AppointmentVetController;

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('storeAppointment');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/self', [AuthController::class, 'self'])->name('me');

    Route::post('/appointments/{appointment}/assign-vet', [AppointmentVetController::class, 'assignAppointmentToVet'])->name('assignVet');

    Route::apiResource('appointments', AppointmentController::class)->only(['index', 'show', 'update', 'destroy']);

    Route::get('/vets', [VetController::class, 'index'])->name('listVets');

    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
