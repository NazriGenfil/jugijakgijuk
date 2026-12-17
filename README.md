# JUGIJAKGIJUK

Aplikasi pemesanan tiket kereta berbasis Laravel 13, PHP 8.5, Blade, MariaDB, Tailwind CSS dan JavaScript. Semua waktu perjalanan menggunakan WIB. Pembayaran berlangsung dalam **mode simulasi** dan petugas memverifikasi setiap transaksi secara manual.

## Menjalankan demo di macOS

Gunakan PHP 8.5 dari MAMP, Composer 2, MariaDB dari Homebrew, serta Node.js 24 melalui NVM. PHP memerlukan ekstensi PDO MySQL, GD, mbstring, XML, fileinfo dan OpenSSL. Aktifkan PDO SQLite untuk pengujian.

Untuk instalasi pertama di salinan proyek baru, jalankan perintah berikut dari root repositori.

```sh
export PATH="/Applications/MAMP/bin/php/php8.5.2/bin:/Applications/MAMP/bin/php:$PATH"
nvm install
composer install
test -f .env || cp .env.example .env
php artisan key:generate
npm ci
npm run build
```

Sesuaikan direktori PHP dengan versi MAMP yang terpasang. Pertahankan `APP_KEY` yang ada saat memperbarui instalasi.

Isi `STAFF_PASSWORD` dan `DEMO_PASSWORD` di `.env` sebelum menjalankan seeder pertama kali. Kredensial demo hanya digunakan secara lokal.

| Peran | Email awal | Password |
| --- | --- | --- |
| Pemesan | `andi@jugijakgijuk.test` | Nilai `DEMO_PASSWORD` |
| Petugas | `petugas@jugijakgijuk.test` | Nilai `STAFF_PASSWORD` |
| Guest | Pilih Guest pada halaman masuk | Tanpa akun |

Jalankan `./scripts/demo-macos`, lalu buka [halaman masuk](http://127.0.0.1:8000). Skrip menjalankan MariaDB terpisah melalui socket di `storage/demo`, migrasi, scheduler, dan server Laravel. Data demo diisi pada pemakaian pertama dan tetap tersimpan saat server dihentikan dengan Ctrl+C. Skrip menggunakan akun macOS saat ini untuk autentikasi socket dan tidak membuka port jaringan MariaDB.

Seeder menyiapkan tiga rute untuk esok hari. Jika semua keberangkatan sudah lewat, masuk sebagai petugas untuk menambah jadwal baru. Perubahan CSS atau JavaScript memerlukan `npm run build` atau `npm run dev`.

## Alur demo

1. Pilih **Guest**, cari jadwal dan lihat daftar pemberhentian. Tekan **Pesan** dan masuk sebagai pemesan. Pilihan perjalanan diteruskan melalui session.
2. Pilih gerbong dan maksimal empat kursi. Isi nama, tanggal lahir, dan jenis kelamin setiap penumpang. Harga mengikuti jadwal dan dihitung ulang di server.
3. Di **Transaksi**, batalkan pesanan yang belum dibayar atau lakukan simulasi pembayaran dalam 60 menit.
4. Buka akun petugas di profil browser terpisah. Pilih **Layani Transaksi**, lihat detail, lalu verifikasi. Setiap penumpang memperoleh satu tiket dengan nomor dan QR unik.
5. Di akun pemesan, buka **Tiket & Riwayat**. Unduh PDF tiap penumpang. Petugas dapat membuka **Validasi Tiket** untuk memindai QR atau memilih gambar QR. Kamera browser memerlukan HTTPS atau localhost.
6. Untuk perjalanan malam, jam tiba yang lebih awal dari jam berangkat berarti tiba keesokan hari. Riwayat dihitung berdasarkan waktu tiba.

## Struktur dan aturan data

- `routes/web.php` membagi akses publik, pemesan, dan petugas. Middleware memeriksa peran akun. Policy membatasi perubahan pesanan serta unduhan tiket.
- `app/Services/BookingService.php` mengelola pembuatan, pembayaran, pembatalan, verifikasi, dan kedaluwarsa transaksi. Pemesanan mengunci jadwal sebelum memeriksa kembali kursi. Verifikasi dan penerbitan tiket disimpan dalam satu transaksi database.
- `config/booking.php` menentukan batas kursi, durasi pembayaran, kelas, fasilitas, dan pilihan metode pembayaran.
- `resources/views` berisi Blade untuk tiap halaman. Aset di `resources/css` dan `resources/js` dikompilasi Vite. Pemindai QR hanya dimuat di halaman validasi.
- `database/migrations` mendefinisikan skema. Seeder membawa 16 stasiun dan 15 lokomotif dari data awal. Akun pemesan, transaksi lama, dan data browser tidak diimpor. Simpan dump mentah di luar Git.

| Status | Dampak pada kursi |
| --- | --- |
| `pending` | Ditahan sampai `expires_at`. Pembatalan manual tersedia. |
| `paid` | Ditahan selama menunggu verifikasi petugas. |
| `verified` | Terpesan untuk keberangkatan tersebut. Tiket tersedia per penumpang. |
| `cancelled` atau `expired` | Kursi dapat dipesan lagi. |

Pemeriksaan ketersediaan mengabaikan pesanan yang melewati batas waktu meskipun scheduler belum memperbarui status. Jadwal yang memiliki transaksi tidak dapat dihapus. Perubahan harga hanya berlaku untuk pesanan baru.

## Pengujian

```sh
php artisan test
php vendor/bin/pint --test
npm run build
```

PHPUnit menggunakan SQLite dalam memori secara default. Untuk pengujian MariaDB, gunakan database **khusus pengujian yang boleh dikosongkan**. Trait `RefreshDatabase` dapat membuat ulang seluruh tabel pada koneksi pengujian.

## Deployment di LXC Ubuntu 26.04 LTS

1. Siapkan Nginx, PHP-FPM 8.5 beserta ekstensi di atas, Composer 2, MariaDB dan database khusus untuk aplikasi. Gunakan akun database dengan akses hanya ke database aplikasi.
2. Build aset dengan `npm ci && npm run build`. Jika build dilakukan di mesin lain, salin `public/build` bersama source code. Node.js tidak diperlukan saat aplikasi melayani request.
3. Buat konfigurasi server dari `.env.example`. Atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` ke URL HTTPS yang dapat diakses perangkat pemindai, `SESSION_SECURE_COOKIE=true`, dan kredensial `DB_*`. Isi `STAFF_NAME`, `STAFF_EMAIL`, dan `STAFF_PASSWORD` untuk akun awal. Biarkan `DEMO_PASSWORD` kosong dan konfigurasikan SMTP untuk reset password. Driver `log` hanya mencatat email secara lokal.
4. Arahkan root Nginx ke direktori `public/`, teruskan request aplikasi ke `public/index.php`, dan beri pengguna PHP-FPM akses tulis ke `storage` serta `bootstrap/cache`. Jika memakai reverse proxy, teruskan host dan protokol HTTPS dari proxy yang dipercaya.
5. Dari direktori aplikasi jalankan langkah instalasi pertama di bawah. Simpan cadangan database sebelum migrasi versi berikutnya.

```sh
composer install --no-dev --optimize-autoloader
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force
php artisan optimize
```

Saat memperbarui aplikasi, pertahankan kunci lama dan cukup jalankan instalasi dependency, migrasi, build aset, dan optimasi. Hapus password awal dari konfigurasi setelah seeding dan perbarui cache konfigurasi. Seeder tidak menimpa password akun yang sudah ada.

Tambahkan cron pada pengguna aplikasi dengan path yang sesuai agar pesanan kedaluwarsa diproses setiap menit.

```cron
* * * * * cd /var/www/jugijakgijuk && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

Periksa `/up`, halaman login, dan `php artisan schedule:list` setelah deployment. Untuk pemeriksaan kamera dari ponsel, gunakan domain HTTPS homelab yang sama dengan URL pada QR.
