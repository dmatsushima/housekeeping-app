<?php

use App\Http\Controllers\HouseKeepingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('housekeeping.index');
});

Route::get('/', [HouseKeepingController::class, 'index'])->name('index');
Route::post('/post', [HouseKeepingController::class, 'store'])->name('store');
Route::get('/edit/{id}', [HouseKeepingController::class, 'edit'])->name('housekeeping.edit');
Route::put('/update', [HouseKeepingController::class, 'update'])->name('housekeeping.update');
Route::post('/destroy/{id}', [HouseKeepingController::class, 'destroy'])->name('housekeeping.destroy');