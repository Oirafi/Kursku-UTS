<?php

namespace App\Http\Controllers;

use App\Models\ExchangeRate;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Notification;

class TransactionController extends Controller
{
    public function __construct()
    {
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$clientKey    = config('midtrans.client_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized  = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds        = config('midtrans.is_3ds');
    }

    // ─── FORM BELI ──────────────────────────────────────
    public function showBuy(string $currency)
    {
        $rate = ExchangeRate::byCurrency($currency)->first();

        if (!$rate) {
            return redirect()->route('currency.index')
                ->with('error', "Mata uang {$currency} tidak tersedia untuk dibeli.");
        }

        return view('currency.buy', compact('rate'));
    }

    // ─── PROSES BELI & REDIRECT KE MIDTRANS ─────────────
    public function storeBuy(Request $request)
    {
        $request->validate([
            'currency'   => 'required|string|max:10',
            'amount_idr' => 'required|numeric|min:10000',
        ]);

        $currency = strtoupper($request->currency);
        $rate = ExchangeRate::byCurrency($currency)->firstOrFail();

        $amountIdr     = (float) $request->amount_idr;
        $amountForeign = $amountIdr / $rate->sell_rate;
        $orderId       = 'KURSKU-' . strtoupper(Str::random(10)) . '-' . time();

        // Simpan transaksi
        $transaction = Transaction::create([
            'user_id'        => Auth::id(),
            'currency'       => $currency,
            'amount_idr'     => $amountIdr,
            'rate'           => $rate->sell_rate,
            'amount_foreign' => $amountForeign,
            'status'         => 'pending',
            'midtrans_order_id' => $orderId,
        ]);

        // Buat Snap Payment
        try {
            $params = [
                'transaction_details' => [
                    'order_id'     => $orderId,
                    'gross_amount' => (int) $amountIdr,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email'      => Auth::user()->email,
                ],
                'item_details' => [
                    [
                        'id'       => $currency,
                        'price'    => (int) $amountIdr,
                        'quantity' => 1,
                        'name'     => "Pembelian Valuta Asing {$currency}",
                    ],
                ],
                'callbacks' => [
                    'finish' => route('transaction.result', $transaction->id),
                ],
            ];

            $snapToken = Snap::getSnapToken($params);

            // Jika sebelumnya kita return redirect URL, sekarang kita kembalikan view yang punya tombol popup snap.
            // Kita juga tetep bisa update midtrans_payment_url dengan snap redirect url jika mau, atau kita skip saja untuk token base.

            // Opsional: Untuk jaga-jaga kalau user mau link / reload pakai redirect URL
            // $snapUrl   = Snap::createTransaction($params)->redirect_url;
            // $transaction->update(['midtrans_payment_url' => $snapUrl]);

            return view('transactions.checkout', compact('transaction', 'snapToken'));

        } catch (\Exception $e) {
            $transaction->update(['status' => 'failed']);
            return redirect()->route('transaction.result', $transaction->id)
                ->with('error', 'Gagal menghubungi payment gateway: ' . $e->getMessage());
        }
    }

    // ─── HALAMAN HASIL TRANSAKSI ─────────────────────────
    public function result(Transaction $transaction)
    {
        // Pastikan user hanya bisa lihat transaksinya sendiri
        if ($transaction->user_id !== Auth::id()) {
            abort(403);
        }

        return view('transactions.result', compact('transaction'));
    }

    // ─── DASHBOARD / RIWAYAT ────────────────────────────
    public function history()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('transactions.history', compact('transactions'));
    }

    // ─── MIDTRANS CALLBACK (Webhook) ─────────────────────
    public function callback(Request $request)
    {
        try {
            $notif = new Notification();

            $orderId           = $notif->order_id;
            $transactionStatus = $notif->transaction_status;
            $fraudStatus       = $notif->fraud_status;

            $transaction = Transaction::where('midtrans_order_id', $orderId)->first();
            if (!$transaction) return response('Transaction not found', 404);

            // Tentukan status akhir
            if ($transactionStatus === 'capture') {
                $status = ($fraudStatus === 'accept') ? 'success' : 'failed';
            } elseif (in_array($transactionStatus, ['settlement'])) {
                $status = 'success';
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $status = 'failed';
            } else {
                $status = 'pending';
            }

            $transaction->update(['status' => $status]);

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
