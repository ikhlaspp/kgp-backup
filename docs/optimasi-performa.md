# Optimasi Performa (Task 4.3) — Target PageSpeed ≥ 80

## Yang sudah diterapkan di aplikasi

| Item | Implementasi |
| --- | --- |
| Lazy-load gambar | `loading="lazy"` pada kartu proyek/berita, logo klien, grid galeri, foto direksi, dan thumbnail admin. Gambar hero/cover (kandidat LCP) sengaja eager agar LCP cepat. |
| Animasi efisien | Counter beranda memakai `x-intersect` (IntersectionObserver) — animasi hanya berjalan saat terlihat. |
| Vite production build | `npm run build` — minify + hashing + code-split otomatis (Vite 8). CSS Tailwind v4 di-purge otomatis. |
| Font | `preconnect` ke fonts.googleapis.com / fonts.gstatic.com + `display=swap`. |
| Query | Halaman publik memakai eager loading (`with()`) untuk relasi client/images — tidak ada N+1. |

## Konversi gambar konten ke WebP

Gambar yang diunggah admin disimpan apa adanya. Saat mengisi konten produksi:

1. Konversi aset sumber ke WebP sebelum upload (kualitas 80 cukup):
   ```bash
   # contoh memakai cwebp (libwebp)
   cwebp -q 80 foto.jpg -o foto.webp
   ```
2. Resolusi maksimum yang disarankan: 1920px (cover), 1200px (galeri), 400px (logo klien).
3. Budget ukuran: total halaman < 2 MB; satu gambar konten < 250 KB.

## Header cache aset statis (Nginx)

```nginx
location ~* \.(css|js|woff2?|ttf|svg|ico|jpg|jpeg|png|webp)$ {
    expires 30d;
    add_header Cache-Control "public, immutable";
    access_log off;
}
```

Aset Vite di `public/build/` memakai hash di nama file sehingga aman di-cache `immutable`.

## Cara mengukur

1. Deploy ke server/staging dengan HTTPS.
2. Jalankan [PageSpeed Insights](https://pagespeed.web.dev/) untuk mobile dan desktop pada: `/`, `/portofolio`, `/berita`.
3. Periksa budget halaman: DevTools → Network → total transfer < 2 MB.
4. Bila skor < 80, urutan perbaikan paling berdampak: ukuran gambar → LCP hero → JS pihak ketiga.

## Checklist rilis

- [ ] `npm run build` dijalankan saat deploy (bukan `npm run dev`).
- [ ] `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
- [ ] Gambar konten sudah WebP/terkompresi.
- [ ] Header cache Nginx aktif.
- [ ] PageSpeed mobile & desktop ≥ 80 didokumentasikan (screenshot) sebelum serah terima.
