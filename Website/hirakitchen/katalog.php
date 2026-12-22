<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$search = trim($_GET['q'] ?? ''); $category = trim($_GET['kategori'] ?? '');
$sql = "SELECT * FROM produk WHERE aktif=1"; $params=[];
if ($search !== '') { $sql .= " AND (nama LIKE ? OR deskripsi LIKE ?)"; $params[]="%$search%"; $params[]="%$search%"; }
if ($category !== '') { $sql .= " AND kategori=?"; $params[]=$category; }
$sql .= " ORDER BY id ASC"; $stmt=$pdo->prepare($sql); $stmt->execute($params); $products=$stmt->fetchAll();
$pageTitle='Katalog Produk'; require __DIR__ . '/includes/header.php';
?>
<section class="page-intro container"><span class="eyebrow">PILIHAN DAPUR HIRAKITCHEN</span><h1>Katalog Produk</h1><p>Temukan frozen food homemade favorit untuk stok camilan dan hidangan keluarga.</p></section>
<section class="container catalog-layout"><aside class="filter-panel"><h3>Kategori</h3><a class="<?= $category===''?'selected':'' ?>" href="<?= url('katalog.php') ?>">Semua Produk</a><?php foreach(['Pastel & Risol','Dimsum & Siomay','Lauk Siap Goreng','Snack & Keju'] as $cat): ?><a class="<?= $category===$cat?'selected':'' ?>" href="<?= url('katalog.php?kategori='.urlencode($cat)) ?>"><?= e($cat) ?></a><?php endforeach; ?></aside><div class="catalog-content"><form class="search-bar" method="get"><input type="hidden" name="kategori" value="<?= e($category) ?>"><input name="q" value="<?= e($search) ?>" placeholder="Cari nama produk frozen food..."><button class="btn btn-primary">Cari Produk</button></form><div class="catalog-meta"><b><?= count($products) ?> produk ditemukan</b><span>Ready Stock & Pre-Order</span></div><div class="product-grid"><?php foreach($products as $product) require __DIR__ . '/includes/product-card.php'; ?></div><?php if(!$products): ?><div class="empty-state"><span>⌕</span><h3>Produk tidak ditemukan</h3><p>Coba kata kunci atau kategori yang berbeda.</p><a class="btn btn-soft" href="<?= url('katalog.php') ?>">Lihat Semua Produk</a></div><?php endif; ?></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
