<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    protected $fillable = ['currency', 'buy_rate', 'sell_rate'];

    /**
     * Scope untuk mencari berdasarkan kode mata uang
     */
    public function scopeByCurrency($query, string $currency)
    {
        return $query->where('currency', strtoupper($currency));
    }

    /**
     * Format buy_rate dengan pemisah ribuan IDR
     */
    public function getFormattedBuyRateAttribute(): string
    {
        return number_format($this->buy_rate, 2, ',', '.');
    }

    public function getFormattedSellRateAttribute(): string
    {
        return number_format($this->sell_rate, 2, ',', '.');
    }
}
