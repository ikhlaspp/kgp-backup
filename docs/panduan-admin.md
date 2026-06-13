# Panduan Admin — KGP Panel (Task 4.6)

Panduan singkat untuk admin PT. Kreasindo Graha Persada mengelola konten website.

## 1. Masuk ke panel

1. Buka `https://kgp.co.id/kgp-panel/masuk`.
2. Masukkan email dan password yang diberikan saat serah terima.
3. Setelah login pertama: segera ganti password Anda (menu **Admin & Users**, khusus superadmin).
4. Sesi berakhir otomatis setelah **30 menit tidak aktif** — Anda akan diminta login ulang.

### Peran pengguna

| Peran | Hak akses |
| --- | --- |
| Superadmin | Semua menu, termasuk Pengaturan dan Admin & Users |
| Admin | Semua konten (Layanan, Portofolio, Klien, Galeri, Berita, Dokumen, Karir, FAQ, Log Chatbot) |
| Editor | Hanya Berita (artikel, kategori, tag) |

## 2. Mengelola konten (pola umum CRUD)

Semua modul memakai pola yang sama:

1. Pilih modul di sidebar (mis. **Portofolio**).
2. **Tambah**: klik tombol "Tambah", isi formulir, klik Simpan. Kolom bertanda wajib harus diisi.
3. **Ubah**: klik ikon pensil pada baris data.
4. **Hapus**: klik ikon hapus → konfirmasi pada dialog. Data yang dihapus hilang dari website publik.
5. Toggle **Aktif** menentukan apakah data tampil di website tanpa harus menghapus.

Tips upload gambar:
- Gunakan format WebP/JPG, lebar maks 1920px, ukuran < 250 KB (lihat `docs/optimasi-performa.md`).
- Portofolio bisa memiliki banyak foto; tandai satu sebagai **cover**.

## 3. Modul khusus

- **Portofolio**: isi judul, klien, divisi (IT/Interior/Sipil), tahun, nilai kontrak (angka, tanpa titik), deskripsi, dan foto. Centang **Featured** agar tampil di Beranda (maks. 3 terbaru tampil).
- **Berita**: status `draft` tidak tampil di publik; `published` + tanggal publikasi lampau akan tayang. Tanggal masa depan = terjadwal.
- **Dokumen**: unggah PDF legalitas; jumlah unduhan tercatat otomatis.
- **Karir**: lowongan lewat deadline otomatis ditandai "Ditutup" di website.
- **Pengaturan** (superadmin): nama situs, kontak, alamat, sosmed — dipakai footer, halaman Kontak, dan SEO.

## 4. Chatbot

- **FAQ Chatbot**: tambah pasangan pertanyaan-jawaban + kata kunci. Pertanyaan pengunjung yang cocok dijawab instan dari FAQ (tanpa kuota API).
- **Log Chatbot**: tinjau percakapan pengunjung. Kolom *source* menunjukkan asal jawaban (faq/gemini/grok). Pertanyaan yang sering muncul sebaiknya dijadikan FAQ baru agar hemat kuota.
- Kuota API (Gemini/Grok) diatur lewat key di server — hubungi pengembang bila jawaban AI berhenti berfungsi.

## 5. Keamanan akun

- Jangan bagikan akun; buat user baru per orang (superadmin → Admin & Users).
- Gunakan password ≥ 12 karakter.
- Aktivitas penting (login, ubah/hapus konten) tercatat otomatis di log audit.

## 6. Bantuan

Kendala teknis (error, lupa password superadmin, server down): hubungi tim pengembang
(Ikhlas — ikhlasputra940@gmail.com).
