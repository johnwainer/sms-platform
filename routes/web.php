<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\CallerIdController;
use App\Http\Controllers\UserController;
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
})->name('home');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Messages
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/create', [MessageController::class, 'create'])->name('create');
        Route::post('/', [MessageController::class, 'store'])->name('store');
        Route::get('/{message}', [MessageController::class, 'show'])->name('show');
        Route::get('/{message}/edit', [MessageController::class, 'edit'])->name('edit');
        Route::put('/{message}', [MessageController::class, 'update'])->name('update');
        Route::delete('/{message}', [MessageController::class, 'destroy'])->name('destroy');
        Route::get('/folder/{folder}', [MessageController::class, 'folder'])->name('folder');
    });
    
    // Caller IDs
    Route::prefix('caller-ids')->name('caller-ids.')->group(function () {
        Route::get('/', [CallerIdController::class, 'index'])->name('index');
        Route::get('/create', [CallerIdController::class, 'create'])->name('create');
        Route::post('/', [CallerIdController::class, 'store'])->name('store');
        Route::get('/{callerId}', [CallerIdController::class, 'show'])->name('show');
        Route::get('/{callerId}/edit', [CallerIdController::class, 'edit'])->name('edit');
        Route::put('/{callerId}', [CallerIdController::class, 'update'])->name('update');
        Route::delete('/{callerId}', [CallerIdController::class, 'destroy'])->name('destroy');
    });
    
    // User Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [UserController::class, 'profile'])->name('show');
        Route::get('/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/', [UserController::class, 'update'])->name('update');
    });
    
    // Statistics
    Route::get('/statistics', [DashboardController::class, 'statistics'])->name('statistics');
});