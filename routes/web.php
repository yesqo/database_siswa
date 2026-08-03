<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('welcome');
});

route::get("/siswa", [SiswaController::class,"index"])->name("siswa.index");

route::get("/siswa/tambah", [SiswaController::class, 'create'])->name('siswa.create');

route::post("/siswa/simpan", [SiswaController::class, 'store'])->name('siswa.store');

route::get("/siswa/edit/{id}", [SiswaController::class, 'edit'])->name('siswa.edit');

route::put("/siswa/update/{id}", [SiswaController::class, 'update'])->name('siswa.update');

route::delete("/siswa/hapus/{id}", [SiswaController::class, 'destroy'])->name('siswa.destroy');

