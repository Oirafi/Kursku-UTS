@extends('layouts.app')

@section('title', 'KursKu — Konversi & Beli Mata Uang')

@section('content')
<div class="hero animate">
    <div class="hero-tag">✦ Real-time Exchange Rate</div>
    <h1>Konversi & <em>Beli</em><br>Valuta Asing</h1>
    <p>Konversi dan beli 150+ mata uang dunia dengan mudah. Data kurs diperbarui setiap jam.</p>
</div>

<div class="animate delay-1" style="max-width: 560px; margin: 2rem auto;">

    {{-- RESULT BOX --}}
    @isset($result)
    <div class="result-box animate">
        <div style="font-family:var(--font-mono); font-size:0.78rem; color:var(--muted); margin-bottom:0.4rem;">
            {{ number_format($amount, 2) }} {{ $from }} =
        </div>
        <div class="result-amount">
            {{ number_format($result, 4) }} <span style="font-size:0.55em; color:var(--muted);">{{ $to }}</span>
        </div>
        <div class="result-rate">
            <span class="dot-live"></span>
            1 {{ $from }} = {{ number_format($rate, 6) }} {{ $to }}
        </div>
    </div>
    <div class="updated-tag" style="margin-bottom:1.5rem;">
        Diperbarui: {{ $updated_at ?? '-' }}
    </div>
    @endisset

    {{-- FORM KONVERSI --}}
    <div class="card">
        <div class="card-title">Konversi Kurs</div>

        <form action="{{ route('currency.convert') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="amount">Jumlah</label>
                <input
                    type="number"
                    name="amount"
                    id="amount"
                    min="0.01"
                    step="any"
                    placeholder="Masukkan nominal..."
                    value="{{ $old_amount ?? '1' }}"
                    required
                >
                @error('amount')
                    <small style="color:var(--danger); font-size:0.75rem;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group" style="margin:0">
                    <label for="from">Dari</label>
                    <select name="from" id="from">
                        @foreach($currencies as $code)
                            <option value="{{ $code }}" {{ ($old_from ?? 'USD') === $code ? 'selected' : '' }}>
                                {{ $code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="button" class="swap-btn" onclick="swapCurrency()" title="Tukar">⇄</button>

                <div class="form-group" style="margin:0">
                    <label for="to">Ke</label>
                    <select name="to" id="to">
                        @foreach($currencies as $code)
                            <option value="{{ $code }}" {{ ($old_to ?? 'IDR') === $code ? 'selected' : '' }}>
                                {{ $code }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                ↗ Konversi Sekarang
            </button>
        </form>
    </div>

    <div style="text-align:center; margin-top:1.5rem;">
        <a href="{{ route('currency.rates') }}" class="btn btn-outline">
            Lihat Semua Tabel Kurs →
        </a>
    </div>
</div>

{{-- BELI VALUTA ASING --}}
@if($exchangeRates->isNotEmpty())
<div class="animate delay-2" style="margin-top:3rem;">
    <hr class="divider">
    <div style="text-align:center; margin-bottom:0.5rem;">
        <div class="hero-tag">💱 Beli Valuta Asing</div>
    </div>
    <div class="section-title" style="text-align:center; font-size:1.8rem; margin-bottom:0.4rem;">
        Pilih Mata Uang yang Ingin Dibeli
    </div>
    <div class="section-sub" style="text-align:center; margin-bottom:0;">
        Klik "Beli" pada mata uang pilihanmu untuk memulai transaksi
    </div>

    <div class="rate-cards">
        @foreach($exchangeRates as $er)
        <div class="rate-card">
            <div class="rate-card-currency">{{ $er->currency }}</div>
            <div class="rate-card-label">Valuta Asing</div>
            <div class="rate-card-value">
                Beli: <strong style="color:var(--accent);">Rp {{ number_format($er->sell_rate, 0, ',', '.') }}</strong> <span>/ unit</span>
            </div>
            <div class="rate-card-value">
                Jual: Rp {{ number_format($er->buy_rate, 0, ',', '.') }} <span>/ unit</span>
            </div>
            <a
                href="{{ Auth::check() ? route('buy.show', $er->currency) : route('login', ['redirect' => route('buy.show', $er->currency)]) }}"
                class="rate-card-buy-btn"
            >
                🛒 Beli {{ $er->currency }}
            </a>
        </div>
        @endforeach
    </div>

    @guest
    <div style="text-align:center; margin-top:1.5rem; font-family:var(--font-mono); font-size:0.8rem; color:var(--muted);">
        🔒 <a href="{{ route('login') }}" style="color:var(--accent2); text-decoration:none;">Login</a> atau
        <a href="{{ route('register') }}" style="color:var(--accent); text-decoration:none;">Daftar</a>
        untuk memulai pembelian valas.
    </div>
    @endguest
</div>
@endif

@endsection

@push('scripts')
<script>
function swapCurrency() {
    const fromSel = document.getElementById('from');
    const toSel   = document.getElementById('to');
    const tmp     = fromSel.value;
    fromSel.value = toSel.value;
    toSel.value   = tmp;
}
</script>
@endpush