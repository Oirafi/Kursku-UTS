@extends('layouts.app')

@section('title', 'KursKu — Hasil Transaksi')

@section('content')
<div class="animate" style="max-width: 560px; margin: 2rem auto;">

    @php
        $statusMap = [
            'success' => ['icon' => '✅', 'label' => 'Pembayaran Berhasil', 'color' => 'var(--success)', 'bg' => 'rgba(64,224,160,0.08)', 'border' => 'rgba(64,224,160,0.25)'],
            'failed'  => ['icon' => '❌', 'label' => 'Pembayaran Gagal',    'color' => 'var(--danger)',  'bg' => 'rgba(240,96,96,0.08)',  'border' => 'rgba(240,96,96,0.25)'],
            'pending' => ['icon' => '⏳', 'label' => 'Menunggu Pembayaran', 'color' => 'var(--warning)', 'bg' => 'rgba(240,160,64,0.08)', 'border' => 'rgba(240,160,64,0.25)'],
        ];
        $s = $statusMap[$transaction->status] ?? $statusMap['pending'];
    @endphp

    {{-- STATUS HEADER --}}
    <div style="text-align:center; padding:2.5rem 1rem; background:{{ $s['bg'] }}; border:1px solid {{ $s['border'] }}; border-radius:var(--radius); margin-bottom:1.5rem;">
        <div style="font-size:4rem; margin-bottom:0.75rem;">{{ $s['icon'] }}</div>
        <div style="font-family:var(--font-display); font-size:1.6rem; font-weight:800; color:{{ $s['color'] }}; letter-spacing:-0.02em;">
            {{ $s['label'] }}
        </div>
        <div style="font-family:var(--font-mono); font-size:0.75rem; color:var(--muted); margin-top:0.5rem;">
            Order ID: {{ $transaction->midtrans_order_id ?? '#'.$transaction->id }}
        </div>
    </div>

    {{-- DETAIL TRANSAKSI --}}
    <div class="card animate delay-1">
        <div class="card-title">Detail Transaksi</div>

        <div class="summary-row">
            <span class="summary-label">Mata Uang</span>
            <span class="summary-value" style="font-size:1.1rem; color:var(--accent);">{{ $transaction->currency }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Jumlah IDR Dibayar</span>
            <span class="summary-value">{{ $transaction->formatted_amount_idr }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Kurs Transaksi</span>
            <span class="summary-value">Rp {{ number_format($transaction->rate, 0, ',', '.') }} <span style="color:var(--muted); font-size:0.8em;">/ {{ $transaction->currency }}</span></span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Estimasi Valas Diterima</span>
            <span class="summary-value highlight">{{ number_format($transaction->amount_foreign, 4) }} {{ $transaction->currency }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Tanggal Transaksi</span>
            <span class="summary-value">{{ $transaction->created_at->format('d M Y, H:i') }}</span>
        </div>
        <div class="summary-row">
            <span class="summary-label">Status</span>
            <span>
                @php $sl = $transaction->status_label; @endphp
                <span class="badge {{ $sl['class'] }}">{{ $sl['label'] }}</span>
            </span>
        </div>
    </div>

    {{-- ACTIONS --}}
    <div style="display:flex; gap:1rem; margin-top:1.5rem; flex-wrap:wrap;">
        <a href="{{ route('dashboard') }}" class="btn btn-outline" style="flex:1; justify-content:center;">
            📋 Lihat Riwayat
        </a>
        <a href="{{ route('currency.index') }}" class="btn btn-primary" style="flex:1; margin-top:0;">
            🏠 Kembali ke Beranda
        </a>
    </div>

    @if($transaction->status === 'pending' && $transaction->midtrans_payment_url)
    <div style="text-align:center; margin-top:1rem;">
        <a href="{{ $transaction->midtrans_payment_url }}" class="btn btn-success" style="width:auto; padding:0.7rem 2rem;">
            💳 Kembali ke Halaman Pembayaran
        </a>
    </div>
    @endif
</div>
@endsection
