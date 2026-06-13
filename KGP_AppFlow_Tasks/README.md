# KGP — Website Company Profile

Website company profile **PT. Kreasindo Graha Persada** (Divisi IT & Interior): 12+ halaman publik,
panel admin CMS (`/kgp-panel`), dan chatbot hybrid 3-lapis (FAQ DB → Gemini → Grok).

Stack: Laravel (PHP 8.3) · Blade · Tailwind CSS v4 · Alpine.js · MySQL/SQLite · Vite.

## Setup lokal (5 langkah)

```bash
# 1. Dependensi
composer install && npm install

# 2. Environment (default: SQLite; MySQL lihat blok komentar di .env)
cp .env.example .env && php artisan key:generate

# 3. Database + data awal (39 proyek, klien, layanan, dokumen, FAQ, admin default)
php artisan migrate:fresh --seed

# 4. Storage link untuk file upload
php artisan storage:link

# 5. Jalankan
composer dev          # serve + queue + logs + vite sekaligus
# atau: php artisan serve  &  npm run dev
```

Login panel: `/kgp-panel/masuk` — kredensial default ada di `database/seeders/UserSeeder.php`
(ganti di produksi!). Chatbot AI butuh `GEMINI_API_KEY` / `GROK_API_KEY` di `.env`
(tanpa key, lapis FAQ tetap berfungsi).

## Perintah penting

| Perintah | Fungsi |
| --- | --- |
| `php artisan test` | Jalankan 96 feature/unit test |
| `vendor/bin/pint` | Format kode (preset Laravel) |
| `npm run build` | Build produksi Vite |

## Dokumentasi

| Dokumen | Isi |
| --- | --- |
| `docs/fase1/` | Kickoff, SRS ringkas, sitemap/IA, ERD (DBML), design system, approval mockup |
| `docs/qa-publik-checklist.md` · `docs/qa-admin-checklist.md` | Checklist QA (Task 4.1/4.2) |
| `docs/optimasi-performa.md` | Optimasi PageSpeed ≥ 80 (Task 4.3) |
| `docs/keamanan.md` | Hardening & header keamanan (Task 4.5) |
| `docs/deploy-runbook.md` | Deploy VPS + SSL + backup (Task 4.6) |
| `docs/panduan-admin.md` | Panduan admin untuk klien |
| `deploy/` | Nginx vhost + skrip backup DB |
| `KGP_AppFlow_Tasks/` | Brief per task (Fase 1–4) |

## Git workflow

Branch: `main` (produksi) · `dev` (integrasi) · `feature/*` (per task).
PR memakai template `.github/pull_request_template.md`; wajib lulus Pint + test + build.
