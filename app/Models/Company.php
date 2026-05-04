<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    // Biar gak error pas ngisi data (Mass Assignment)
    protected $fillable = ['ticker', 'company_name', 'total_assets', 'total_debt', 'is_sharia'];
}
