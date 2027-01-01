# GajiKu - Sistem Pengelolaan Gaji Bulanan

Aplikasi web untuk membagi gaji ke empat pos, mencatat penggunaannya, dan memantau sisanya.
Proyek akhir Pemrograman Web Lanjut.

- Nama: Abdul Alim Al Ghifari
- NIM: 2556307003
- Kelas: TRKJ-PWIM

## Fitur
- Registrasi, login, logout, ubah password
- Periode gaji dengan saran pembagian: pokok 45%, tabungan 15%, darurat 10%, lainnya 30%
- Catatan penggunaan uang dengan pencarian dan filter
- Dashboard: sisa tiap pos dan batas belanja pokok harian
- Admin: dashboard, kelola status akun, reset password
- REST API dengan token (Laravel Sanctum)

## Teknologi
Laravel 13, PHP, MySQL, Blade, Tailwind CSS, Vite

## Instalasi
1. `git clone https://github.com/alfariiizi04/manajemen-keuangan.git`
2. `cd manajemen-keuangan`
3. `composer install` dan `npm install`
4. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate`
5. Buat database MySQL, isi `DB_CONNECTION=mysql` dan data `DB_*` di `.env`
6. `php artisan migrate --seed`
7. `npm run build`
8. `php artisan serve` (atau buka lewat Laravel Herd)

## Akun admin awal
Email `admin@gajiku.test`, password `GantiSaya123`. Segera ganti lewat menu Ubah Password.

## Database
| Tabel | Isi |
| --- | --- |
| users | Akun, role, status |
| salary_periods | Gaji dan alokasi per bulan |
| transactions | Catatan per pos |

Relasi: satu pengguna memiliki banyak periode gaji; satu periode memiliki banyak catatan.

## REST API
Kirim header `Accept: application/json`. Selain login, gunakan Bearer Token.

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| POST | /api/login | Mendapat token |
| POST | /api/logout | Mencabut token |
| GET | /api/periods | Daftar periode milik sendiri |
| GET | /api/periods/{id} | Detail sisa tiap pos |

## Keamanan
- Password disimpan sebagai hash
- Data hanya bisa diakses pemiliknya
- Pembatasan percobaan login
- Akun nonaktif ditolak; token dicabut saat password diganti atau akun dinonaktifkan
