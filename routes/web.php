<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================
// Authentication Routes
// ==========================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ==========================
// Admin Routes
// ==========================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');

    // Admin-only views
    Route::view('/inventory', 'inventory.admin-index')->name('inventory');
    Route::view('/reports', 'reports.admin-index')->name('reports');
    Route::view('/sales', 'sales.admin-index')->name('sales');
});

// ==========================
// Staff Routes
// ==========================
Route::middleware(['auth', 'role:staff,admin'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [StaffController::class, 'reports'])->name('reports');
});

// ==========================
// Shared Routes (Admin + Staff)
// ==========================
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    // Inventory
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::view('/', 'inventory.index')->name('index');
        Route::view('/search', 'inventory.search')->name('search');

        // Admin-only
        Route::middleware('role:admin')->group(function () {
            Route::view('/create', 'inventory.create')->name('create');
            Route::get('/{id}/edit', function ($id) {
                return view('inventory.edit', compact('id'));
            })->name('edit');
        });
    });

    // Sales
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::view('/create', 'sales.create')->name('create');
        Route::view('/history', 'sales.history')->name('history');
    });
});

// ==========================
// API Routes (AJAX helpers)
// ==========================
Route::middleware(['auth'])->prefix('api')->group(function () {
    Route::get('/user-info', function () {
        return response()->json([
            'user' => auth()->user(),
            'role' => auth()->user()->role,
            'permissions' => [
                'can_manage_inventory' => auth()->user()->isAdmin(),
                'can_view_reports' => true,
                'can_process_sales' => true,
            ]
        ]);
    });
});

// ==========================
// Debugging Route
// ==========================
Route::middleware('auth')->get('/test-auth', function () {
    return response()->json([
        'authenticated' => true,
        'user' => auth()->user(),
        'role' => auth()->user()->role,
    ]);
});
