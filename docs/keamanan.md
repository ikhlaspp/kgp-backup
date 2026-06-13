# Keamanan / Hardening (Task 4.5)

## Yang sudah diterapkan di aplikasi

| Item | Implementasi |
| --- | --- |
| Paksa HTTPS | `AppServiceProvider::boot()` — `URL::forceScheme('https')` saat `APP_ENV=production`. Redirect HTTP→HTTPS dilakukan di Nginx (lihat bawah). |
| HSTS | Middleware `App\Http\Middleware\SecurityHeaders` mengirim `Strict-Transport-Security: max-age=31536000; includeSubDomains` pada koneksi HTTPS. |
| Session timeout 30 menit | `SESSION_LIFETIME=30` di `.env`. |
| Idle logout | Alpine di `admin/layouts/admin.blade.php` — submit form logout otomatis setelah 30 menit tanpa aktivitas. |
| Throttle login | `AuthController::attempt()` (Task 3.1) — rate limit percobaan login. |
| Activity log | Login/logout/login gagal di `AuthController`; create/update/delete konten via observer `App\Observers\LogsModelActivity` (Service, Project, Client, Gallery, Post, Document, Career, Faq, Setting, User). |
| Header keamanan | Middleware `SecurityHeaders`: `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`. |
| CSRF | Middleware bawaan Laravel aktif di group `web`; semua form memakai `@csrf`. |
| XSS | Output konten memakai `{{ }}` (auto-escape). Penggunaan `{!! !!}` terbatas pada: ikon SVG statis dari kode (bukan input user) dan `nl2br(e(...))` yang sudah di-escape lebih dulu. |
| Rate limit chatbot | `POST /api/chat` dibatasi per `session_id` (`CHATBOT_RATE_LIMIT`, Task 3.5). |
| API key | `GEMINI_API_KEY` / `GROK_API_KEY` hanya di `.env`, dibaca via `config/services.php`. |

## Header keamanan di Nginx (produksi)

Tambahkan di blok `server` HTTPS (lihat juga `docs/deploy-runbook.md`):

```nginx
add_header X-Frame-Options "SAMEORIGIN" always;
add_header X-Content-Type-Options "nosniff" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
add_header Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: blob:; frame-src https://www.google.com; connect-src 'self'" always;
```

Catatan CSP:
- `unsafe-inline`/`unsafe-eval` pada `script-src` dibutuhkan Alpine.js (inline `x-data`).
- `frame-src https://www.google.com` untuk Google Maps Embed di /kontak.
- Jika nanti memakai CDN lain, tambahkan domainnya secara eksplisit.

## Checklist audit berkala

- [ ] `composer audit` / `npm audit` tiap rilis.
- [ ] Pastikan `APP_DEBUG=false` di produksi.
- [ ] Review tabel `activity_logs` untuk aktivitas mencurigakan (login_failed beruntun).
- [ ] Uji upload file: hanya tipe yang divalidasi controller yang diterima; file di-serve dari `storage` (bukan dieksekusi).
- [ ] Backup DB terjadwal berjalan (lihat Task 4.6).
