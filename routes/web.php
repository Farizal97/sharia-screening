<?php

use Illuminate\Support\Facades\Route;

// Halaman Utama langsung nampilin Market Watch (Gak pake Welcome Laravel)
Route::get('/', function () {
    return view('market-watch');
});

// Ini cadangan kalau mau akses lewat url /market-watch
Route::get('/market-watch', function () {
    return view('market-watch');
});
