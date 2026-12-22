# RPL-Rekayasa-perangkat-Lunak-
Sistem informasi pemesanan dan pre-order frozen food Berbasis web pada hiraKitchen

## Sistem Informasi Pemesanan dan Pre-Order Frozen Food Berbasis Web (HiraKitchen)

Aplikasi web (PHP + MySQL) untuk melihat katalog produk, mengelola keranjang belanja, mengisi form data pelanggan, dan melakukan pemesanan/pre-order frozen food serta menu siap santap HiraKitchen dengan konfirmasi ke WhatsApp admin (`085710674529`).

### Cara pasang (XAMPP, Windows)

1. Install XAMPP (disarankan PHP 8.x), lalu jalankan **Apache** dan **MySQL** di XAMPP Control Panel.


2. Salin folder proyek HiraKitchen ke `C:\xampp\htdocs\hirakitchen\`.
3. Buka `http://localhost/phpmyadmin` -> buat database baru bernama `hirakitchen_db` -> tab **Import** -> pilih file SQL skema (`database/hirakitchen_db.sql`) -> **Go**.


4. Sesuaikan kredensial host, username, password, dan nama database di `config/koneksi.php` (bawaan: `localhost`, `root`, kosong, `hirakitchen_db`).


5. Buka `http://localhost/hirakitchen/index.php` (atau domain HTTPS bila sudah dideploy).



### Alur pemakaian (Customer)

1. Buka halaman **Beranda** atau **Katalog Produk** untuk melihat daftar menu HiraKitchen (seperti Wonton Ayam Chili Oil, Cireng Ayam Suwir Chili Oil, Rice Bowl Ayam Katsu/Spicy BBQ, serta Mango Sago 250 ml).


2. Cek detail produk (foto, nama, deskripsi, harga, dan status ketersediaan), lalu pilih produk yang ingin dipesan.


3. Tambahkan ke **Keranjang**, atur jumlah (`+`/`-`) atau hapus item; sistem menghitung subtotal dan total otomatis (menolak checkout jika kosong).


4. Lengkapi **Form Data Pelanggan** (nama lengkap, nomor WhatsApp, alamat/metode ambil atau GoSend, serta catatan opsional) dengan validasi input wajib.


5. Periksa halaman **Checkout / Ringkasan Pesanan** (data pelanggan, daftar item, total harga, dan nomor pesanan unik otomatis), lalu konfirmasi untuk diarahkan ke WhatsApp admin (`085710674529`).



### Fitur

| Fitur | Keterangan | File / Modul (Rencana Implementasi) |
| --- | --- | --- |
| Beranda & Katalog | Daftar produk, foto, harga, deskripsi, status stok | `index.php`, `katalog.php`, `detail.php`

 |
| Keranjang Pemesanan | Tambah/kurang/hapus item, hitung subtotal & total, blokir kosong | `keranjang.php`, `assets/js/cart.js`

 |
| Form Data Pelanggan | Validasi nama, WhatsApp, alamat, catatan opsional | `checkout.php`

 |
| Checkout & Pre-Order | Ringkasan pesanan, nomor pesanan unik, redirect WhatsApp | `proses-order.php`, `konfirmasi.php`

 |
| Dashboard Pemilik | Pantau pesanan masuk & ubah status (perlu autentikasi) | `admin/index.php`

 |

### Catatan implementasi & koreksi SRS

* **Keamanan & validasi:** Gunakan *prepared statement* (anti SQL Injection), validasi sisi server, escape output dengan `htmlspecialchars` (anti XSS), serta HTTPS.


* **Keunikan nomor pesanan:** Generate nomor pesanan di transaksi database dengan pengecekan unik agar tidak terjadi *race condition*.


* **Konsistensi dokumen SRS:** Perbaiki typo (*Requirment*, *Constrains*, *oran FR*), hapus duplikasi bab `5.1–5.5`, samakan format kode `NFR-01` s.d. `NFR-17`, dan selaraskan alur *dashboard pemilik* dengan *redirect WhatsApp* serta status *TBD* pengelolaan produk.


* **Keandalan data:** Siapkan backup MySQL berkala dan transaksi database saat menyimpan pesanan.



### Pengaturan

`config/koneksi.php`: host, username, password, dan nama database (bawaan: `localhost`, `root`, kosong, `hirakitchen_db`).

### Struktur file

```text
hirakitchen/
├── index.php                  beranda
├── katalog.php                daftar produk frozen food & menu
├── detail.php                 detail produk
├── keranjang.php              keranjang pemesanan
├── checkout.php               form data pelanggan & ringkasan
├── proses-order.php           simpan order + generate nomor + link WA
├── konfirmasi.php             halaman konfirmasi pesanan
├── admin/
│   └── index.php              dashboard pemilik (terproteksi login)
├── config/
│   └── koneksi.php            koneksi database MySQL
├── database/
│   └── hirakitchen_db.sql     struktur tabel + data awal
└── assets/                    css, js, gambar produk

```

Tabel database: `products`, `orders`, `order_items` (dan `users`/`admins` jika dashboard pemilik diaktifkan).

### Kalau ada masalah

* **"Koneksi database gagal":** pastikan MySQL sudah Start di XAMPP, database sudah di-import, dan `config/koneksi.php` sesuai dengan konfigurasi MySQL.


* **"Cannot modify header information - headers already sent":** hapus spasi/baris kosong sebelum `<?php` atau aktifkan `output_buffering` di `php.ini`.
* **Total pesanan tidak berubah / checkout gagal:** pastikan keranjang tidak kosong (`FR-15`, `FR-29`) dan console browser tidak menampilkan error JavaScript.


* **Halaman kosong / error:** cek `C:\xampp\apache\logs\error.log`.
* **Gambar produk tidak muncul:** pastikan folder `assets/` ikut tersalin dan path file sesuai dengan data di database.
