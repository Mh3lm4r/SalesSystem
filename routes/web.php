<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\AuthController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Debug route
Route::get('/debug-auth', function() {
    $user = App\Models\User::where('email', 'admin@example.com')->first();
    if($user) {
        return response()->json([
            'user_exists' => true,
            'email' => $user->email,
            'password_hash' => $user->password,
            'hash_check' => Hash::check('password', $user->password)
        ]);
    }
    return response()->json(['user_exists' => false]);
});

// Create user route
Route::get('/create-user', function() {
    try {
        $user = App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password'
        ]);
        return response()->json([
            'success' => true,
            'user' => $user->email,
            'message' => 'User created successfully'
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('sales.index');
    });

    // Sales routes
    Route::resource('sales', SalesController::class);

    // Products routes
    Route::resource('products', ProductsController::class);

    // Customers routes
    Route::resource('customers', CustomersController::class);
});
