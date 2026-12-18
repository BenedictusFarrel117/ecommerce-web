# DOKUMENTASI SISTEM

## Warner & Spencer -- Aplikasi Toko Parfum Berbasis Web

### Identitas Kelompok

  NIM         Nama Anggota
  ----------- --------------------------------
  255314113   Mikael Deandra Adinata
  255314117   Benedictus Farrel Ehud Santoso
  255314119   Bintang Taruna Putra Syahel

------------------------------------------------------------------------

## 1. Gambaran Umum

Warner & Spencer merupakan aplikasi toko parfum berbasis web yang
dikembangkan menggunakan Laravel. Aplikasi ini mendukung proses belanja
secara daring mulai dari melihat katalog, memilih produk, mengelola
keranjang, melakukan checkout, hingga melihat pesanan dan menjalankan
simulasi pembayaran.

Aplikasi membedakan data produk, keranjang, pesanan, dan detail pesanan
agar data transaksi dapat disimpan secara terstruktur. Informasi nama
dan harga produk juga disalin ke detail pesanan saat checkout sehingga
rincian transaksi tetap mencatat harga pada saat pesanan dibuat.

## 2. Tujuan Sistem

1.  Menyediakan katalog parfum yang menampilkan gambar, nama, deskripsi,
    harga, dan stok.
2.  Memfasilitasi pengguna dalam memilih dan menyimpan produk ke
    keranjang.
3.  Membantu proses checkout dengan data penerima dan alamat.
4.  Mencatat transaksi dan rincian produk yang dipesan.
5.  Memperbarui stok setelah pesanan berhasil dibuat.
6.  Menyediakan riwayat pesanan dan simulasi pembayaran.

## 3. Teknologi yang Digunakan

-   **Laravel (PHP):** kerangka kerja utama aplikasi.
-   **Eloquent ORM:** pengelolaan model dan relasi basis data.
-   **Blade:** sistem template untuk halaman web.
-   **SQLite atau database lain yang dikonfigurasi:** penyimpanan data.
-   **Tailwind CSS:** styling halaman katalog melalui CDN pada view yang
    disertakan.
-   **Composer:** pengelolaan dependency PHP.
-   **Node.js dan npm:** pengelolaan asset frontend apabila diperlukan
    oleh konfigurasi proyek.

Versi pasti PHP, Laravel, dan dependency frontend mengikuti berkas
konfigurasi proyek (`composer.json` dan `package.json`).

## 4. Fungsionalitas Sistem

### 4.1 Autentikasi Pengguna

Aplikasi menyediakan: - Registrasi akun dengan username, email, dan
password. - Login menggunakan username dan password. - Logout. -
Permintaan tautan reset password dan pengaturan password baru. -
Konfirmasi password. - Verifikasi email. - Pengubahan profil dan
penghapusan akun.

Validasi dilakukan pada request sebelum data disimpan. Password disimpan
dalam bentuk hash, bukan teks biasa. Login juga menerapkan pembatasan
percobaan melalui rate limiter.

### 4.2 Katalog Produk

Halaman katalog mengambil data produk berdasarkan urutan ID. Informasi
produk meliputi: - Gambar produk. - Nama produk. - Deskripsi singkat. -
Harga. - Stok.

Nama produk dan deskripsi singkat dibentuk dari kolom `description`:
teks sebelum tanda titik dua (`:`) menjadi nama, sedangkan teks
setelahnya menjadi deskripsi. Jika format tersebut tidak tersedia,
sistem menggunakan nama cadangan berdasarkan ID produk.

Gambar dapat berasal dari URL eksternal atau aset lokal di `public/img`
dan `public/images`.

### 4.3 Keranjang Belanja

Pengguna yang sudah login dapat: - Menambahkan produk ke keranjang. -
Menentukan jumlah barang. - Mengubah jumlah barang. - Menghapus produk
dari keranjang. - Melihat subtotal per produk dan total belanja.

Satu kombinasi pengguna dan produk hanya memiliki satu baris keranjang.
Jika produk yang sama ditambahkan lagi, jumlahnya ditambahkan ke jumlah
sebelumnya. Sistem menolak jumlah yang melebihi stok produk.

Rumus subtotal:

**Subtotal = Harga Produk × Jumlah**

**Total Keranjang = Jumlah seluruh subtotal produk**

### 4.4 Checkout

Halaman checkout menampilkan ringkasan barang dan total belanja.
Pengguna mengisi: - Nama penerima. - Nomor telepon. - Alamat. - Catatan
(opsional).

Saat checkout diproses, sistem: 1. Memvalidasi data penerima. 2. Memulai
database transaction. 3. Mengunci data keranjang dan produk yang terkait
selama proses transaksi. 4. Memastikan keranjang tidak kosong. 5.
Memeriksa kembali kecukupan stok. 6. Menghitung subtotal dan total. 7.
Mengurangi stok produk. 8. Membuat pesanan dengan kode unik dan status
awal `pending`. 9. Membuat rincian pesanan pada `order_items`. 10.
Mengosongkan keranjang pengguna. 11. Menyelesaikan transaksi.

Jika proses gagal karena stok tidak mencukupi atau keranjang kosong,
sistem mengembalikan pesan kesalahan. Database transaction membantu
menjaga agar perubahan transaksi tidak tersimpan sebagian.

### 4.5 Pesanan

Pengguna dapat melihat daftar pesanan miliknya dan membuka detail setiap
pesanan. Detail pesanan memuat informasi transaksi serta daftar item
yang dibeli.

Pemeriksaan kepemilikan dilakukan sebelum detail pesanan ditampilkan
atau pembayaran diproses. Jika pesanan bukan milik pengguna yang sedang
login, sistem mengembalikan respons HTTP 403.

### 4.6 Pembayaran

Fitur pembayaran pada implementasi ini merupakan **simulasi
pembayaran**. Metode yang diterima: - Transfer Bank - QRIS - E-Wallet -
COD

Pembayaran hanya dapat dilakukan ketika status pesanan `pending`.
Setelah proses simulasi berhasil, sistem mengubah status menjadi
`sudah dibayar`, menyimpan metode pembayaran, dan mencatat waktu
pembayaran (`paid_at`). Jika pesanan sudah dibayar, sistem menampilkan
informasi bahwa pembayaran telah dilakukan.

Tidak ditemukan integrasi ke penyedia payment gateway pada kode yang
ditinjau. Karena itu, fitur ini tidak memproses transfer atau pembayaran
sungguhan.

## 5. Alur Proses Sistem

``` text
Mulai
  |
  v
Pengguna registrasi / login
  |
  v
Membuka katalog produk
  |
  v
Memilih produk dan jumlah
  |
  v
Validasi stok
  |---- stok tidak cukup ---> Tampilkan pesan kesalahan
  |
  v
Produk masuk keranjang
  |
  v
Pengguna memeriksa keranjang
  |
  v
Checkout dan mengisi data penerima
  |
  v
Validasi ulang stok dalam transaksi database
  |---- gagal ---> Batalkan transaksi dan tampilkan pesan
  |
  v
Buat pesanan dan detail pesanan
  |
  v
Kurangi stok dan kosongkan keranjang
  |
  v
Tampilkan detail pesanan
  |
  v
Simulasi pembayaran
  |
  v
Status menjadi "sudah dibayar"
  |
  v
Selesai
```

## 6. Struktur Basis Data

### 6.1 Tabel `users`

Menyimpan identitas dan autentikasi pengguna.

  Kolom                        Keterangan
  ---------------------------- --------------------------------------
  `id`                         Primary key
  `name`                       Nama pengguna
  `username`                   Username unik
  `email`                      Email unik
  `email_verified_at`          Waktu verifikasi email
  `password`                   Password yang telah di-hash
  `role`                       Peran pengguna (`admin` atau `user`)
  `remember_token`             Token untuk fitur remember me
  `created_at`, `updated_at`   Waktu pencatatan

### 6.2 Tabel `products`

Menyimpan informasi parfum.

  Kolom                        Keterangan
  ---------------------------- ---------------------------
  `id`                         Primary key
  `image`                      Nama file atau URL gambar
  `description`                Nama dan deskripsi produk
  `price`                      Harga produk
  `stock`                      Jumlah stok
  `created_at`, `updated_at`   Waktu pencatatan

### 6.3 Tabel `carts`

Menyimpan produk yang dipilih pengguna sebelum checkout.

  Kolom                        Keterangan
  ---------------------------- ---------------------------
  `id`                         Primary key
  `user_id`                    Foreign key ke `users`
  `product_id`                 Foreign key ke `products`
  `quantity`                   Jumlah produk
  `created_at`, `updated_at`   Waktu pencatatan

Kombinasi `user_id` dan `product_id` memiliki constraint unik. Foreign
key keranjang menggunakan cascade delete.

### 6.4 Tabel `orders`

Menyimpan informasi utama transaksi.

  Kolom                        Keterangan
  ---------------------------- -----------------------------
  `id`                         Primary key
  `user_id`                    Foreign key ke `users`
  `kode`                       Kode pesanan unik
  `total`                      Total pembayaran
  `status`                     Status pesanan/pembayaran
  `nama_penerima`              Nama penerima
  `no_telepon`                 Nomor telepon penerima
  `alamat`                     Alamat pengiriman
  `catatan`                    Catatan tambahan, opsional
  `metode_pembayaran`          Metode pembayaran, opsional
  `paid_at`                    Waktu pembayaran, opsional
  `created_at`, `updated_at`   Waktu pencatatan

Pada migrasi awal status dibuat sebagai enum `pending`, `diproses`,
`selesai`, dan `dibatalkan`. Migrasi lanjutan mengubah kolom status
menjadi string agar dapat menyimpan nilai status pembayaran
`sudah dibayar`.

### 6.5 Tabel `order_items`

Menyimpan rincian barang dalam suatu pesanan.

  Kolom                        Keterangan
  ---------------------------- -------------------------------------
  `id`                         Primary key
  `order_id`                   Foreign key ke `orders`
  `product_id`                 Foreign key ke `products`, nullable
  `nama_produk`                Nama produk pada saat transaksi
  `harga`                      Harga produk pada saat transaksi
  `quantity`                   Jumlah yang dibeli
  `subtotal`                   Harga dikalikan jumlah
  `created_at`, `updated_at`   Waktu pencatatan

Kolom nama dan harga disimpan sebagai snapshot transaksi. Dengan
demikian, rincian pesanan tetap memiliki informasi produk meskipun
informasi produk pada katalog berubah. Jika produk dihapus, `product_id`
pada detail pesanan dapat menjadi `NULL`.

### 6.6 Relasi Antar Tabel

-   `users` memiliki banyak `carts`.
-   `users` memiliki banyak `orders`.
-   `products` memiliki banyak `carts`.
-   `products` memiliki banyak `order_items`.
-   `orders` memiliki banyak `order_items`.
-   `carts` dimiliki oleh satu `user` dan mengacu pada satu `product`.
-   `order_items` dimiliki oleh satu `order` dan dapat mengacu pada satu
    `product`.

## 7. Struktur Kode dan Tanggung Jawab

### Controller

  -----------------------------------------------------------------------
  Controller                          Tanggung jawab
  ----------------------------------- -----------------------------------
  `KatalogController`                 Menampilkan katalog dan menambahkan
                                      produk langsung menuju checkout

  `CartController`                    Menampilkan, menambah, mengubah,
                                      dan menghapus isi keranjang

  `CheckoutController`                Menampilkan checkout dan membuat
                                      transaksi

  `OrderController`                   Menampilkan daftar/detail pesanan
                                      dan simulasi pembayaran

  `ProfileController`                 Mengubah profil dan menghapus akun

  `AuthenticatedSessionController`    Login dan logout

  `RegisteredUserController`          Registrasi pengguna

  Controller autentikasi lainnya      Verifikasi email, reset, dan
                                      konfirmasi password
  -----------------------------------------------------------------------

### Model

  -----------------------------------------------------------------------
  Model                               Tanggung jawab
  ----------------------------------- -----------------------------------
  `User`                              Data pengguna dan relasi
                                      keranjang/pesanan

  `Product`                           Data produk, relasi, serta accessor
                                      nama, deskripsi, dan gambar

  `Cart`                              Data keranjang, relasi
                                      produk/pengguna, dan perhitungan
                                      subtotal

  `Order`                             Data pesanan dan relasi detail
                                      pesanan

  `OrderItem`                         Rincian barang dalam pesanan
  -----------------------------------------------------------------------

### Middleware dan Request

-   `IsAdmin` memeriksa apakah pengguna telah login dan memiliki role
    `admin`. Jika tidak, akses ditolak dengan HTTP 403.
-   `LoginRequest` memvalidasi kredensial dan membatasi percobaan login.
-   `ProfileUpdateRequest` memvalidasi data profil.

## 8. Rute Aplikasi

Rute utama yang didefinisikan pada `routes/web.php`:

  HTTP     URL                        Fungsi
  -------- -------------------------- --------------------------------------------
  GET      `/`                        Halaman awal, memerlukan login
  GET      `/dashboard`               Dashboard, memerlukan login dan verifikasi
  GET      `/katalog`                 Menampilkan katalog
  POST     `/payment/{product}`       Menambahkan produk dan menuju checkout
  GET      `/profile`                 Form profil
  PATCH    `/profile`                 Memperbarui profil
  DELETE   `/profile`                 Menghapus akun
  GET      `/keranjang`               Menampilkan keranjang
  POST     `/keranjang`               Menambahkan produk ke keranjang
  PATCH    `/keranjang/{cart}`        Mengubah jumlah produk
  DELETE   `/keranjang/{cart}`        Menghapus item keranjang
  GET      `/checkout`                Menampilkan halaman checkout
  POST     `/checkout`                Membuat pesanan
  GET      `/pesanan`                 Daftar pesanan
  GET      `/pesanan/{order}`         Detail pesanan
  POST     `/pesanan/{order}/bayar`   Simulasi pembayaran

Rute autentikasi tambahan didefinisikan pada `routes/auth.php`.

## 9. Validasi dan Keamanan

Beberapa pemeriksaan yang diterapkan: - Username dan email harus unik
saat registrasi. - Email harus memiliki format email yang valid. -
Password harus memenuhi aturan Laravel dan konfirmasi password. - Jumlah
produk minimal satu. - Produk yang ditambahkan harus terdaftar pada
tabel produk. - Jumlah produk tidak boleh melebihi stok. - Data penerima
wajib diisi pada checkout. - Metode pembayaran dibatasi pada pilihan
yang ditentukan. - Pengguna tidak dapat mengubah atau menghapus item
keranjang milik pengguna lain. - Pengguna tidak dapat membuka atau
membayar pesanan milik pengguna lain. - Password disimpan menggunakan
hashing. - Proses checkout menggunakan database transaction dan row
locking untuk mengurangi risiko konflik stok.

## 10. Panduan Instalasi

1.  Siapkan PHP, Composer, dan database yang didukung.
2.  Masuk ke direktori proyek.
3.  Jalankan `composer install`.
4.  Salin `.env.example` menjadi `.env`.
5.  Sesuaikan koneksi database pada `.env`.
6.  Jalankan `php artisan key:generate`.
7.  Pastikan database sudah dibuat atau file SQLite tersedia.
8.  Jalankan `php artisan migrate`.
9.  Jalankan `php artisan db:seed` untuk memasukkan data awal.
10. Jika konfigurasi frontend proyek menggunakan Vite, jalankan
    `npm install` dan `npm run build`.
11. Jalankan `php artisan serve`.
12. Buka alamat lokal yang diberikan oleh Laravel.

Perintah `php artisan migrate:fresh --seed` dapat digunakan untuk
membangun ulang database pengembangan, tetapi akan menghapus data
sebelumnya.

## 11. Pengujian Fungsional yang Disarankan

  -----------------------------------------------------------------------
  No.                     Skenario                Hasil yang diharapkan
  ----------------------- ----------------------- -----------------------
  1                       Registrasi dengan data  Akun berhasil dibuat
                          valid                   

  2                       Registrasi dengan       Validasi menolak data
                          username/email yang     
                          sudah digunakan         

  3                       Login dengan kredensial Pengguna masuk
                          benar                   

  4                       Login dengan kredensial Pesan kesalahan
                          salah                   ditampilkan

  5                       Menambahkan produk      Produk masuk keranjang
                          dengan jumlah tersedia  

  6                       Menambahkan produk      Sistem menolak dan
                          melebihi stok           menampilkan informasi
                                                  stok

  7                       Mengubah jumlah         Jumlah dan subtotal
                          keranjang ke jumlah     diperbarui
                          valid                   

  8                       Menghapus produk dari   Item terhapus
                          keranjang               

  9                       Checkout dengan         Pengguna diarahkan
                          keranjang kosong        kembali ke keranjang

  10                      Checkout dengan stok    Pesanan dan detail
                          cukup                   pesanan dibuat

  11                      Checkout dengan stok    Transaksi dibatalkan
                          tidak cukup             dan pesan kesalahan
                                                  ditampilkan

  12                      Membuka pesanan milik   Akses ditolak
                          pengguna lain           

  13                      Membayar pesanan        Status menjadi
                          berstatus `pending`     `sudah dibayar`

  14                      Membayar pesanan yang   Sistem memberi
                          sudah dibayar           informasi bahwa pesanan
                                                  sudah dibayar
  -----------------------------------------------------------------------

Tabel tersebut merupakan skenario pengujian yang disarankan, bukan klaim
bahwa seluruh pengujian telah dijalankan.

## 12. Batasan Sistem dan Catatan Pengembangan

1.  Pembayaran masih berupa simulasi perubahan status. Belum ada koneksi
    ke payment gateway.
2.  Kode yang ditinjau belum menunjukkan fitur administrasi katalog
    seperti tambah, edit, atau hapus produk melalui halaman admin.
3.  Middleware `IsAdmin` tersedia, tetapi tidak tampak diterapkan pada
    rute utama yang disertakan.
4.  `User` model yang ditinjau tidak memasukkan `role` ke daftar
    `$fillable`; penetapan role perlu ditangani secara eksplisit dan
    aman apabila fitur admin dikembangkan.
5.  Status pesanan awal dibuat `pending`, sedangkan pembayaran mengubah
    status menjadi `sudah dibayar`. Status proses seperti `diproses`,
    `selesai`, dan `dibatalkan` tersedia pada skema awal, tetapi alur
    perubahan status tersebut tidak ditunjukkan oleh controller yang
    ditinjau.
6.  Pengaturan versi runtime dan dependency harus diperiksa pada
    `composer.json` dan `package.json` sebelum deployment.

## 13. Kesimpulan

Aplikasi Warner & Spencer mengimplementasikan alur dasar toko parfum
daring, mulai dari autentikasi pengguna, katalog, keranjang, checkout,
penyimpanan pesanan, pengelolaan stok, hingga simulasi pembayaran.
Pemisahan tabel transaksi dan rincian transaksi serta penggunaan
validasi dan database transaction membantu menjaga konsistensi data.
Pengembangan berikutnya dapat difokuskan pada integrasi payment gateway,
halaman administrasi produk, pengelolaan status pesanan, dan pengujian
otomatis.
