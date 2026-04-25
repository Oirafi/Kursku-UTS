@extends('layouts.app')

@section('title', "KursKu — Beli {{ $rate->currency }}")

@section('content')
<div class="animate" style="max-width: 560px; margin: 2rem auto;">

    {{-- BACK --}}
    <a href="{{ route('currency.index') }}" style="display:inline-flex; align-items:center; gap:0.4rem; font-family:var(--font-mono); font-size:0.78rem; color:var(--muted); text-decoration:none; margin-bottom:1.5rem; transition:color 0.2s;" onmouseover="this.style.color='var(--accent2)'" onmouseout="this.style.color='var(--muted)'">
        ← Kembali ke Beranda
    </a>

    <div class="hero animate" style="padding:1.5rem 0 1rem; text-align:left;">
        <div class="hero-tag">💱 Beli Valuta Asing</div>
        <h1 style="font-size: clamp(1.8rem, 5vw, 2.8rem);">Beli <em>{{ $rate->currency }}</em></h1>
        <p>Masukkan jumlah IDR yang ingin kamu gunakan untuk membeli {{ $rate->currency }}</p>
    </div>

    {{-- KURS INFO ─── --}}
    <div style="display:flex; gap:1rem; margin-bottom:1.5rem;" class="animate delay-1">
        <div class="card" style="flex:1; padding:1.rem; text-align:center; padding:1.25rem;">
            <div style="font-family:var(--font-mono); font-size:0.68rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.4rem;">Kurs Beli (sell rate)</div>
            <div style="font-family:var(--font-display); font-size:1.3rem; font-weight:800; color:var(--accent);">
                Rp {{ number_format($rate->sell_rate, 0, ',', '.') }}
            </div>
            <div style="font-family:var(--font-mono); font-size:0.72rem; color:var(--muted); margin-top:0.2rem;">per 1 {{ $rate->currency }}</div>
        </div>
        <div class="card" style="flex:1; padding:1.25rem; text-align:center;">
            <div style="font-family:var(--font-mono); font-size:0.68rem; color:var(--muted); text-transform:uppercase; letter-spacing:0.1em; margin-bottom:0.4rem;">Kurs Jual (buy rate)</div>
            <div style="font-family:var(--font-display); font-size:1.3rem; font-weight:800; color:var(--accent2);">
                Rp {{ number_format($rate->buy_rate, 0, ',', '.') }}
            </div>
            <div style="font-family:var(--font-mono); font-size:0.72rem; color:var(--muted); margin-top:0.2rem;">per 1 {{ $rate->currency }}</div>
        </div>
    </div>

    {{-- FORM BELI --}}
    <div class="card animate delay-2">
        <div class="card-title">Detail Pembelian</div>

        <form action="{{ route('buy.store') }}" method="POST" id="buyForm">
            @csrf
            <input type="hidden" name="currency" value="{{ $rate->currency }}">

            <div class="form-group">
                <label for="amount_idr">Jumlah IDR yang Dibayar</label>
                <input
                    type="number"
                    name="amount_idr"
                    id="amount_idr"
                    min="10000"
                    step="1000"
                    placeholder="Minimal Rp 10.000"
                    required
                    oninput="calcResult()"
                >
                @error('amount_idr')
                    <div class="input-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- LIVE PREVIEW --}}
            <div id="previewBox" style="display:none; margin: 1rem 0;">
                <div class="result-box" style="margin:0;">
                    <div style="font-family:var(--font-mono); font-size:0.78rem; color:var(--muted); margin-bottom:0.4rem;">
                        Estimasi yang kamu dapat:
                    </div>
                    <div class="result-amount" id="previewAmount">0</div>
                    <div style="font-family:var(--font-mono); font-size:0.82rem; color:var(--muted); margin-top:0.3rem;">
                        {{ $rate->currency }}
                    </div>
                    <div class="result-rate" style="margin-top:1rem;">
                        <span class="dot-live"></span>
                        1 {{ $rate->currency }} = Rp {{ number_format($rate->sell_rate, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            {{-- RINGKASAN --}}
            <div id="summaryBox" style="display:none; background:var(--surface); border:1px solid var(--border); border-radius:8px; padding:1rem 1.25rem; margin:1rem 0;">
                <div class="summary-row">
                    <span class="summary-label">Mata Uang</span>
                    <span class="summary-value">{{ $rate->currency }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Jumlah IDR</span>
                    <span class="summary-value" id="summaryIdr">—</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Kurs Berlaku</span>
                    <span class="summary-value">Rp {{ number_format($rate->sell_rate, 0, ',', '.') }} / {{ $rate->currency }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Estimasi Diterima</span>
                    <span class="summary-value highlight" id="summaryForeign">—</span>
                </div>
            </div>

            <button type="submit" class="btn btn-success" id="submitBtn" disabled>
                🛒 Lanjutkan ke Pembayaran
            </button>
        </form>
    </div>

    <div style="margin-top:1rem; padding:0.9rem 1.2rem; background:rgba(64,192,240,0.06); border:1px solid rgba(64,192,240,0.2); border-radius:8px; font-family:var(--font-mono); font-size:0.75rem; color:var(--muted);">
        ℹ Ini adalah simulasi pembelian valuta asing. Kurs dapat berubah sewaktu-waktu. Tidak ada transfer fisik uang asing.
    </div>
</div>
@endsection

@push('scripts')
<script>
const sellRate = {{ $rate->sell_rate }};

function calcResult() {
    const idr = parseFloat(document.getElementById('amount_idr').value) || 0;
    const preview = document.getElementById('previewBox');
    const summary = document.getElementById('summaryBox');
    const btn = document.getElementById('submitBtn');

    if (idr >= 10000) {
        const foreign = idr / sellRate;
        document.getElementById('previewAmount').textContent = foreign.toFixed(4);
        document.getElementById('summaryIdr').textContent = 'Rp ' + idr.toLocaleString('id-ID');
        document.getElementById('summaryForeign').textContent = foreign.toFixed(4) + ' {{ $rate->currency }}';
        preview.style.display = 'block';
        summary.style.display = 'block';
        btn.disabled = false;
        btn.style.opacity = '1';
    } else {
        preview.style.display = 'none';
        summary.style.display = 'none';
        btn.disabled = true;
        btn.style.opacity = '0.5';
    }
}

document.getElementById('submitBtn').style.opacity = '0.5';
</script>
@endpush
