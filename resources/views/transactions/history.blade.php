@extends('layouts.app')

@section('title', 'KursKu — Dashboard')

@section('content')
<div class="hero animate" style="text-align:left; padding:2rem 0 1.5rem;">
    <div class="hero-tag">📋 Dashboard</div>
    <h1 style="font-size:clamp(1.8rem,5vw,2.8rem);">Halo, <em>{{ Auth::user()->name }}</em>!</h1>
    <p style="max-width:none;">Riwayat transaksi pembelian valuta asing kamu.</p>
</div>

{{-- STATS --}}
@php
    $total   = $transactions->total();
    $success = $transactions->getCollection()->where('status', 'success')->count();
    $pending = $transactions->getCollection()->where('status', 'pending')->count();
    $failed  = $transactions->getCollection()->where('status', 'failed')->count();
@endphp

<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(180px, 1fr)); gap:1rem; margin-bottom:2rem;" class="animate delay-1">
    <div class="card" style="padding:1.25rem; text-align:center;">
        <div style="font-family:var(--font-mono); font-size:0.68rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.5rem;">Total Transaksi</div>
        <div style="font-family:var(--font-display); font-size:2rem; font-weight:800; color:var(--text);">{{ $transactions->total() }}</div>
    </div>
    <div class="card" style="padding:1.25rem; text-align:center; border-color:rgba(64,224,160,0.2);">
        <div style="font-family:var(--font-mono); font-size:0.68rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.5rem;">Berhasil</div>
        <div style="font-family:var(--font-display); font-size:2rem; font-weight:800; color:var(--success);">{{ Auth::user()->transactions()->where('status','success')->count() }}</div>
    </div>
    <div class="card" style="padding:1.25rem; text-align:center; border-color:rgba(240,160,64,0.2);">
        <div style="font-family:var(--font-mono); font-size:0.68rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.5rem;">Pending</div>
        <div style="font-family:var(--font-display); font-size:2rem; font-weight:800; color:var(--warning);">{{ Auth::user()->transactions()->where('status','pending')->count() }}</div>
    </div>
    <div class="card" style="padding:1.25rem; text-align:center; border-color:rgba(240,96,96,0.2);">
        <div style="font-family:var(--font-mono); font-size:0.68rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.5rem;">Gagal</div>
        <div style="font-family:var(--font-display); font-size:2rem; font-weight:800; color:var(--danger);">{{ Auth::user()->transactions()->where('status','failed')->count() }}</div>
    </div>
</div>

{{-- HISTORY TABLE --}}
<div class="card animate delay-2" style="padding:0;">
    <div style="padding:1.5rem 1.5rem 1rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <div>
            <div class="section-title">Riwayat Transaksi</div>
            <div class="section-sub">Semua transaksi pembelian valuta asing kamu</div>
        </div>
        <a href="{{ route('currency.index') }}" class="btn btn-outline" style="padding:0.6rem 1.2rem; margin:0;">
            + Beli Lagi
        </a>
    </div>

    @if($transactions->isEmpty())
        <div style="text-align:center; padding:4rem 2rem; color:var(--muted);">
            <div style="font-size:3rem; margin-bottom:1rem;">📭</div>
            <div style="font-family:var(--font-mono); font-size:0.88rem;">Belum ada transaksi.</div>
            <div style="margin-top:1rem;">
                <a href="{{ route('currency.index') }}" class="btn btn-primary" style="width:auto; padding:0.7rem 2rem;">
                    Mulai Beli Valas →
                </a>
            </div>
        </div>
    @else
        <div class="table-wrap" style="border:none; border-radius:0; border-top:1px solid var(--border);">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Mata Uang</th>
                        <th>Jumlah IDR</th>
                        <th>Kurs</th>
                        <th>Valas Didapat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $tx)
                    <tr>
                        <td style="color:var(--muted); font-size:0.75rem;">{{ $tx->id }}</td>
                        <td style="color:var(--muted); font-size:0.78rem;">{{ $tx->created_at->format('d M Y') }}<br><span style="font-size:0.7rem;">{{ $tx->created_at->format('H:i') }}</span></td>
                        <td><span class="currency-code">{{ $tx->currency }}</span></td>
                        <td>{{ $tx->formatted_amount_idr }}</td>
                        <td>{{ number_format($tx->rate, 0, ',', '.') }}</td>
                        <td style="color:var(--accent2);">{{ number_format($tx->amount_foreign, 4) }}</td>
                        <td>
                            @php $sl = $tx->status_label; @endphp
                            <span class="badge {{ $sl['class'] }}">{{ $sl['label'] }}</span>
                        </td>
                        <td>
                            <a href="{{ route('transaction.result', $tx->id) }}"
                               style="font-family:var(--font-mono); font-size:0.72rem; color:var(--accent2); text-decoration:none; border:1px solid rgba(64,192,240,0.25); padding:0.2rem 0.6rem; border-radius:5px; display:inline-block; transition:all 0.15s;"
                               onmouseover="this.style.background='rgba(64,192,240,0.1)'"
                               onmouseout="this.style.background='transparent'">
                                Detail →
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($transactions->hasPages())
        <div style="padding:1.25rem 1.5rem; border-top:1px solid var(--border); display:flex; justify-content:center;">
            {{ $transactions->links() }}
        </div>
        @endif
    @endif
</div>
@endsection
