<?php

use App\Http\Controllers\HouseKeepingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// トップページで家計簿一覧（ログイン必須）
Route::get('/', [HouseKeepingController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('housekeepings.index');

// ダッシュボードは使わないなら削除してもOK
// Breeze標準のプロフィール機能は残す
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 家計簿関連（ログイン必須）
Route::middleware('auth')->group(function () {
    Route::get('/housekeepings', [HouseKeepingController::class, 'index'])->name('housekeepingsindex');
    Route::post('/housekeepings/post', [HouseKeepingController::class, 'store'])->name('housekeepings.store');
    Route::get('/housekeepings/edit/{id}', [HouseKeepingController::class, 'edit'])->name('housekeepings.edit');
    Route::put('/housekeepings/update', [HouseKeepingController::class, 'update'])->name('housekeepings.update');
    Route::delete('/housekeepings/destroy/{id}', [HouseKeepingController::class, 'destroy'])->name('housekeepings.destroy');
});

require __DIR__.'/auth.php';
