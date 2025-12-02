<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes (Cars + Transactions + Admin)
|--------------------------------------------------------------------------
|
| Routes are ordered so specific routes (create, edit, buy) are defined
| BEFORE the general `cars/{car}` show route to avoid accidental collisions.
| Also we add a numeric constraint on {car} for extra safety.
|
*/

// Home / car listing
Route::get('/', [CarController::class, 'index'])->name('home');
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');

// -----------------------------
// ADMIN (auth + admin) - create/store/edit/update/delete cars + admin panels
// -----------------------------
Route::middleware(['auth', 'admin'])->group(function () {
    // Create new car
    Route::get('cars/create', [CarController::class, 'create'])->name('cars.create');
    Route::post('cars', [CarController::class, 'store'])->name('cars.store');

    // Edit / update / delete (admin)
    Route::get('/cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit')->whereNumber('car');
    Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update')->whereNumber('car');
    Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy')->whereNumber('car');

    // Admin user management (role update)
    Route::get('/admin/users', [UserRoleController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/{user}/role', [UserRoleController::class, 'updateRole'])->name('admin.users.updateRole');
});

// -----------------------------
// ADMIN (prefixed) — transactions management (index/show/status)
// prefix + name = admin.*
// -----------------------------
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{transaction}', [AdminTransactionController::class, 'show'])->name('transactions.show');
    Route::post('transactions/{transaction}/status', [AdminTransactionController::class, 'updateStatus'])->name('transactions.updateStatus');
});

// -----------------------------
// AUTHENTICATED USER routes (buying + viewing own transactions + review)
// Controller methods expected on TransactionController:
//   - create(Request $request, Car $car)  => show buy form
//   - store(Request $request, Car $car)   => save transaction + upload proof
//   - index()                             => list user's transactions
//   - show(Transaction $transaction)      => detail (buyer or admin)
//   - review(Request $request, Transaction $transaction) => submit review
// -----------------------------
Route::middleware('auth')->group(function () {
    // Buy flow: show form, handle store (proof upload)
    Route::get('/cars/{car}/buy', [TransactionController::class, 'create'])
        ->name('transactions.create')
        ->whereNumber('car');

    Route::post('/cars/{car}/buy', [TransactionController::class, 'store'])
        ->name('transactions.store')
        ->whereNumber('car');

    // User transactions: list + detail
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');

    // Submit review (user)
    Route::post('/transactions/{transaction}/review', [TransactionController::class, 'review'])->name('transactions.review');
});

// -----------------------------
// PUBLIC: show car details (must be after the specific routes above)
// Add numeric constraint -> safer (rejects 'create' as param)
// -----------------------------
Route::get('/cars/{car}', [CarController::class, 'show'])
    ->name('cars.show')
    ->whereNumber('car');

// Include auth scaffolding (Breeze)
require __DIR__ . '/auth.php';
