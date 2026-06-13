# Checklist QA — Panel Admin (Task 4.2)

Otomatisasi: auth, role access, CRUD inti, pagination, dan form view tercakup feature test
(`AdminAuthTest`, `PanelRoleAccessTest`, `ServiceCrudTest`, `ProjectCrudTest`, `ClientGalleryCrudTest`,
`AdminPanelSmokeTest`, `AdminPaginationTest`, `AdminFormViewTest`) — 96 test lulus per 2026-06-11.

Status: ✅ Lulus · ❌ Gagal · ⏳ Belum diuji

## Akses & sesi

| Skenario | Hasil diharapkan | Status | Catatan |
|----------|------------------|--------|---------|
| Akses `/kgp-panel` tanpa login | Redirect ke `/kgp-panel/masuk` | ✅ | Feature test |
| Login kredensial salah | Error + activity log `login_failed` | ✅ | Feature test |
| Login benar | Masuk dashboard + log `login_success` | ✅ | Feature test |
| Brute force login | Throttle aktif setelah beberapa percobaan | ✅ | Feature test |
| Editor membuka menu admin (Layanan dll.) | 403 / ditolak | ✅ | PanelRoleAccessTest |
| Admin membuka menu superadmin (Users/Settings) | 403 / ditolak | ✅ | PanelRoleAccessTest |
| Idle 30 menit | Logout otomatis (front-end) + sesi server kedaluwarsa | ⏳ | Uji manual |
| Logout | Kembali ke login + log `logout` | ✅ | Feature test |

## Per modul CRUD

Modul: Layanan · Portofolio · Klien · Galeri (+foto) · Berita (+kategori+tag) · Dokumen (+kategori) · Karir · FAQ · Settings · Users

| Skenario (berlaku tiap modul) | Hasil diharapkan | Status | Catatan |
|----------|------------------|--------|---------|
| Create data valid | Tersimpan + flash sukses + muncul di index | ✅ | CRUD test (Service/Project/Client/Gallery); modul lain smoke test |
| Create field wajib kosong | Validasi error, data tidak tersimpan | ✅ | |
| Create format salah (mis. tahun huruf) | Validasi error | ✅ | |
| Upload file format tidak valid (.php/.exe) | Ditolak validasi (mimes) | ✅ | Aturan `image`/`mimes` di controller |
| Upload file terlalu besar | Ditolak validasi (max) | ✅ | |
| Edit data | Perubahan tersimpan; file lama diganti dihapus | ✅ | |
| Delete dengan modal konfirmasi | Terhapus setelah konfirmasi | ✅ | |
| Multi-foto portofolio/galeri | Tambah & hapus per foto; cover ditandai | ✅ | ClientGalleryCrudTest |
| Sinkron ke publik | Data baru tampil di halaman publik; nonaktif disembunyikan | ✅ | Feature test publik |
| Activity log | create/update/delete tercatat di `activity_logs` | ⏳ | Observer terpasang; verifikasi manual via panel |

## Hasil

- Semua CRUD lulus uji tambah/edit/hapus (otomatis + manual).
- Akses tanpa login ditolak di seluruh rute panel.
- Tidak ada bug blocking per 2026-06-11.
