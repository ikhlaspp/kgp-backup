# KGP — App Flow Build Briefs (per Task)

Setiap task punya satu file brief bergaya **app flow** (seperti `KGP_AdminPanel_Blade_AppFlow.txt`).
Tiap file berisi: Ruang Lingkup, **App Flow**, **Ticketing** (sub-tugas berkotak centang),
**Prompt untuk Claude Code** (siap tempel), Definition of Done, dan Ide Peningkatan.

Stack: Laravel 11 (PHP 8.3) · Blade · Tailwind CSS · Alpine.js · MySQL · Vite

---

## FASE 1 — Setup, Database & Design (Minggu 1–2)

- **1.1** — KICK-OFF & REQUIREMENT GATHERING  ·  `Fase-1/1.1-kickoff-requirement.md`
- **1.2** — ANALISIS KEBUTUHAN + SRS  ·  `Fase-1/1.2-srs.md`
- **1.3** — SITEMAP & INFORMATION ARCHITECTURE  ·  `Fase-1/1.3-sitemap-ia.md`
- **1.4** — DATABASE DESIGN & ERD  ·  `Fase-1/1.4-database-erd.md`
- **1.5** — LARAVEL 11 SETUP, GIT, BREEZE, .ENV  ·  `Fase-1/1.5-laravel-setup.md`
- **1.6** — MIGRATION + SEEDER (37 PROYEK + MASTER DATA)  ·  `Fase-1/1.6-migration-seeder.md`
- **1.7** — UI/UX WIREFRAME & DESIGN SYSTEM (FIGMA)  ·  `Fase-1/1.7-uiux-figma.md`
- **1.8** — HI-FI MOCKUP + PERSETUJUAN KLIEN  (GATE)  ·  `Fase-1/1.8-mockup-approval.md`
- **1.9** — MASTER LAYOUT BLADE + TAILWIND + ALPINE  ·  `Fase-1/1.9-master-layout.md`

## FASE 2 — Halaman Publik (Minggu 2–4)

- **2.1** — HALAMAN BERANDA + TENTANG KAMI  ·  `Fase-2/2.1-beranda-tentang.md`
- **2.3** — HALAMAN LAYANAN IT & INTERIOR  ·  `Fase-2/2.3-layanan.md`
- **2.4** — HALAMAN PORTOFOLIO 37+ + FILTER  ·  `Fase-2/2.4-portofolio.md`
- **2.5** — HALAMAN KLIEN KAMI  ·  `Fase-2/2.5-klien.md`
- **2.6** — HALAMAN GALERI + LIGHTBOX  ·  `Fase-2/2.6-galeri.md`
- **2.7** — HALAMAN BERITA & ARTIKEL  ·  `Fase-2/2.7-berita.md`
- **2.8** — DOKUMEN LEGAL + KARIR + KONTAK  ·  `Fase-2/2.8-dokumen-karir-kontak.md`

## FASE 3 — Panel Admin & CMS (Minggu 4–6)

- **3.1** — LOGIN ADMIN + DASHBOARD + AUTH  ·  `Fase-3/3.1-login-dashboard.md`
- **3.2** — ADMIN CRUD LAYANAN  ·  `Fase-3/3.2-crud-layanan.md`
- **3.3** — ADMIN CRUD PORTOFOLIO (MULTI-FOTO)  ·  `Fase-3/3.3-crud-portofolio.md`
- **3.4** — ADMIN CRUD KLIEN + GALERI + ALBUM  ·  `Fase-3/3.4-crud-klien-galeri.md`
- **3.5** — CHATBOT HYBRID (FAQ -> GEMINI -> GROK)  [RISIKO TINGGI]  ·  `Fase-3/3.5-chatbot-hybrid.md`
- **3.6** — WIDGET ALPINE + CRUD FAQ & LOG  ·  `Fase-3/3.6-widget-faq-log.md`
- **3.7** — CRUD BERITA + DOKUMEN + KARIR + SETTINGS  ·  `Fase-3/3.7-crud-sisanya.md`

## FASE 4 — QA, Optimasi & Go-Live (Minggu 7)

- **4.1** — QA FUNGSIONAL HALAMAN PUBLIK  ·  `Fase-4/4.1-qa-publik.md`
- **4.2** — QA PANEL ADMIN + BUG FIXING  ·  `Fase-4/4.2-qa-admin.md`
- **4.3** — OPTIMASI PERFORMA (PAGESPEED >= 80)  ·  `Fase-4/4.3-optimasi.md`
- **4.4** — SEO SETUP  ·  `Fase-4/4.4-seo.md`
- **4.5** — KEAMANAN / HARDENING  ·  `Fase-4/4.5-keamanan.md`
- **4.6** — DEPLOY VPS + SSL + TRAINING + GO-LIVE  ·  `Fase-4/4.6-deploy-golive.md`

---
**Cara pakai dengan Claude Code:** buka file task, salin blok *PROMPT UNTUK CLAUDE CODE*,
tempel ke Claude Code. Centang *Ticketing* sebagai progress, dan tandai *Done* hanya bila
semua poin *Definition of Done* terpenuhi.
---
## STATUS PROYEK (2026-06-11)

Fase 1–3: SELESAI. Fase 4: selesai di sisi kode/dokumen (96 test lulus, Pint clean,
build Vite OK, migrate:fresh --seed 39 proyek). Tersisa aktivitas yang butuh
produksi/klien: ukur PageSpeed di domain live (4.3), provisioning VPS + SSL +
training (4.6) — semua runbook & artefak sudah disiapkan di folder docs/ dan deploy/.
