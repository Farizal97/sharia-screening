<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ShariaStockController;

Route::get('/sharia-stocks', [ShariaStockController::class, 'index']);
