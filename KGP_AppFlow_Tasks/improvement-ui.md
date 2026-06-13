# Improvement UI — KGP Admin Panel

> Dokumen eksekusi perbaikan UI/UX untuk panel admin (`/kgp-panel`).
> Disusun dari audit desain aktual + referензi UI/UX Pro Max. Setiap item berisi:
> **Masalah → File terdampak → Perubahan konkret → Estimasi → Acceptance**.
>
> Stack: Laravel 11 · Blade · Tailwind CSS v4 (`@theme` di `resources/css/app.css`) · Alpine.js
> Catatan build: setelah mengubah `app.css`, jalankan `npm run build` (atau `npm run dev`).

---

## ✅ Status eksekusi (2026-06-06)

| Item | Status |
|------|--------|
| 0.1 Kontras `slate-400`→`slate-500` (34 file area terang; sidebar navy dikecualikan) | ✅ Selesai |
| 0.2 `aria-current` nav + `prefers-reduced-motion` | ✅ Selesai |
| 1.1 Hapus tren palsu stat card (+ caption opsional) | ✅ Selesai |
| 1.2 Angka tabular (`.tabular`) di KPI & donut | ✅ Selesai |
| 1.3 Glyph `↳`/`✕` → ikon SVG (`x`, `corner-down-right`) | ✅ Selesai |
| 2.1 Donut dashboard 3 sumber (faq/gemini/grok) | ✅ Selesai |
| 2.2 Command palette ⌘K difungsikan + sadar-role | ✅ Selesai |
| 2.3 Bell notifikasi palsu | ✅ Dihapus |
| 2.4 Link mati "Lihat semua" | ✅ → `posts.index` |
| 3.1 Signature editorial (eyebrow brass di header index) | ✅ Selesai |
| 5.1 Format angka locale ID (`hit_count`, `download_count`) | ✅ Selesai |
| 5.2 `<title>` halaman dinamis (dashboard + 9 index + log + settings) | ✅ Selesai |
| 5.3 Empty-state konsisten | ⏭️ Dilewati (low-value, risiko churn; inline state sudah memadai) |
| 4.1 Dark mode via token semantik | ⏳ Ditunda (butuh refactor token semantik menyeluruh — pekerjaan terpisah) |

Verifikasi: `php artisan test` → **91/91 hijau** · `npm run build` sukses · `.tabular` & `prefers-reduced-motion` ter-compile · Pint bersih.

**Catatan Tier 4 (dark mode):** tidak bisa dilakukan dengan sekadar override variabel `.dark`, karena token palet (`navy-900`, `card`, `slate-*`) dipakai untuk peran ganda (teks **dan** latar) — mis. `navy-900` adalah teks heading **sekaligus** latar sidebar. Membaliknya akan merusak salah satu. Perlu lapisan **token semantik** (`bg/surface/text/muted/border`) lalu migrasi komponen shell ke token itu. Direkomendasikan sebagai task tersendiri dengan pengujian kontras terpisah.

---

## 0. Konteks & temuan utama

Verdict audit: panel ini **tidak generik** — palet **navy + brass + paper hangat** dan heading **serif Fraunces** memberi karakter editorial/heritage (bukan template SaaS slate-biru). Namun ada beberapa titik yang masih "default", plus **satu isu aksesibilitas nyata**.

Prinsip yang **dipertahankan** (jangan diubah):
- Palet: navy `#0E1B33`→`#2B4E85`, brass `#9C7A22`→`#F6ECCF`, paper `#FAF8F2`/`#F2EFE6`, card putih.
- Heading: `font-display` = Fraunces; body: `font-sans` = Archivo.
- Indikator aktif sidebar (rel brass kiri + ikon brass-300).
- Struktur sidebar 260px + topbar sticky + grid kartu (konvensi yang benar untuk usability).

---

## Ringkasan prioritas

| # | Item | Tier | Dampak | Effort |
|---|------|------|--------|--------|
| 0.1 | Kontras teks `slate-400` (gagal WCAG AA) | A11y/Wajib | Tinggi | S |
| 0.2 | `aria-current` nav + `prefers-reduced-motion` | A11y/Wajib | Sedang | S |
| 1.1 | Hapus tren palsu di stat card | De-generik | Tinggi | S |
| 1.2 | Angka tabular (anti-jitter) | De-generik | Sedang | S |
| 1.3 | Ganti glyph `↳`/`✕` → ikon SVG | Polish | Rendah | S |
| 2.1 | Donut dashboard 3 sumber (faq/gemini/grok) | Fungsional | Sedang | M |
| 2.2 | Command palette ⌘K difungsikan | Fungsional | Sedang | M |
| 2.3 | Bell notifikasi: fungsikan / hapus | Fungsional | Rendah | S |
| 2.4 | Link mati "Lihat semua" di dashboard | Fungsional | Rendah | S |
| 3.1 | Signature editorial (eyebrow brass + nomor) | Distinctiveness | Sedang | M |
| 4.1 | Dark mode via token semantik | Distinctiveness | Tinggi | L |
| 5.1 | Format angka locale ID | Polish | Rendah | S |
| 5.2 | `<title>` halaman dinamis | Polish | Rendah | S |
| 5.3 | Empty state konsisten antar index | Polish | Rendah | M |

Effort: S = <30 mnt, M = 30–90 mnt, L = >90 mnt.

---

## TIER 0 — Aksesibilitas & kebenaran (kerjakan pertama)

### 0.1 — Perbaiki kontras teks `slate-400`

**Masalah.** Token `--color-slate-400: #8A94A3` di atas putih hanya **±2.8:1** — gagal WCAG AA (min 4.5:1 untuk teks normal, 3:1 untuk teks besar/ikon). Dipakai luas untuk **teks fungsional kecil**: label uppercase stat card, caption, breadcrumb, meta tabel, hint. Tersebar di ~23 file view.

**File terdampak (teks, bukan ikon):**
- `resources/views/components/admin/stat-card.blade.php` (label, caption)
- `resources/views/components/admin/page-header.blade.php` (breadcrumb)
- `resources/views/components/admin/pagination.blade.php` (ellipsis — opsional)
- `resources/views/components/admin/form/*.blade.php` (hint via `text-slate-400`)
- `resources/views/admin/dashboard.blade.php`, `admin/chat-logs/*`, dan index lain.

**Perubahan — pilih satu strategi:**

**Strategi A (disarankan, presisi):** migrasi **pemakaian teks** dari `text-slate-400` → `text-slate-500` (`#5A6678` ≈ 5.8:1, lulus). Pertahankan `slate-400` hanya untuk **ikon dekoratif** atau garis.
```
# audit dulu (PowerShell/Grep), lalu ganti per-file pada elemen teks:
text-slate-400  →  text-slate-500   (HANYA pada <p>, <span> teks, <label>, breadcrumb, caption, hint)
```
Jangan ganti membabi buta pada `<svg>`/ikon agar tidak mengubah nuansa visual ikon.

**Strategi B (cepat, global):** naikkan token agar lulus AA tanpa menyentuh markup:
```css
/* resources/css/app.css */
--color-slate-400: #6B7686;  /* dari #8A94A3 → ±4.6:1 di atas putih */
```
Trade-off: seluruh skala abu sedikit lebih gelap. Jika ingin tetap ada abu sangat terang, tambah token baru `--color-muted: #8A94A3` khusus elemen non-esensial.

**Estimasi:** S (Strategi B) / M (Strategi A).
**Acceptance:**
- [ ] Semua teks kecil (≤14px) di atas `card`/`paper` ≥ 4.5:1 (cek dengan DevTools / WebAIM).
- [ ] Tidak ada regresi pada ikon (ikon ≥18px tetap ≥3:1).

---

### 0.2 — `aria-current` pada nav aktif + dukungan reduced-motion

**Masalah.** (a) Item sidebar aktif hanya ditandai visual (warna + rel brass), belum ada `aria-current="page"` untuk screen reader. (b) Tidak ada penanganan `prefers-reduced-motion` — transisi tetap jalan untuk pengguna yang meminta minim animasi.

**File:**
- `resources/views/components/admin/sidebar-item.blade.php`
- `resources/css/app.css`

**Perubahan:**
```blade
{{-- sidebar-item.blade.php : tambahkan atribut aria pada <a> --}}
<a href="{{ $href }}" @if($active) aria-current="page" @endif
   @class([...])>
```
```css
/* app.css — hormati preferensi reduced motion */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
    scroll-behavior: auto !important;
  }
}
```

**Estimasi:** S.
**Acceptance:**
- [ ] Screen reader mengumumkan menu aktif sebagai "current page".
- [ ] Dengan "Reduce motion" aktif (OS), transisi panel/hover praktis nonaktif.

---

## TIER 1 — Hilangkan kesan generik (quick wins)

### 1.1 — Hapus tren palsu di stat card

**Masalah.** `DashboardController@index` mengirim `'trend' => 0` untuk **semua** kartu, dan `stat-card` default menampilkan caption *"vs. 30 hari lalu"*. Pill tren +0% + caption menyiratkan perbandingan data yang **tidak ada** → terkesan template/placeholder.

**File:**
- `resources/views/components/admin/stat-card.blade.php`
- `app/Http/Controllers/Admin/DashboardController.php`

**Perubahan (opsi cepat — buang yang palsu):**
1. Di `DashboardController`, hapus key `'trend'` dari array `$stats` (atau set `null`).
2. Di `stat-card.blade.php`, jadikan caption opsional & jangan tampilkan default palsu:
```blade
@props(['label', 'value', 'icon' => 'spark', 'trend' => null, 'caption' => null])
...
{{-- pill tren hanya jika $trendVal !== null (sudah benar) --}}
@if ($caption)
    <p class="mt-1.5 text-xs text-slate-500">{{ $caption }}</p>
@endif
```
   → Tanpa caption default, kartu tampil bersih: label + angka + ikon.

**Perubahan (opsi lebih baik — tren nyata):** hitung delta 30 hari di controller, mis. proyek baru bulan ini vs bulan lalu, dan kirim `trend` nyata + `caption => 'vs. 30 hari lalu'`. (Butuh query tambahan; jadikan follow-up.)

**Estimasi:** S (buang) / M (hitung nyata).
**Acceptance:**
- [ ] Tidak ada pill "+0%" atau caption "vs 30 hari lalu" tanpa data pendukung.

---

### 1.2 — Angka tabular (tabular-nums)

**Masalah.** Angka besar Fraunces pada stat card & kolom numerik tabel memakai figur proporsional → lebar berubah-ubah (jitter) saat nilai berganti, dan kurang rapi untuk data.

**File:** `resources/css/app.css` (utility) + pemakaian di `stat-card`, kolom angka tabel, `pagination` (sudah pakai format ID).

**Perubahan:**
```css
/* app.css */
.tabular { font-variant-numeric: tabular-nums; font-feature-settings: "tnum"; }
```
Lalu tambahkan class `tabular` pada angka stat & sel angka:
```blade
{{-- stat-card.blade.php --}}
<span class="tabular font-display text-3xl font-semibold ... text-navy-900">{{ $value }}</span>
```

**Estimasi:** S.
**Acceptance:**
- [ ] Angka pada kartu/tabel rata lebar; tidak bergeser saat berganti nilai.

---

### 1.3 — Ganti glyph teks → ikon SVG

**Masalah.** Beberapa elemen memakai karakter teks sebagai "ikon" (melanggar aturan no-emoji/no-glyph-as-icon):
- `admin.blade.php` command palette: `↳` sebagai ikon item.
- `flash.blade.php`: tombol tutup `✕`.

**File:** `resources/views/admin/layouts/admin.blade.php`, `resources/views/admin/partials/flash.blade.php`.

**Perubahan:** ganti dengan `<x-admin.icon name="..." />` yang sudah ada (mis. `chevron` / tambah ikon `x`/`corner-down-right` ke komponen `icon`).

**Estimasi:** S.
**Acceptance:**
- [ ] Tidak ada glyph teks sebagai ikon; semua ikon dari set `x-admin.icon`.

---

## TIER 2 — Kelengkapan fungsional (menghilangkan kesan "setengah jadi")

### 2.1 — Donut dashboard: tampilkan 3 sumber

**Masalah.** Panel "Sumber Jawaban Chatbot" hanya menggambar **1 arc (FAQ)**; padahal `$chatbotSourceBreakdown` kini punya `faq/gemini/grok`. Terlihat belum selesai.

**File:** `resources/views/admin/dashboard.blade.php` (blok donut SVG, ~baris 47–58).

**Perubahan:** render 3 arc berlapis dengan `stroke-dasharray` + offset, warna: faq=`#2F8F63` (success), gemini=`#2563C9` (info), grok=`#A855F7` (ungu). Pseudocode offset:
```
offset_faq    = 0
offset_gemini = faq%
offset_grok   = faq% + gemini%
stroke-dasharray="{seg}% 100"  stroke-dashoffset="-{offset}"  pathLength tetap 100
```
Tambahkan baris legenda "AI Grok" (sudah ada di langkah sebelumnya) agar sinkron.

**Estimasi:** M.
**Acceptance:**
- [ ] Donut menampilkan proporsi faq+gemini+grok; total ≤100%; legenda 3 baris sinkron.

---

### 2.2 — Command palette ⌘K difungsikan

**Masalah.** Palette ⌘K hanya UI; input tanpa logika filter. Flourish khas template.

**File:** `resources/views/admin/layouts/admin.blade.php`.

**Perubahan:** ubah `x-data` menjadi menyimpan daftar item navigasi + query, filter client-side:
```blade
x-data="{
  palette:false, q:'',
  items:[
    {label:'Dashboard', url:'{{ route('panel.dashboard') }}'},
    {label:'Portofolio', url:'{{ route('panel.projects.index') }}'},
    /* ...generate dari menu yang boleh diakses role... */
  ],
  get results(){ return this.items.filter(i => i.label.toLowerCase().includes(this.q.toLowerCase())) }
}"
```
- Bind `x-model="q"` pada input, `x-for="i in results"` pada daftar, Enter → `window.location = results[0].url`.
- Hormati role: hanya tampilkan item yang user boleh akses (cek `auth()->user()->hasRole(...)` saat generate array).

**Estimasi:** M.
**Acceptance:**
- [ ] Mengetik memfilter daftar; Enter membuka hasil teratas; Esc menutup; item sesuai role.

---

### 2.3 — Bell notifikasi: fungsikan atau hapus

**Masalah.** `topbar.blade.php` punya tombol bell dengan **titik merah selalu menyala** tanpa logika → indikator palsu.

**File:** `resources/views/admin/partials/topbar.blade.php`.

**Perubahan (pilih):**
- **Hapus** bila belum ada sumber notifikasi (paling jujur), atau
- **Fungsikan** ringan: tampilkan dot hanya bila ada item (mis. percakapan chatbot baru / dokumen menunggu), dropdown daftar singkat.

**Estimasi:** S (hapus) / M (fungsikan).
**Acceptance:**
- [ ] Tidak ada indikator notifikasi yang menyala tanpa makna.

---

### 2.4 — Link mati "Lihat semua"

**Masalah.** Di dashboard "Aktivitas Terbaru" ada `<a href="#">Lihat semua</a>` (tidak ke mana-mana).

**File:** `resources/views/admin/dashboard.blade.php` (~baris 22).

**Perubahan:** arahkan ke `route('panel.posts.index')` (aktivitas saat ini bersumber dari Post), atau hapus link bila belum relevan.

**Estimasi:** S.
**Acceptance:**
- [ ] Tidak ada `href="#"` di panel; semua tautan menuju rute valid.

---

## TIER 3 — Signature / memperkuat distinctiveness

### 3.1 — Aksen editorial konsisten (brass eyebrow + nomor)

**Masalah.** Brass kurang dimanfaatkan di area konten; kartu seragam tanpa "momen signature". Situs publik memakai eyebrow + nomor section (`num="01"`) — bawa bahasa visual itu ke admin agar makin jauh dari template.

**Ide perubahan (opsional, low-risk):**
- Tambah **eyebrow brass** kecil di `page-header` (mis. kategori modul: "KONTEN", "SISTEM", "PUBLIKASI") di atas judul — uppercase, `text-[11px] tracking-[0.2em] text-brass-700`.
- Beri **garis aksen brass tipis** (1–2px) di sisi kiri heading section kartu (`Informasi Layanan`, dll.) untuk ritme editorial.
- Pertahankan Fraunces untuk angka KPI (sudah).

**File:** `components/admin/page-header.blade.php` (slot eyebrow opsional), heading `<h2>` di form/section.

**Estimasi:** M.
**Acceptance:**
- [ ] Ada aksen brass yang disengaja & konsisten; tidak sekadar dekorasi acak (tetap 1 bahasa visual).

---

## TIER 4 — Dark mode (dampak besar, refactor menengah)

### 4.1 — Dark mode via token semantik

**Masalah.** Token saat ini light-only dan dipakai langsung di komponen (`bg-card`, `bg-paper2`, `text-navy-900`, `text-slate-400`). Untuk dashboard, dark mode hampir jadi ekspektasi.

**Pendekatan disarankan (token semantik + override `.dark`):**
1. Tambah **lapisan token semantik** di `app.css`:
   ```css
   @theme {
     --color-bg: var(--color-paper2);
     --color-surface: #FFFFFF;        /* = card */
     --color-text: var(--color-navy-900);
     --color-text-muted: var(--color-slate-500);
     --color-border-soft: var(--color-line);
   }
   .dark {
     --color-bg: #0B1424;
     --color-surface: #111E36;
     --color-text: #E7ECF5;
     --color-text-muted: #9AA6B8;
     --color-border-soft: #1E2C46;
     /* sesuaikan brass agar tetap kontras di gelap */
   }
   ```
2. **Migrasi bertahap** komponen shell dulu: `admin.blade.php` (body), `sidebar`, `topbar`, `data-table`, `stat-card`, `btn`, `badge`, `form/*`, `modal`, `pagination` → pakai `bg-surface`/`text-text`/`border-border-soft` (bukan hex/`bg-card` langsung).
3. **Toggle**: simpan preferensi di `localStorage`, set class `dark` pada `<html>` lewat Alpine; default ikut `prefers-color-scheme`.
4. Uji kontras **terpisah** untuk light & dark (jangan asumsi nilai light berlaku di dark).

**Estimasi:** L (lakukan setelah Tier 0–2 stabil).
**Acceptance:**
- [ ] Toggle light/dark berfungsi & tersimpan; default mengikuti OS.
- [ ] Kontras AA terpenuhi di kedua mode; border/divider terlihat di dark.
- [ ] Tidak ada warna hardcoded per-screen yang bocor (semua via token).

---

## TIER 5 — Polish

### 5.1 — Format angka locale Indonesia
**Masalah.** `number_format($x)` (default Inggris: `1,234`) dipakai di beberapa tempat (mis. `hit_count`, `download_count`).
**File:** `chat-logs/show`, `faqs/form`, `documents/form`, dll.
**Perubahan:** gunakan `number_format($x, 0, ',', '.')` → `1.234`. (Pagination sudah memakai format ini.)
**Acceptance:** [ ] Semua angka ribuan memakai pemisah `.` (ID).

### 5.2 — `<title>` halaman dinamis
**Masalah.** `admin.blade.php` memakai `$title ?? 'Console'`, tapi view memakai `@extends`/`@section` tanpa mengirim `$title` → judul tab selalu "Console · KGP Panel".
**Perubahan:** definisikan `@section('title','...')` per halaman (atau set var dari `page-header`), render `@yield('title','Console')` di `<title>`.
**Acceptance:** [ ] Judul tab mengikuti halaman (mis. "Portofolio · KGP Panel").

### 5.3 — Empty state konsisten
**Masalah.** Sebagian index memakai baris kosong inline (`<td colspan=...>Belum ada ...`) alih-alih komponen `x-admin.empty-state`.
**Perubahan:** seragamkan memakai `x-admin.empty-state` (ikon + judul + CTA "Tambah").
**Acceptance:** [ ] Semua daftar kosong memakai pola empty-state yang sama.

---

## Urutan eksekusi yang disarankan

1. **Tier 0** (0.1 kontras, 0.2 a11y) — wajib, cepat, dampak besar.
2. **Tier 1** (1.1 tren palsu, 1.2 tabular, 1.3 glyph) — hilangkan kesan template.
3. **Tier 2** (2.1 donut, 2.4 link mati, 2.3 bell, 2.2 ⌘K) — kelengkapan.
4. **Tier 5** (polish) — sambil lewat.
5. **Tier 3** (signature) — saat ingin menaikkan karakter.
6. **Tier 4** (dark mode) — terakhir, butuh waktu & pengujian terpisah.

## Verifikasi akhir (sebelum dianggap selesai)
- [ ] `npm run build` sukses; aset ter-update.
- [ ] `php artisan test` hijau (tidak ada view yang rusak).
- [ ] Cek di lebar 375 / 768 / 1024 / 1440 px; tanpa scroll horizontal.
- [ ] Kontras AA light (dan dark bila Tier 4 dikerjakan).
- [ ] Reduced-motion dihormati; fokus keyboard terlihat di semua kontrol.
- [ ] Tidak ada `href="#"`, tren palsu, indikator palsu, atau glyph-as-icon tersisa.
