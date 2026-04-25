<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\DB;

class ExchangeRateSeeder extends Seeder
{
    /**
     * Seed dummy exchange rates (IDR per 1 unit valas)
     * buy_rate  = harga bank beli valas dari nasabah (kita jual: nasabah dapat ini)
     * sell_rate = harga bank jual valas ke nasabah (nasabah beli: bayar ini)
     */
    public function run(): void
    {
        $rates = [
            ['currency' => 'USD', 'buy_rate' => 16250.00,  'sell_rate' => 16450.00],
            ['currency' => 'SGD', 'buy_rate' => 12100.00,  'sell_rate' => 12300.00],
            ['currency' => 'JPY', 'buy_rate' => 108.50,    'sell_rate' => 110.50],
            ['currency' => 'EUR', 'buy_rate' => 17500.00,  'sell_rate' => 17750.00],
            ['currency' => 'GBP', 'buy_rate' => 20500.00,  'sell_rate' => 20850.00],
            ['currency' => 'AUD', 'buy_rate' => 10500.00,  'sell_rate' => 10700.00],
            ['currency' => 'MYR', 'buy_rate' => 3650.00,   'sell_rate' => 3750.00],
            ['currency' => 'SAR', 'buy_rate' => 4300.00,   'sell_rate' => 4400.00],
            ['currency' => 'CNY', 'buy_rate' => 2250.00,   'sell_rate' => 2300.00],
            ['currency' => 'HKD', 'buy_rate' => 2085.00,   'sell_rate' => 2120.00],
        ];

        foreach ($rates as $rate) {
            ExchangeRate::updateOrCreate(
                ['currency' => $rate['currency']],
                ['buy_rate' => $rate['buy_rate'], 'sell_rate' => $rate['sell_rate']]
            );
        }
    }
}
