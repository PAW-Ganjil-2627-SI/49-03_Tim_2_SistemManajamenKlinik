# Pengujian keamanan API Klinik

Panduan untuk menjalankan folder **10 - Keamanan API** pada koleksi **02 · API Pasien | Klinik Rawat Jalan** di Postman Desktop. Gunakan akun dan data latihan lokal saja.

## Akses API

| Endpoint | Peran yang diizinkan | Izin token |
|---|---|---|
| /api/pasien | admin | pasien |
| /api/dokters | admin | dokter |
| /api/poli | admin | poli |
| /api/obat | admin, petugas | obat |

Laravel Sanctum memeriksa token. Middleware CekRole memeriksa peran dan CheckAbilities memeriksa izin token. API obat hanya menyediakan daftar dan detail. Katalog web menggunakan sesi login melalui /obat-api/data.

## Persiapan di Windows

Nyalakan MySQL di XAMPP. Gunakan PowerShell di dalam repositori. Jalankan semua perintah Laravel di terminal yang sama. Pengaturan ini hanya berlaku untuk sesi tersebut.

~~~powershell
Set-Location (Join-Path (git rev-parse --show-toplevel) 'TUGASBESAR_M5_GABUNGAN')
$env:APP_ENV='local'
$env:APP_DEBUG='false'
$env:DB_CONNECTION='mysql'
$env:DB_DATABASE='klinik_relasi_07'
$env:DB_URL=''
php artisan config:clear
php artisan tinker --execute="dump(config('database.default'), DB::selectOne('SELECT DATABASE() AS db')->db);"
~~~

Lanjutkan setelah hasilnya menunjukkan mysql dan klinik_relasi_07. Jangan jalankan tes dengan RefreshDatabase di database MySQL ini. Untuk PHPUnit gunakan database uji terisolasi, misalnya SQLite dalam memori.

## Token dan Local Vault

Jalankan satu perintah setiap kali. Salin baris token lengkap termasuk angka dan tanda |. Tempel ke Value di Postman Local Vault. Gunakan satu entri aktif per nama. Mengulang perintah mengganti token sebelumnya untuk akun dan modul yang sama. Masa berlaku token latihan adalah dua jam.

| Key di Vault | Perintah | Value di environment KlinikLokal |
|---|---|---|
| token_pasien | `php artisan pasien:token admin@klinik.com` | `{{vault:token_pasien}}` |
| token_dokter | `php artisan klinik:token admin@klinik.com dokter` | `{{vault:token_dokter}}` |
| token_poli | `php artisan klinik:token admin@klinik.com poli` | `{{vault:token_poli}}` |
| token_obat | `php artisan klinik:token admin@klinik.com obat` | `{{vault:token_obat}}` |
| token_obat_petugas | `php artisan klinik:token petugas@klinik.com obat` | `{{vault:token_obat_petugas}}` |

Simpan nilai asli hanya di Vault. Hindari membagikan token, header Authorization, respons pasien, kata sandi atau file .env. Bila memakai pembatasan domain, izinkan alamat server lokal yang dipakai untuk uji.

## Pelaksanaan

~~~powershell
php artisan serve --host=127.0.0.1 --port=8000
~~~

Biarkan server berjalan. Pilih environment KlinikLokal. Coba request 12 di folder keamanan dan pastikan hasilnya HTTP 200. Pilih Run pada folder 10 - Keamanan API dengan satu iterasi. Pastikan ada tepat 16 request. Menjalankan koleksi induk juga akan menjalankan operasi yang mengubah data pasien.

| Nomor | Skenario | Target HTTP |
|---|---|---|
| 01–05 | Tanpa token atau token tidak valid | 401 |
| 06–10 | Izin atau peran tidak sesuai | 403 |
| 11–15 | Izin dan peran sesuai | 200 |
| 16 | POST pada API obat yang hanya mendukung baca | 405 |

Target skrip bawaan adalah 37 pemeriksaan lulus, tanpa kegagalan. Catat hasil aktual dari Runner.

## Uji situs dan pencabutan

1. Dalam jendela privat tanpa login, buka http://127.0.0.1:8000/obat-api/data dan periksa pengalihan ke halaman login.
2. Masuk sebagai petugas melalui http://127.0.0.1:8000/login lalu buka http://127.0.0.1:8000/obat-api. Periksa daftar obat dan pencarian. Ulangi sebagai admin.
3. Setelah pengujian, hentikan server dengan Ctrl+C dan cabut token di terminal yang sama.

~~~powershell
php artisan pasien:token admin@klinik.com --cabut
php artisan klinik:token admin@klinik.com dokter --cabut
php artisan klinik:token admin@klinik.com poli --cabut
php artisan klinik:token admin@klinik.com obat --cabut
php artisan klinik:token petugas@klinik.com obat --cabut
~~~

Untuk membuktikan pencabutan, jalankan lagi server dan kirim ulang request 12 dengan token lama tanpa sesi login. Target HTTP 401. Skrip request 12 mengharapkan HTTP 200 pada penggunaan normal. Catat uji pencabutan secara terpisah dari hasil Runner.

## Hasil pengujian lokal

Pengujian dilakukan pada 28 Desember 2026 di branch `keamanan-api-damianus`. Postman menggunakan environment `KlinikLokal` dan database latihan MySQL `klinik_relasi_07`. PHPUnit menggunakan SQLite dalam memori.

| Pemeriksaan | Hasil |
|---|---|
| PHPUnit, KeamananApiTest dan ObatApiTest | 8 tes lulus, 32 asersi |
| Postman Runner, folder 10 - Keamanan API | 16 request, 1 iterasi, 37 dari 37 pemeriksaan lulus |
| Ringkasan Runner pukul 21.03.49 | 0 gagal, 0 dilewati, 0 kesalahan |
| Durasi Runner dan waktu respons rata-rata | 2,362 detik dan 67 ms |
| GET /api/pasien dengan token admin sebelum dicabut | HTTP 200, 3 dari 3 pemeriksaan lulus |
| Website untuk tamu, admin dan petugas | Penguji melaporkan sudah menjalankan ketiga skenario |
| GET /api/pasien setelah token dicabut | Menunggu pencatatan hasil. Target HTTP 401 |

Hasil Runner mencakup skenario pada tabel di atas. Uji pencabutan dilakukan terpisah dengan token yang sama agar perubahan dari HTTP 200 ke HTTP 401 dapat diperiksa.

Simpan bukti berupa ringkasan Runner dan status HTTP. Samarkan token, cookie, header otorisasi dan data pasien.
