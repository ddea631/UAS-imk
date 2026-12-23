# AGENTS.md

## Proyek
Portal Institut Teknologi dengan modul publikasi dan riset dosen. Acuan fitur: `docs/PRD.md`.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js. Database MySQL (lokal) dan PostgreSQL Supabase (online). Deploy ke Vercel.

## Aturan kode
- Nama tabel, kolom, model, dan variabel memakai bahasa Inggris. Teks antarmuka memakai bahasa Indonesia.
- Gunakan resource controller, Form Request untuk validasi, dan Eloquent.
- Perubahan struktur database hanya lewat migration.
- Halaman publik dan admin memakai layout Blade terpisah. Bagian berulang dijadikan komponen.
- Rute admin berawalan `/admin` dan dilindungi middleware `auth`.
- Query harus jalan di MySQL dan PostgreSQL. Hindari sintaks khusus salah satunya.
- Tampilan harus rapi di lebar 360 px dan 1366 px.
- Ikuti desain di folder `design/`.

