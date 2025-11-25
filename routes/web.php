<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\API\RestaurantController;

require __DIR__ . '/auth.php';


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// resturant routes
Route::middleware('auth')->group(function () {
    Route::resource('tables', TableController::class);
    Route::resource('menus', MenuController::class);

    Route::prefix('menus')->name('menus.')->group(function () {
        // List all menus
        Route::get('/', [MenuController::class, 'index'])->name('index');

        // Show form to create a new menu
        Route::get('/create', [MenuController::class, 'create'])->name('create');

        // Store a new menu
        Route::post('/', [MenuController::class, 'store'])->name('store');

        // Show a specific menu
        Route::get('/{menu}', [MenuController::class, 'show'])->name('show');

        // Show form to edit a menu
        Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');

        // Update a specific menu
        Route::post('/{menu}', [MenuController::class, 'update'])->name('update');

        // Delete a specific menu
        Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
    });

    // Route::get('/menus', [MenuApiController::class, 'index']);
    // Route::post('/menus', [MenuApiController::class, 'store']);

    Route::get('/restaurant/orders', [OrderController::class, 'restaurantOrders']);
    Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus']);
});
Route::get('/restaurants', [RestaurantController::class, 'index'])->name('pages.listing');
// Route::put('/menus/{id}', [MenuController::class, 'update'])->name('menus.update');
// Route::get('/restaurant/orders', function () {
//     return Inertia::render('Restaurant/Orders');
// })->name('restaurant.orders');
