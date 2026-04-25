@extends('layouts.app')

@section('title', 'KursKu — Checkout Pembayaran')

@section('content')
<div class="animate" style="max-width: 500px; margin: 3rem auto;">
    
    <div class="card" style="text-align: center;">
        <div style="font-size:3rem; margin-bottom:1rem;">💳</div>
        <h2 style="font-family:var(--font-display); font-size:1.8rem; margin-bottom:0.5rem; color:var(--text);">Selesaikan Pembayaran</h2>
        <p style="color:var(--muted); font-size:0.9rem; margin-bottom:2rem;">Lakukan pembayaran agar saldo valas segera masuk ke akunmu.</p>
        
        <div style="background:var(--surface); border:1px solid var(--border); border-radius:8px; padding:1.25rem; margin-bottom:2rem; text-align:left;">
            <div class="summary-row">
                <span class="summary-label">Order ID</span>
                <span class="summary-value" style="font-family:var(--font-mono); font-size:0.8rem;">{{ $transaction->midtrans_order_id }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Beli</span>
                <span class="summary-value highlight">{{ number_format($transaction->amount_foreign, 4) }} {{ $transaction->currency }}</span>
            </div>
            <div class="summary-row" style="border-bottom:none; padding-bottom:0;">
                <span class="summary-label">Total IDR</span>
                <span class="summary-value" style="color:var(--accent2); font-size:1.25rem; font-weight:800;">
                    Rp {{ number_format($transaction->amount_idr, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <button id="pay-button" class="btn btn-primary" style="padding:1rem; font-size:1.1rem;">💰 Bayar Sekarang</button>
        
        <div style="margin-top:1.5rem;">
            <a href="{{ route('transaction.result', $transaction->id) }}" style="font-family:var(--font-mono); font-size:0.75rem; color:var(--muted); text-decoration:none;">
                Batalkan dan lihat detail transaksi →
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Load Midtrans Snap JS (Sandbox) --}}
{{-- Note: Jika environment diubah ke production, linknya harus menggunakan link production --}}
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        let snapToken = '{{ $snapToken }}';
        
        window.snap.pay(snapToken, {
            onSuccess: function(result){
                console.log(result);
                window.location.href = "{{ route('transaction.result', $transaction->id) }}";
            },
            onPending: function(result){
                console.log(result);
                window.location.href = "{{ route('transaction.result', $transaction->id) }}";
            },
            onError: function(result){
                console.log(result);
                alert("Payment failed!");
                window.location.href = "{{ route('transaction.result', $transaction->id) }}";
            },
            onClose: function(){
                console.log('Customer closed the popup without finishing the payment');
            }
        });
    };

    // Auto trigger saat halaman selesai dimuat (jika ingin otomatis langsung pop up tanpa nunggu klik)
    window.onload = function() {
        document.getElementById('pay-button').click();
    };
</script>
@endpush
