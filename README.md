# Warner & Spencer -- Aplikasi Toko Parfum

Aplikasi web toko parfum berbasis Laravel. Aplikasi menyediakan katalog
produk, keranjang belanja, checkout, riwayat pesanan, dan simulasi
pembayaran.

## Anggota Kelompok

| NIM         | Nama Anggota                       |
|-------------|------------------------------------|
| 255314113   | Mikael Deandra Adinata             |
| 255314117   | Benedictus Farrel Ehud Santoso     |
| 255314119   | Bintang Taruna Putra Syahel        |

## Fitur

-   Registrasi, login, logout, dan pengelolaan profil pengguna.
-   Katalog parfum dengan gambar, deskripsi, harga, dan stok.
-   Penambahan produk ke keranjang, perubahan jumlah, dan penghapusan
    produk.
-   Validasi jumlah barang berdasarkan stok.
-   Checkout dengan data penerima, nomor telepon, alamat, dan catatan.
-   Pembuatan kode pesanan serta penyimpanan rincian barang saat
    transaksi.
-   Pengurangan stok ketika pesanan berhasil dibuat.
-   Riwayat dan detail pesanan milik pengguna.
-   Simulasi pembayaran dengan metode Transfer Bank, QRIS, E-Wallet,
    atau COD.

## Teknologi

-   PHP dan Laravel
-   Blade untuk tampilan
-   Laravel Eloquent untuk akses basis data
-   Tailwind CSS melalui CDN pada halaman katalog
-   SQLite dapat digunakan sebagai basis data lokal (sesuaikan
    konfigurasi `.env`)

Versi Laravel dan PHP minimum harus mengikuti `composer.json` dan
dokumentasi versi dependency pada proyek.

## Persyaratan

-   PHP sesuai versi yang diminta `composer.json`
-   Composer
-   Node.js dan npm (untuk proses asset frontend bila diperlukan)
-   Ekstensi PHP yang dibutuhkan Laravel dan driver basis data yang
    dipilih

## Instalasi dan Menjalankan Aplikasi

1.  Clone atau salin folder proyek, kemudian masuk ke direktori proyek:

    ``` bash
    cd uas-project
    ```

2.  Pasang dependency PHP:

    ``` bash
    composer install
    ```

3.  Buat file konfigurasi lingkungan:

    ``` bash
    cp .env.example .env
    ```

    Pada Windows Command Prompt, file dapat disalin dengan:

    ``` bat
    copy .env.example .env
    ```

4.  Buat application key:

    ``` bash
    php artisan key:generate
    ```

5.  Atur koneksi basis data pada `.env`. Contoh menggunakan SQLite:

    ``` env
    DB_CONNECTION=sqlite
    ```

    Pastikan file `database/database.sqlite` tersedia. Jika belum ada,
    buat file kosong pada lokasi tersebut. Sesuaikan pengaturan lain
    apabila menggunakan MySQL atau database lain.

6.  Jalankan migrasi dan data awal:

    ``` bash
    php artisan migrate
    php artisan db:seed
    ```

    Seeder proyek menambahkan data produk awal ketika tabel produk masih
    kosong dan membuat satu akun pengguna contoh melalui factory.

7.  Pasang dan bangun asset frontend jika proyek menggunakan konfigurasi
    Vite:

    ``` bash
    npm install
    npm run build
    ```

8.  Jalankan server pengembangan:

    ``` bash
    php artisan serve
    ```

9.  Buka alamat lokal yang ditampilkan oleh Laravel, umumnya
    `http://127.0.0.1:8000`.

> Catatan: Perintah `migrate:fresh --seed` akan menghapus seluruh tabel
> dan data yang sudah ada, jadi gunakan hanya pada database pengembangan
> yang boleh di-reset.

## Alur Penggunaan

1.  Pengguna membuat akun atau masuk menggunakan username dan password.
2.  Pengguna membuka halaman katalog dan memilih parfum.
3.  Produk dapat dimasukkan ke keranjang. Jumlah yang diminta tidak
    boleh melebihi stok.
4.  Pengguna memeriksa keranjang, mengubah jumlah, atau menghapus
    barang.
5.  Pengguna melanjutkan ke checkout dan mengisi informasi penerima.
6.  Sistem memeriksa kembali stok dalam transaksi database, menghitung
    total, membuat pesanan dan detail pesanan, mengurangi stok, lalu
    mengosongkan keranjang.
7.  Pengguna membuka detail pesanan dan menjalankan simulasi pembayaran.
8.  Sistem menyimpan metode pembayaran, waktu pembayaran, dan status
    pembayaran.

## Struktur Kode Utama

``` text
app/
  Http/Controllers/       # Logika katalog, keranjang, checkout, pesanan, profil, autentikasi
  Http/Middleware/        # Middleware pemeriksaan role admin
  Http/Requests/          # Validasi request
  Models/                 # User, Product, Cart, Order, OrderItem
  View/Components/        # Komponen layout Blade
database/
  migrations/             # Struktur tabel dan perubahan skema
  seeders/                 # Data awal produk dan pengguna contoh
resources/views/           # Halaman Blade
routes/
  web.php                  # Rute utama aplikasi
  auth.php                 # Rute autentikasi
```

## Basis Data

Tabel inti aplikasi:

-   `users`: akun pengguna, username, email, password, dan role.
-   `products`: gambar, deskripsi, harga, dan stok produk.
-   `carts`: daftar produk yang disimpan pengguna beserta jumlahnya.
-   `orders`: data transaksi, kode pesanan, total, penerima, alamat,
    status, dan informasi pembayaran.
-   `order_items`: rincian produk pada setiap pesanan, termasuk nama dan
    harga saat transaksi.

Relasi utama: satu pengguna memiliki banyak keranjang dan pesanan; satu
produk dapat muncul pada banyak item keranjang dan detail pesanan; satu
pesanan memiliki banyak detail pesanan.

## Catatan Implementasi

-   Pembayaran pada kode saat ini merupakan simulasi perubahan status,
    bukan integrasi payment gateway atau transaksi uang sungguhan.
-   Stok diperiksa ketika produk dimasukkan/diubah di keranjang dan
    diperiksa kembali saat checkout. Checkout menggunakan database
    transaction dan penguncian data produk.
-   Pengguna hanya dapat melihat detail pesanan dan melakukan pembayaran
    untuk pesanan miliknya.
-   Middleware `IsAdmin` tersedia untuk membatasi akses berdasarkan
    role, tetapi rute administrasi tidak terlihat pada daftar rute utama
    yang disertakan.
-   Seeder pengguna contoh menggunakan `User::factory()`. Periksa
    konfigurasi factory dan database sebelum digunakan.
-   Jangan memasukkan file `.env`, kredensial, atau database berisi data
    pribadi ke repositori publik.

## Pemecahan Masalah

-   **Aplikasi tidak dapat terhubung ke database:** periksa
    `DB_CONNECTION` dan konfigurasi database pada `.env`, lalu pastikan
    file/database tersedia.
-   **Tabel belum tersedia:** jalankan `php artisan migrate`.
-   **Katalog kosong:** jalankan `php artisan db:seed` dan pastikan
    `ProductSeeder` belum dilewati karena produk sudah ada.
-   **Gambar produk tidak tampil:** periksa nama file gambar dan lokasi
    aset pada folder `public/img` atau `public/images`.
-   **Perubahan konfigurasi tidak terbaca:** jalankan
    `php artisan config:clear`.
