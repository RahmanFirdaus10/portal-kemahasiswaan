# Bahan demo dan tanya jawab

**Alur request:** URL → `routes/web.php` → (middleware) → Controller → Model (Eloquent) → view Blade → HTML.

| Pertanyaan | Jawaban singkat | Lihat |
|---|---|---|
| Apa fungsi migration? | Mendefinisikan tabel dengan kode sehingga sama di MySQL dan PostgreSQL | database/migrations |
| Relasi antar tabel? | Satu Club punya banyak ClubEvent (`hasMany`/`belongsTo`) | app/Models |
| Kalau UKM dihapus? | Agendanya ikut terhapus (`cascadeOnDelete`) | migration |
| Siapa boleh masuk admin? | Harus login (`auth`) dan `is_admin` (`AdminOnly`), selain itu 403 | routes, middleware |
| Kenapa `@csrf`? | Mencegah form dikirim diam-diam dari situs lain | semua form |
| Mencegah SQL injection? | Eloquent dan `?` memakai parameter binding | PublicController |
| Mencegah XSS? | `{{ }}` otomatis meng-escape output | Blade |
| Apa itu `with('club')`? | Eager loading, mencegah query berulang (N+1) | PublicController |
| Apa fungsi scope `upcoming`? | Filter agenda yang belum lewat, dipakai di beberapa halaman | ClubEvent |
| Peran Alpine.js? | Menu mobile dan konfirmasi hapus | layouts/app, partials/actions |
| Kenapa slug? | URL mudah dibaca: /ukm/robotika | Club |

**Latihan:** coba tambah kolom `instagram` pada UKM (migration, `$fillable`, validasi, form, detail). Penguji sering meminta perubahan kecil seperti ini.

**Catatan kesalahan agen:** setiap kali Antigravity/OpenCode salah, tulis: prompt, kesalahan, cara memperbaiki. Ini dinilai di demo.
