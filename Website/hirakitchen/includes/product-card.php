<article class="product-card">
  <a class="product-photo" href="<?= url('detail.php?id=' . (int)$product['id']) ?>"><img src="<?= url('assets/images/' . e($product['gambar'])) ?>" alt="<?= e($product['nama']) ?>"><span class="stock-pill <?= $product['status_stok'] === 'pre_order' ? 'preorder' : '' ?>"><?= $product['status_stok'] === 'pre_order' ? 'Pre-Order Batch' : 'Ready Stock' ?></span></a>
  <div class="product-info"><a href="<?= url('detail.php?id=' . (int)$product['id']) ?>" class="product-name"><?= e($product['nama']) ?></a>
    <p><?= e(mb_strimwidth($product['deskripsi'] ?? '', 0, 88, '…')) ?></p>
    <div class="product-bottom">
      <div><small>Harga Pack</small><strong><?= rupiah($product['harga']) ?></strong></div><a class="add-mini" href="<?= url('detail.php?id=' . (int)$product['id']) ?>" aria-label="Lihat produk">+</a>
    </div>
  </div>
</article>