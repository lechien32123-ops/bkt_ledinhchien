<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SanPhamController;
use App\Http\Controllers\DanhMucController;

Route::get('/', function () {
    return redirect()->route('sanpham.index');
});

// Resource routes cho SanPham
Route::resource('sanpham', SanPhamController::class);

// Soft delete, restore, force delete
Route::get('sanpham-trashed', [SanPhamController::class, 'trashed'])->name('sanpham.trashed');
Route::get('sanpham-restore/{id}', [SanPhamController::class, 'restore'])->name('sanpham.restore');
Route::delete('sanpham-force-delete/{id}', [SanPhamController::class, 'forceDelete'])->name('sanpham.forceDelete');


Route::resource('danhmuc', DanhMucController::class);

