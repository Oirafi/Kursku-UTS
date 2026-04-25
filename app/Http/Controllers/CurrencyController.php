<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CurrencyController extends Controller
{
    private string $baseUrl = 'https://open.er-api.com/v6/latest';

    /**
     * Halaman utama — tampilkan kurs dari DB + form konversi
     */
    public function index()
    {
        $currencies   = $this->getAvailableCurrencies();
        $exchangeRates = ExchangeRate::orderBy('currency')->get();

        return view('currency.index', compact('currencies', 'exchangeRates'));
    }

    /**
     * Halaman daftar semua kurs terhadap base currency
     */
    public function rates(Request $request)
    {
        $base = strtoupper($request->get('base', 'USD'));
        $data = $this->fetchRates($base);

        if (!$data) {
            return back()->with('error', 'Gagal mengambil data kurs. Coba lagi.');
        }

        $currencies = $this->getAvailableCurrencies();

        return view('currency.rates', [
            'rates'      => $data['rates'],
            'base'       => $data['base_code'],
            'updated_at' => $data['time_last_update_utc'],
            'currencies' => $currencies,
        ]);
    }

    /**
     * Proses konversi mata uang (POST)
     */
    public function convert(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'from'   => 'required|string|size:3',
            'to'     => 'required|string|size:3',
        ]);

        $amount = (float) $request->amount;
        $from   = strtoupper($request->from);
        $to     = strtoupper($request->to);

        $data = $this->fetchRates($from);

        if (!$data || !isset($data['rates'][$to])) {
            return back()->with('error', 'Gagal melakukan konversi. Periksa kembali mata uang yang dipilih.');
        }

        $rate   = $data['rates'][$to];
        $result = $amount * $rate;

        $currencies   = $this->getAvailableCurrencies();
        $exchangeRates = ExchangeRate::orderBy('currency')->get();

        return view('currency.index', [
            'currencies'   => $currencies,
            'exchangeRates' => $exchangeRates,
            'result'       => $result,
            'amount'       => $amount,
            'from'         => $from,
            'to'           => $to,
            'rate'         => $rate,
            'updated_at'   => $data['time_last_update_utc'],
            'old_amount'   => $amount,
            'old_from'     => $from,
            'old_to'       => $to,
        ]);
    }

    /**
     * Ambil data kurs dari API (dengan cache 1 jam)
     */
    private function fetchRates(string $base): ?array
    {
        $cacheKey = "exchange_rates_{$base}";

        return Cache::remember($cacheKey, 3600, function () use ($base) {
            try {
                $response = Http::withoutVerifying()
                    ->timeout(15)
                    ->get("{$this->baseUrl}/{$base}");

                if ($response->successful()) {
                    $data = $response->json();

                    if (isset($data['result']) && $data['result'] === 'success') {
                        return $data;
                    }

                    Log::warning('API responded but result not success', ['data' => $data]);
                } else {
                    Log::error('API request failed', ['status' => $response->status()]);
                }
            } catch (\Exception $e) {
                Log::error('Currency API error: ' . $e->getMessage());
            }

            return null;
        });
    }

    /**
     * Ambil daftar mata uang yang tersedia
     */
    private function getAvailableCurrencies(): array
    {
        $data = $this->fetchRates('USD');
        if (!$data) return ['USD', 'SGD', 'JPY', 'EUR', 'GBP', 'AUD', 'MYR', 'SAR', 'CNY', 'HKD', 'IDR'];

        return array_keys($data['rates']);
    }
}