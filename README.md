# KursKu — Currency Exchange Rate App
### Tugas 1: Implementasi API pada Aplikasi Monolith Laravel Raffi Faza Fadhlan P
## Struktur File

```
kursku/
├── routes/
│   └── web.php                          ← Routing aplikasi
├── app/Http/Controllers/
│   └── CurrencyController.php           ← Controller utama
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php               ← Layout master (navbar, css)
│   └── currency/
│       ├── index.blade.php             ← Halaman konversi
│       └── rates.blade.php             ← Halaman tabel kurs
└── README.md
```

---

## Alur Kerja Aplikasi

```
User → Browser
         ↓
    Laravel Router (web.php)
         ↓
    CurrencyController
         ↓
    HTTP::get() → ExchangeRate-API (Public API)
         ↓
    Cache (1 jam)
         ↓
    Blade View → Response ke User
```

---

## Endpoint yang Digunakan

| Method | Route | Controller@Method | Keterangan |
|---|---|---|---|
| GET | `/` | `CurrencyController@index` | Form konversi |
| GET | `/rates?base=USD` | `CurrencyController@rates` | Tabel semua kurs |
| POST | `/convert` | `CurrencyController@convert` | Proses konversi |

---

## Catatan

- Laravel `Http::get()` (dari `Illuminate\Support\Facades\Http`) digunakan untuk memanggil API eksternal
- `Cache::remember()` menyimpan response API selama 3600 detik (1 jam) untuk menghindari request berlebihan
- Tidak memerlukan `.env` khusus karena API gratis tanpa key

---

*Dibuat untuk memenuhi Tugas 1 Mata Kuliah — Implementasi API pada Aplikasi Monolith*