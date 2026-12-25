# Handover: Web Angkatan 42 (Laravel)
Update terakhir: 25 Des 2026

## Kebutuhan
- Tamu: lihat About Us, Gallery, Menfess.
- Login: kirim/like/lapor menfess, kirim saran. Register terbuka.
- Admin: kelola media, moderasi (tahu pengirim asli), kotak saran.
- Auto-hide setelah 3 laporan; admin bisa pulihkan atau hapus.
- Kategori: MIPA 1-4, IPS 1-3, BAHASA, GURU, EKSKUL.

## Struktur penting
- Menfess dan saran ada di tabel `messages` (kolom `type`); laporan di `reports`; like di `message_likes`.
- About Us = media `is_featured`. Gallery baru tampil setelah kategori dipilih.
- Layout publik: `components/public-layout.blade.php`.
- `/dashboard` hanya redirect sesuai role.

## Update ini
Navbar publik, About Us, Gallery terpisah, like, redirect login, info anonimitas, validasi YouTube,
urutan hapus foto, throttle register, menu admin disembunyikan dari siswa, test `WebAngkatanTest`.

## Setelah pull
`php artisan migrate`, `php artisan db:seed --class=CategorySeeder`, `php artisan storage:link`, `npm run build`, `php artisan test`

## Belum / sengaja dilewati
- README (merge conflict) dan DatabaseSeeder (akun test) diabaikan atas permintaan pemilik. Jangan jalankan `db:seed` penuh di server.
- Deploy: `APP_DEBUG=false`, isi ADMIN_* lalu `db:seed --class=AdminSeeder`, backup database dan folder storage.
- Media tanpa kategori dan tanpa centang About Us tidak tampil di publik.

## Cara kerja dengan pemilik
Bahasa Indonesia santai, to the point. Proyek ini diambil alih AI (boleh tulis kode penuh); perbarui file ini tiap selesai update.
