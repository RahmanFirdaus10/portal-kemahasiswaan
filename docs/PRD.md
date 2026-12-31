# PRD: Portal Kemahasiswaan (Project 23)

Nama: Muhammad Rahman Firdaus | NIM: C030325111 | Dosen: Arifin Noor Asyikin

## 1. Latar belakang dan tujuan
Informasi UKM dan kegiatannya tersebar di grup chat dan poster. Portal ini menjadi satu tempat bagi mahasiswa untuk mengenal UKM dan melihat agenda, serta bagi admin untuk mengelolanya.

## 2. Pengguna dan hak akses
| Peran | Hak akses |
|---|---|
| Pengunjung (tanpa login) | Melihat semua halaman publik, mencari dan menyaring |
| Admin kemahasiswaan (login, `is_admin`) | CRUD UKM, agenda, berita, pengumuman |
| Akun login bukan admin | Ditolak dari halaman admin (403) |

Tidak ada pendaftaran akun publik.

## 3. Fitur publik
- Beranda: hero, sambutan, berita, pengumuman, UKM, agenda terdekat, visi-misi, program studi, fasilitas, footer.
- **Direktori UKM**: kartu UKM, cari nama, filter kategori, halaman detail (ketua, kontak, jadwal rutin, agenda).
- **Agenda kegiatan**: daftar kegiatan mendatang, filter per UKM.
- Halaman detail berita/pengumuman.

## 4. Fitur admin
- Login dan logout.
- CRUD `clubs`, `club_events`, `posts`, dengan validasi, pesan sukses, dan konfirmasi hapus.

## 5. Data
| Tabel | Kolom | Relasi |
|---|---|---|
| clubs | id, name, slug (unik), category, description, leader, contact, schedule, logo_url | punya banyak club_events |
| club_events | id, club_id, title, description, location, starts_at, ends_at | milik satu club (hapus berantai) |
| posts | id, type (berita/pengumuman), title, body, published_at | - |
| users | bawaan Laravel + is_admin | - |

Visi-misi, sambutan, program studi, dan fasilitas statis di `config/portal.php`.

## 6. Kebutuhan non-fungsional
- Rapi pada lebar 360 px dan 1366 px.
- Password di-hash, form memakai CSRF, login dibatasi 5 kali per menit.
- `.env`, API key, dan password tidak masuk GitHub.
- Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase dan Vercel (online).

## 7. Kriteria selesai
- [ ] Semua halaman publik terbuka tanpa login.
- [ ] Pencarian dan filter kategori UKM memberi hasil benar.
- [ ] Agenda hanya menampilkan kegiatan yang belum lewat, urut terdekat.
- [ ] Tamu diarahkan ke login saat membuka /admin; non-admin mendapat 403.
- [ ] Admin dapat menambah, mengubah, menghapus UKM, agenda, dan tulisan.
- [ ] Menghapus UKM ikut menghapus agendanya.
- [ ] `php artisan test` lulus.
- [ ] Portal dapat diakses online.
