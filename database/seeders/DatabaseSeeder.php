<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $stocks = [
            ['ticker' => 'TLKM', 'company_name' => 'Telkom Indonesia', 'total_assets' => 1000, 'total_debt' => 200], // 20% (Lolos)
            ['ticker' => 'ASII', 'company_name' => 'Astra International', 'total_assets' => 1000, 'total_debt' => 300], // 30% (Lolos)
            ['ticker' => 'BRIS', 'company_name' => 'Bank Syariah Indonesia', 'total_assets' => 1000, 'total_debt' => 150], // 15% (Lolos)
            ['ticker' => 'ICBP', 'company_name' => 'Indofood CBP', 'total_assets' => 1000, 'total_debt' => 400], // 40% (Lolos)
            ['ticker' => 'GOTO', 'company_name' => 'GoTo Tokopedia', 'total_assets' => 1000, 'total_debt' => 800], // 80% (Gagal)
            ['ticker' => 'UNVR', 'company_name' => 'Unilever Indonesia', 'total_assets' => 1000, 'total_debt' => 500], // 50% (Gagal)
        ];

        foreach ($stocks as $stock) {
            Company::create($stock);
        }
    }
}
