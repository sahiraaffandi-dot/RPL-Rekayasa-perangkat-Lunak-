<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['product_id'] ?? 0);
    if ($action === 'update' && $id > 0) {
        $qty = (int)($_POST['jumlah'] ?? 1);
        if ($qty <= 0) unset($_SESSION['cart'][$id]);
        else $_SESSION['cart'][$id] = min(99, $qty);
    } elseif ($action === 'remove' && $id > 0) {
        unset($_SESSION['cart'][$id]);
    }
    redirect('keranjang.php');
}
$items = cart_items($pdo);
$subtotal = cart_total($items);
$pageTitle = 'Keranjang Belanja';
require __DIR__ . '/includes/header.php';
?>
<section class="container page-intro compact-intro">
    <div class="title-line">
        <div>
            <h1>Keranjang Belanja Anda</h1>
            <p>Periksa kembali produk pilihan sebelum melanjutkan checkout.</p>
        </div><span class="count-pill"><?= cart_count() ?> item dipilih</span>
    </div>
</section>
<section class="container cart-layout"><?php if (!$items): ?><div class="empty-state cart-empty"><span><i class="fa-solid fa-cart-shopping"></i></span>
            <h2>Keranjang masih kosong</h2>
            <p>Yuk, pilih frozen food favorit kamu dari katalog HiraKitchen.</p><a class="btn btn-primary" href="<?= url('katalog.php') ?>">Lihat Katalog Produk</a>
        </div><?php else: ?><div class="cart-list"><?php foreach ($items as $item): ?><article class="cart-item"><a href="<?= url('detail.php?id=' . $item['id']) ?>"><img src="<?= url('assets/images/' . e($item['gambar'])) ?>" alt="<?= e($item['nama']) ?>"></a>
                    <div class="cart-item-info"><span class="eyebrow"><?= $item['status_stok'] === 'pre_order' ? 'PRE-ORDER BATCH' : 'READY STOCK' ?></span><a class="product-name" href="<?= url('detail.php?id=' . $item['id']) ?>"><?= e($item['nama']) ?></a><small><?= e($item['satuan']) ?></small><b><?= rupiah($item['harga']) ?></b></div>
                    <form method="post" class="cart-qty"><?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>"><button type="button" data-qty-minus>−</button><input type="number" name="jumlah" value="<?= (int)$item['jumlah'] ?>" min="1" max="99"><button type="button" data-qty-plus>+</button><button class="update-qty" type="submit">Update</button></form>
                    <div class="cart-subtotal"><b><?= rupiah($item['subtotal_item']) ?></b>
                        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>"><button class="link-danger" type="submit">Hapus</button></form>
                    </div>
                </article><?php endforeach; ?><div class="cold-note">
                <div><b>Penyimpanan & Pengiriman Higienis</b>
                    <p>Pesanan dikemas menggunakan kemasan yang membantu menjaga produk tetap beku selama perjalanan.</p>
                </div>
            </div><a class="text-link" href="<?= url('katalog.php') ?>">Tambah Produk Lain</a></div>
        <aside class="summary-card">
            <h2>Ringkasan Pesanan</h2>
            <div class="summary-line"><span>Subtotal Produk</span><b><?= rupiah($subtotal) ?></b></div>
            <div class="summary-line"><span>Kemasan dingin</span><b class="green-text">GRATIS</b></div>
            <div class="summary-line"><span>Estimasi ongkos kirim</span><small>Dihitung saat isi alamat</small></div>
            <div class="summary-total"><span>Total sementara</span><strong><?= rupiah($subtotal) ?></strong></div>
            <p class="muted-note">Belum termasuk ongkos kirim.</p><a class="btn btn-primary btn-wide" href="<?= url('checkout.php') ?>">Lanjut ke Checkout</a>
            <ul class="assurance-list">
                <li>✓ Pesan tanpa registrasi akun</li>
                <li>✓ Pesanan diproses melalui sistem</li>
                <li>✓ Status dapat dipantau dengan nomor pesanan</li>
            </ul>
        </aside><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>