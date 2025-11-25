<?php

use App\Http\Controllers\API\RestaurantController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\API\EmailVerificationController;


// Route::get('/restaurants', [RestaurantController::class, 'index'])->name('pages.listing');
// Route::get('/restaurants/{id}/menu', [RestaurantController::class, 'menu']);

// Route::post('/register', [RestaurantController::class, 'register']); //
// Route::post('/reslogin', [RestaurantController::class, 'login']);
// Route::middleware('auth:restaurant')->get('/user', [RestaurantController::class, 'user']);

// Route::middleware('auth:restaurant')->group(function () {

//     Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus']);
// });



// Route::middleware('auth:api')->group(function () {
//     Route::get('/restaurant/orders', [OrderController::class, 'restaurantOrders']);
// });


Route::post('/signup', [AuthController::class, 'signup']); // customer registration
Route::post('/login', [AuthController::class, 'login']);  // customer login

Route::middleware('auth:customer')->group(function () {
    Route::get('/User', [AuthController::class, 'user']);
    Route::post('/Logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/restaurants', [RestaurantController::class, 'menus']);

    Route::get('/my-orders', [OrderController::class, 'userOrders']);

    Route::get('/orders/{id}/payment-done', [OrderController::class, 'paymentDone']);
    Route::get('/notifications', [OrderController::class, 'notifications']);

    Route::post('/orders', [OrderController::class, 'store']); // customer places order
    Route::get('/orders', [OrderController::class, 'index']); // restaurant fetches orders
    Route::post('/email/verify/resend', [EmailVerificationController::class, 'resend']);
});

Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');

// Route::post('/orders', [OrderController::class, 'store']); // customer places order
// Route::get('/orders', [OrderController::class, 'index']); // restaurant fetches orders
// Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']);
