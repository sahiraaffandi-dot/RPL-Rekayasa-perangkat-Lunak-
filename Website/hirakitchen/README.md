# HiraKitchen — PHP Native + MySQL

Website pemesanan frozen food berdasarkan desain UI/UX Figma yang dikirim. Website menggunakan PHP native, MySQL, HTML, CSS, dan JavaScript.

## Fitur

### Pelanggan
- Melihat beranda, katalog, dan detail produk.
- Menambah produk ke keranjang, mengubah jumlah, dan menghapus produk.
- Checkout tanpa membuat akun.
- Mengisi data pelanggan, alamat, jadwal pengiriman, dan pilihan transfer manual BCA/Mandiri.
- Mendapat nomor pesanan dan memantau status pesanan di halaman Status Pre-Order.
- Setelah pesanan disetujui pemilik, pelanggan dapat melihat instruksi transfer dan mengunggah bukti transfer.

### Pemilik
- Login pemilik.
- Melihat ringkasan pesanan dan transaksi di dashboard.
- Melihat detail pesanan, menyetujui, atau menolak pesanan.
- Menandai pesanan selesai.
- Memverifikasi bukti transfer dan mencatat pengembalian dana.

**Catatan alur:** checkout tidak dialihkan ke WhatsApp. Pesanan disimpan ke database dan dikelola dari dashboard pemilik. Transfer bersifat manual, bukan payment gateway. Nomor WhatsApp hanya disimpan sebagai data kontak pesanan.

## Persyaratan
- XAMPP (Apache + MySQL) atau web server PHP 8.0+ dan MySQL 5.7+/MariaDB.
- Ekstensi PHP PDO MySQL dan Fileinfo aktif.

## Instalasi di XAMPP

1. Ekstrak folder `HiraKitchen` ke `C:\xampp\htdocs\`.
2. Ganti nama folder menjadi `hirakitchen` (atau sesuaikan `BASE_URL` di `config/config.php`).
3. Jalankan Apache dan MySQL dari XAMPP Control Panel.
4. Buka `http://localhost/phpmyadmin`.
5. Pilih tab **Import**, pilih file `database/hirakitchen.sql`, lalu klik **Import**.
6. Pastikan pengaturan database di `config/config.php` sesuai. Default XAMPP: host `localhost`, database `hirakitchen`, user `root`, password kosong.
7. Buka `http://localhost/hirakitchen`.

## Login pemilik awal

- Email: `owner@hirakitchen.com`
- Password: `HiraKitchen123!`

Ganti password awal setelah berhasil masuk sebelum website digunakan secara nyata.

## Struktur utama

- `index.php`, `katalog.php`, `detail.php`, `keranjang.php`, `checkout.php`, `status-pesanan.php`
- `login.php`, `logout.php`
- `admin/` — dashboard, pengelolaan pesanan, transaksi, dan aksi pemilik
- `database/hirakitchen.sql` — struktur tabel dan data awal
- `assets/` — CSS, JavaScript, dan gambar produk

## Penyesuaian yang perlu dilakukan sebelum publikasi

- Ganti rekening contoh BCA/Mandiri di `status-pesanan.php` dengan rekening resmi pemilik.
- Ganti alamat dan nomor kontak di `includes/footer.php`.
- Ubah password pemilik awal.
- Atur HTTPS dan permission folder upload bukti transfer pada hosting.
