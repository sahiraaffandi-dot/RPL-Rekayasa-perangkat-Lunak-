<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$products = $pdo->query("SELECT * FROM produk WHERE aktif=1 ORDER BY id ASC LIMIT 4")->fetchAll();
$pageTitle = 'Beranda';
require __DIR__ . '/includes/header.php';
?>
<section class="hero-section container">
  <div class="hero-copy">
    <h1>Frozen Food Praktis untuk <em>Setiap Momen</em></h1>
    <p>Cita rasa homemade istimewa, diproses secara higienis dan dikemas dengan baik. Pilihan praktis untuk keluarga tercinta.</p>
    <div class="hero-actions"><a class="btn btn-primary" href="<?= url('katalog.php') ?>">Lihat Katalog Produk</a><a class="btn btn-soft" href="#alur">Cara Pre-Order</a></div>
    <div class="trust-row">
      <div><b>100% Halal</b><small>Bahan pilihan</small></div>
      <div><b>Homemade</b><small>Dibuat hangat</small></div>
      <div><b>Tanpa pengawet</b><small>Alami & aman</small></div>
    </div>
  </div>
  <div class="hero-visual"><img src="<?= url('assets/images/risol-mayo.jpg') ?>" alt="Risol mayo homemade HiraKitchen">
    <div class="hero-sticker">❄ Beku Segar -18°C<br><small>Kemasan vacuum rapat</small></div>
    <div class="hero-caption"><span>FAVORIT</span><b>Risol Mayo Smoke Beef</b><small>Homemade fresh batch</small></div>
  </div>
  <div class="batch-strip"><span class="batch-icon"><i class="fa-solid fa-calendar"></i></span>
    <div><b>PRE-ORDER BATCH MINGGU INI</b><span>Jadwal pengiriman dan ketersediaan dapat dilihat saat checkout.</span></div><a href="<?= url('katalog.php') ?>">Pilih Menu</a>
  </div>
</section>
<section class="section container">
  <div class="section-heading">
    <div><span class="eyebrow">PILIHAN MENU PRAKTIS</span>
      <h2>Kategori Makanan Beku</h2>
    </div>
    <p>Pilih kategori sajian favorit keluarga Anda, siap dipanaskan dengan cara digoreng atau dikukus.</p>
  </div>
  <div class="category-grid">
    <a href="<?= url('katalog.php?kategori=' . urlencode('Pastel & Risol')) ?>"><span><i class="fa-solid fa-hotdog"></i></span><b>Pastel & Risol</b><small>Kulit crispy & lumer</small></a>
    <a href="<?= url('katalog.php?kategori=' . urlencode('Dimsum & Siomay')) ?>"><span><i class="fa-solid fa-fire"></i></span><b>Dimsum & Siomay</b><small>Ayam dan udang</small></a>
    <a href="<?= url('katalog.php?kategori=' . urlencode('Lauk Siap Goreng')) ?>"><span><i class="fa-solid fa-drumstick-bite"></i></span><b>Lauk Siap Goreng</b><small>Bumbu meresap</small></a>
    <a href="<?= url('katalog.php?kategori=' . urlencode('Snack & Keju')) ?>"><span><i class="fa-solid fa-cheese"></i></span><b>Snack & Keju</b><small>Bitterballen lumer</small></a>
    <a href="<?= url('katalog.php') ?>"><span><i class="fa-solid fa-gift"></i></span><b>Paket Hemat</b><small>Pilihan komplit</small></a>
  </div>
</section>
<section class="section container">
  <div class="section-heading">
    <div><span class="eyebrow">PALING DIMINATI</span>
      <h2>Produk Unggulan HiraKitchen</h2>
    </div>
    <div class="legend"><span>● Ready Stock</span><span>● Pre-Order Fresh</span></div>
  </div>
  <div class="product-grid"><?php foreach ($products as $product) require __DIR__ . '/includes/product-card.php'; ?></div>
  <div class="center-action"><a class="btn btn-soft" href="<?= url('katalog.php') ?>">Buka Katalog Lengkap</a></div>
</section>
<section class="process-section" id="alur">
  <div class="container"><span class="eyebrow">ANTI RIBET</span>
    <h2>Alur Pemesanan Mudah & Cepat</h2>
    <p class="section-subtitle">Tanpa perlu registrasi akun. Pesanan Anda langsung tersimpan di sistem dan dapat dipantau melalui nomor pesanan.</p>
    <div class="process-grid">
      <article><b>01</b>
        <h3>Pilih Frozen Food Favorit</h3>
        <p>Jelajahi menu ready stock atau pre-order, lalu tambahkan produk ke keranjang.</p>
      </article>
      <article><b>02</b>
        <h3>Isi Data & Jadwal Kirim</h3>
        <p>Lengkapi nama, nomor WhatsApp, alamat, dan pilihan jadwal pengiriman.</p>
      </article>
      <article><b>03</b>
        <h3>Pemilik Memproses Pesanan</h3>
        <p>Pesanan masuk ke dashboard pemilik untuk diperiksa, disetujui, dan diproses.</p>
      </article>
    </div>
  </div>
</section>
<section class="section container">
  <div class="section-heading">
    <div><span class="eyebrow">CERITA PELANGGAN</span>
      <h2>Apa Kata Keluarga HiraKitchen</h2>
    </div><strong class="rating">★★★★★ <small>4.9 / 5.0</small></strong>
  </div>
  <div class="review-grid">
    <blockquote>“Risol Mayo-nya enak dan kulitnya renyah. Cocok buat stok camilan di rumah.”<b>Avrilia Nurul Qulbi.</b><small>Pelanggan HiraKitchen</small></blockquote>
    <blockquote>“Dimsumnya terasa padat dan saus mentainya gurih. Pasti pesan lagi.”<b>Andi Muhammad</b><small>Pelanggan HiraKitchen</small></blockquote>
    <blockquote>“Pesanannya rapi dan masih beku saat sampai. Praktis banget.”<b>Sahira Wati Affandi</b><small>Pelanggan HiraKitchen</small></blockquote>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>