<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;

class ShariaStockController extends Controller
{
    public function index()
    {
        $stocks = Company::all()->filter(function ($item) {
            // Syarat: total_debt / total_assets < 45% (0.45)
            if ($item->total_assets <= 0) return false;
            return ($item->total_debt / $item->total_assets) < 0.45;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Screening Syariah: Rasio Utang < 45%',
            'data' => $stocks->values()
        ]);
    }
}
