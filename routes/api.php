<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\TravelRouteController; // Pastikan ini ditambahkan

// Public Routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Protected Routes (Harus pakai Token JWT)
Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    
    // Pemesanan Tiket
    Route::get('bookings', [BookingController::class, 'index']); // Melihat daftar pesanan
    Route::post('pesan-tiket', [BookingController::class, 'store']);
    
    // CRUD Rute Travel
    Route::apiResource('travel-routes', TravelRouteController::class);
});