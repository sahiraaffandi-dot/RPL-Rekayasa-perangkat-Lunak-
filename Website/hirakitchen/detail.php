<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM produk WHERE id=? AND aktif=1');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Produk tidak ditemukan';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container empty-state"><h2>Produk tidak ditemukan</h2><a class="btn btn-primary" href="' . url('katalog.php') . '">Kembali ke Katalog</a></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $qty = max(1, min(99, (int)($_POST['jumlah'] ?? 1)));
    $_SESSION['cart'][$id] = min(99, (int)($_SESSION['cart'][$id] ?? 0) + $qty);
    flash('success', 'Produk berhasil ditambahkan ke keranjang.');
    redirect('keranjang.php');
}
$related = $pdo->prepare('SELECT * FROM produk WHERE aktif=1 AND id<>? ORDER BY id LIMIT 3');
$related->execute([$id]);
$related = $related->fetchAll();
$pageTitle = $product['nama'];
require __DIR__ . '/includes/header.php';
?>
<div class="container breadcrumb"><a href="<?= url('index.php') ?>">Beranda</a> › <a href="<?= url('katalog.php') ?>">Katalog Produk</a> › <?= e($product['nama']) ?></div>
<section class="container detail-layout">
    <div class="detail-gallery">
        <div class="detail-main-photo"><img src="<?= url('assets/images/' . e($product['gambar'])) ?>" alt="<?= e($product['nama']) ?>"><span class="photo-tag">❄ Vakum Food Grade</span></div>
    </div>
    <div class="detail-info">
        <div class="product-flags"><span class="stock-pill <?= $product['status_stok'] === 'pre_order' ? 'preorder' : '' ?>"><?= $product['status_stok'] === 'pre_order' ? 'Pre-Order Batch' : 'Tersedia (Ready Stock)' ?></span><small>SKU: <?= e($product['sku']) ?></small></div>
        <h1><?= e($product['nama']) ?></h1>
        <div class="rating">★★★★★ <small>4.9 (Ulasan Pembeli)</small></div>
        <div class="price-panel"><strong><?= rupiah($product['harga']) ?></strong><span>/ <?= e($product['satuan']) ?></span></div>
        <h4>Deskripsi Produk</h4>
        <p><?= e($product['deskripsi']) ?></p>
        <form method="post" class="add-cart-form"><?= csrf_field() ?>
            <label>Jumlah Pack</label>
            <div class="qty-control">
                <button type="button" data-qty-minus>−</button>
                <input type="number" name="jumlah" value="1" min="1" max="99">
                <button type="button" data-qty-plus>+</button>
            </div>
            <div></div>
            <button class="btn btn-primary" type="submit">Tambahkan ke Keranjang</button><a class="btn btn-soft" href="<?= url('keranjang.php') ?>">Lihat Keranjang</a>
    </div>
    </form>
    </div>
</section>
<section class="container info-tabs">
    <div class="info-card">
        <h3>Komposisi Bahan</h3>
        <p>Menggunakan bahan pilihan yang diolah secara higienis dengan resep homemade HiraKitchen.</p>
    </div>
    <div class="info-card">
        <h3>Saran Pengolahan & Penyajian</h3>
        <p>Ikuti petunjuk penyajian pada kemasan. Pastikan produk tetap beku sebelum diolah.</p>
    </div>
    <div class="info-card">
        <h3>Petunjuk Penyimpanan</h3>
        <p>Simpan dalam freezer pada suhu -18°C agar kualitas produk tetap terjaga.</p>
    </div>
</section>
<section class="section container">
    <div class="section-heading">
        <div><span class="eyebrow">PILIHAN DAPUR LAINNYA</span>
            <h2>Produk Favorit Terkait</h2>
        </div><a href="<?= url('katalog.php') ?>">Lihat Semua Menu</a>
    </div>
    <div class="product-grid"><?php foreach ($related as $product) require __DIR__ . '/includes/product-card.php'; ?></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>