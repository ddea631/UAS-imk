# PRD: Portal Institut Teknologi

Project · UAS Praktik IMK (Web) · Penyusun: Fitri Dea Trihapsari (C030325010)

## 1. Latar belakang dan tujuan
Informasi kampus serta publikasi dan riset dosen perlu tersedia di satu portal yang mudah dicari. Portal ini ditujukan untuk:
- menyajikan profil dan informasi terbaru institut;
- memudahkan pengunjung menemukan publikasi dosen;
- memungkinkan admin mengelola konten tanpa mengubah kode.

## 2. Pengguna dan hak akses
| Peran | Hak akses |
|---|---|
| Pengunjung (tanpa login) | Melihat semua halaman publik dan mencari publikasi |
| Admin (login) | Semua hak pengunjung, ditambah CRUD seluruh konten |

Tidak ada pendaftaran akun publik. Akun admin dibuat lewat seeder.

## 3. Fitur publik
1. **Beranda:** hero, sambutan rektor, berita terbaru, pengumuman, visi-misi, program studi, fasilitas, footer.
2. **Berita dan pengumuman:** daftar dan halaman detail.
3. **Riset dan publikasi (modul khusus):**
   - daftar publikasi dengan pagination;
   - pencarian berdasarkan judul, nama dosen, atau kata kunci;
   - filter tahun dan jenis (jurnal, prosiding, buku);
   - detail publikasi: judul, penulis, tahun, abstrak, tautan;
   - profil dosen peneliti beserta daftar publikasinya.

## 4. Fitur admin
- Login dan logout.
- Dasbor berisi jumlah berita, dosen, dan publikasi.
- CRUD: berita, pengumuman, program studi, fasilitas, dosen peneliti, publikasi.
- Ubah teks hero, sambutan, dan visi-misi.
- Validasi form dan konfirmasi sebelum menghapus.

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | id, name, email, password |
| news | id, title, slug, content, image_url, published_at |
| announcements | id, title, content, published_at |
| study_programs | id, name, level, description |
| facilities | id, name, description, image_url |
| settings | id, key, value |
| researchers | id, name, nidn, study_program_id, expertise, photo_url |
| publications | id, title, year, type, abstract, keywords, url |
| publication_researcher | publication_id, researcher_id |

Satu dosen bisa punya banyak publikasi, dan satu publikasi bisa ditulis banyak dosen (many-to-many).

## 6. Kebutuhan non-fungsional
- Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online).
- Rapi pada lebar 360 px dan 1366 px.
- Password di-hash, form memakai CSRF, `.env` tidak diunggah ke GitHub.
- Gambar disimpan sebagai URL, karena penyimpanan file di Vercel tidak permanen.
- Pencarian harus berjalan sama di MySQL dan PostgreSQL (tidak membedakan huruf besar/kecil).

## 7. Kriteria selesai
- [ ] Semua bagian beranda tampil.
- [ ] Pencarian dan filter publikasi memberi hasil yang benar, termasuk pesan saat hasil kosong.
- [ ] Admin bisa login dan menjalankan CRUD; halaman admin tidak bisa dibuka tanpa login.
- [ ] Tampilan rapi di 360 px dan 1366 px.
- [ ] Website online bisa dibuka tanpa login.
