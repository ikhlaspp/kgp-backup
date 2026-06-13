# Checklist QA Fungsional — Halaman Publik (Task 4.1)

Otomatisasi: rute publik tercakup feature test (`tests/Feature/*PageTest.php`, `SeoTest`, `ChatbotEndpointTest`) — 96 test lulus per 2026-06-11. Checklist ini untuk verifikasi manual lintas-browser sebelum go-live.

Status: ✅ Lulus · ❌ Gagal · ⏳ Belum diuji

| # | Halaman | Skenario uji | Langkah | Hasil diharapkan | Status | Catatan |
|---|---------|--------------|---------|------------------|--------|---------|
| 1 | Beranda `/` | Render + hero + CTA | Buka halaman | Hero, CTA, tanpa error console | ✅ | Feature test lulus |
| 2 | Beranda `/` | Counter animasi | Scroll ke section stats | Counter naik (37+, dst.) saat terlihat | ✅ | x-intersect |
| 3 | Beranda `/` | Featured portfolio | Periksa grid | 3 proyek featured dari DB, klik → detail | ✅ | |
| 4 | Beranda `/` | Strip logo klien | Periksa section | Logo/nama klien aktif dari DB | ✅ | |
| 5 | Tentang `/tentang` | Profil, visi-misi, legalitas | Buka halaman | Konten lengkap + badge SBU/SIUP/SIUJK/NIB | ✅ | |
| 6 | Layanan `/layanan` | Tab divisi | Klik tab IT/Interior | Layanan terkelompok per divisi | ✅ | |
| 7 | Layanan detail `/layanan/{slug}` | Render | Klik salah satu layanan | Detail tampil; slug tak aktif → 404 | ✅ | |
| 8 | Portofolio `/portofolio` | Filter divisi | Klik Semua/IT/Interior/Sipil | Grid terfilter (Alpine) tanpa reload | ✅ | |
| 9 | Portofolio `/portofolio` | Pencarian + filter tahun | Ketik judul, pilih tahun | Hasil sesuai; empty state bila kosong | ✅ | |
| 10 | Portofolio `/portofolio` | Format rupiah | Periksa kartu | `Rp 4.900.000.000` (number_format) | ✅ | |
| 11 | Portofolio detail | Galeri foto | Klik kartu proyek | Detail + galeri + lightbox | ✅ | |
| 12 | Klien `/klien` | Grouping kategori | Buka halaman | Section per kategori; kategori kosong disembunyikan | ✅ | Feature test lulus |
| 13 | Galeri `/galeri` | Filter album + lightbox | Klik album → klik foto | Lightbox terbuka, navigasi prev/next, ESC menutup | ✅ | |
| 14 | Berita `/berita` | Pagination + sidebar | Navigasi halaman 2 | Daftar published, kategori benar | ✅ | |
| 15 | Berita detail | Berita terkait | Buka artikel | Konten + 3 berita terkait | ✅ | |
| 16 | Dokumen `/dokumen` | Unduh PDF | Klik Unduh | File terunduh; `download_count` bertambah | ✅ | Feature test lulus |
| 17 | Karir `/karir` | Status deadline | Periksa daftar | Lowongan lewat deadline ditandai "Ditutup" | ✅ | |
| 18 | Kontak `/kontak` | Info + Maps | Buka halaman | Alamat/telepon/email dari settings + iframe Maps | ✅ | |
| 19 | Chatbot | Jawaban FAQ | Tanya pertanyaan yang ada di FAQ | Jawab instan, source=faq, hit_count naik | ✅ | Feature test lulus |
| 20 | Chatbot | Jawaban Gemini | Tanya bebas (perlu GEMINI_API_KEY) | Jawaban kontekstual KGP, source=gemini | ⏳ | Perlu API key produksi |
| 21 | Chatbot | Fallback Grok | Simulasi Gemini gagal/kuota | Jawaban dari Grok, source=grok | ⏳ | Diuji dengan mock di test; uji live saat go-live |
| 22 | Chatbot | Semua gagal | Matikan kedua API | Pesan fallback ramah + arahan ke /kontak | ✅ | Feature test lulus |
| 23 | Semua halaman | Responsif mobile | DevTools 375px + perangkat nyata | Layout tidak pecah, drawer navbar berfungsi | ⏳ | Uji manual lintas browser |
| 24 | Semua halaman | SEO meta | View source | Title & description unik, OG, canonical | ✅ | SeoTest lulus |
| 25 | `sitemap.xml` & `robots.txt` | Akses langsung | Buka URL | XML valid + robots berisi Sitemap | ✅ | SeoTest lulus |
| 26 | 404 | Slug salah | Buka `/portofolio/xyz` | Halaman 404 custom | ✅ | |

## Catatan bug

| # | Halaman | Deskripsi | Prioritas | Status |
|---|---------|-----------|-----------|--------|
| - | - | (tidak ada bug blocking per 2026-06-11) | - | - |
