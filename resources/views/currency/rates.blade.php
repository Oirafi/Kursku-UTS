@extends('layouts.app')

@section('title', 'KursKu — Tabel Kurs')

@section('content')
<div class="hero animate" style="padding-bottom:1.5rem;">
    <div class="hero-tag">✦ Tabel Kurs</div>
    <h1>Kurs <em>{{ $base }}</em> Terhadap<br>Mata Uang Lain</h1>
</div>

{{-- FILTER BASE CURRENCY --}}
<div class="card animate delay-1" style="margin-bottom:1.5rem;">
    <div class="card-title">Pilih Mata Uang Dasar</div>
    <form action="{{ route('currency.rates') }}" method="GET" style="display:flex; gap:1rem; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:160px;">
            <label for="base">Base Currency</label>
            <select name="base" id="base" style="width:100%">
                @foreach($currencies as $code)
                    <option value="{{ $code }}" {{ $base === $code ? 'selected' : '' }}>{{ $code }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width:auto; margin:0; padding:0.75rem 1.5rem;">
            Tampilkan
        </button>
    </form>
</div>

{{-- INFO STRIP --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; flex-wrap:wrap; gap:0.75rem;" class="animate delay-2">
    <div>
        <span class="badge badge-blue">{{ count($rates) }} mata uang</span>
    </div>
    <div class="updated-tag" style="margin:0;">
        <span class="dot-live"></span> {{ $updated_at }}
    </div>
</div>

{{-- SEARCH & TABLE --}}
<div class="card animate delay-3" style="padding:0;">
    <div style="padding:1.5rem 1.5rem 1rem;">
        <div class="filter-bar" style="margin:0;">
            <input type="text" id="searchInput" placeholder="Cari kode mata uang..." oninput="filterTable()">
        </div>
    </div>

    <div class="table-wrap" style="border:none; border-radius:0; border-top:1px solid var(--border);">
        <table id="rateTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Kurs (1 {{ $base }} = ?)</th>
                    <th>Konversi</th>
                    <th>Beli</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rates as $code => $rate)
                @if($code !== $base)
                <tr class="rate-row">
                    <td style="color:var(--muted); font-size:0.75rem;">{{ $loop->index }}</td>
                    <td><span class="currency-code">{{ $code }}</span></td>
                    <td class="rate-value">{{ number_format($rate, 6) }}</td>
                    <td>
                        <a
                            href="{{ route('currency.index') }}?from={{ $base }}&to={{ $code }}"
                            style="font-family:var(--font-mono); font-size:0.72rem; color:var(--accent2); text-decoration:none; border:1px solid rgba(64,192,240,0.25); padding:0.2rem 0.6rem; border-radius:5px; display:inline-block; transition:all 0.15s;"
                            onmouseover="this.style.background='rgba(64,192,240,0.1)'"
                            onmouseout="this.style.background='transparent'"
                        >Konversi →</a>
                    </td>
                    <td>
                        <a
                            href="{{ Auth::check() ? route('buy.show', $code) : route('login', ['redirect' => route('buy.show', $code)]) }}"
                            style="font-family:var(--font-mono); font-size:0.72rem; color:var(--accent); text-decoration:none; border:1px solid rgba(240,192,64,0.3); padding:0.2rem 0.6rem; border-radius:5px; display:inline-block; transition:all 0.15s;"
                            onmouseover="this.style.background='rgba(240,192,64,0.1)'"
                            onmouseout="this.style.background='transparent'"
                        >🛒 Beli</a>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div style="text-align:center; margin-top:2rem;">
    <a href="{{ route('currency.index') }}" class="btn btn-outline">← Kembali ke Konversi</a>
</div>

@endsection

@push('scripts')
<script>
function filterTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.rate-row').forEach(row => {
        const code = row.querySelector('.currency-code').textContent.toLowerCase();
        row.style.display = code.includes(q) ? '' : 'none';
    });
}
</script>
@endpush