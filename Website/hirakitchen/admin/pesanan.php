<?php
require_once __DIR__ . '/../includes/functions.php';
require_owner();
$pdo = db();
$filter = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');
$selected = (int)($_GET['id'] ?? 0);
$where = [];
$params = [];
if ($filter !== '' && in_array($filter, ['menunggu_konfirmasi', 'disetujui', 'ditolak', 'diproses', 'selesai', 'dibatalkan'], true)) {
    $where[] = 'p.status=?';
    $params[] = $filter;
}
if ($search !== '') {
    $where[] = '(p.nomor_pesanan LIKE ? OR p.nama_pelanggan LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql = "SELECT p.*,t.status AS status_transaksi FROM pesanan p LEFT JOIN transaksi t ON t.pesanan_id=p.id" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
if (!$selected && $orders) $selected = (int)$orders[0]['id'];
$detailOrder = null;
$detailItems = [];
$detailTrx = null;
if ($selected) {
    $s = $pdo->prepare('SELECT p.*,t.status AS status_transaksi,t.bank,t.nomor_transaksi,t.bukti_transfer FROM pesanan p LEFT JOIN transaksi t ON t.pesanan_id=p.id WHERE p.id=?');
    $s->execute([$selected]);
    $detailOrder = $s->fetch();
    if ($detailOrder) {
        $d = $pdo->prepare('SELECT * FROM detail_pesanan WHERE pesanan_id=?');
        $d->execute([$selected]);
        $detailItems = $d->fetchAll();
        $t = $pdo->prepare('SELECT * FROM transaksi WHERE pesanan_id=?');
        $t->execute([$selected]);
        $detailTrx = $t->fetch();
    }
}
$counts = $pdo->query("SELECT status,COUNT(*) jumlah FROM pesanan GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$pageTitle = 'Pesanan Pelanggan';
$activeAdmin = 'orders';
require __DIR__ . '/header.php';
?>
<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">OPERASIONAL PESANAN</span>
            <h1>Manajemen Pesanan Pelanggan</h1>
            <p>Kelola dan tentukan status persetujuan pesanan pelanggan langsung dari dashboard.</p>
        </div>
        <div class="capacity-chip"><b><?= (int)($counts['menunggu_konfirmasi'] ?? 0) ?></b><small>Menunggu konfirmasi</small></div>
    </div>
    <div class="status-tabs"><a class="<?= $filter === '' ? 'active' : '' ?>" href="<?= url('admin/pesanan.php') ?>">Semua Pesanan</a><?php foreach (['menunggu_konfirmasi' => 'Menunggu', 'disetujui' => 'Disetujui', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $key => $label): ?><a class="<?= $filter === $key ? 'active' : '' ?>" href="<?= url('admin/pesanan.php?status=' . $key) ?>"><?= $label ?> <small><?= (int)($counts[$key] ?? 0) ?></small></a><?php endforeach; ?></div>
    <form class="admin-search" method="get"><input name="q" value="<?= e($search) ?>" placeholder="Cari nomor pesanan atau nama pelanggan..."><button class="btn btn-primary">Cari</button></form>
    <div class="orders-workspace">
        <section class="order-queue">
            <div class="panel-heading">
                <h2>Daftar Antrean Masuk</h2><small><?= count($orders) ?> pesanan</small>
            </div><?php foreach ($orders as $o): ?><a class="queue-card <?= $selected === $o['id'] ? 'selected' : '' ?>" href="<?= url('admin/pesanan.php?id=' . $o['id'] . ($filter ? '&status=' . $filter : '') . ($search ? '&q=' . urlencode($search) : '')) ?>">
                    <div><b><?= e($o['nomor_pesanan']) ?></b><span class="status-badge status-<?= e($o['status']) ?>"><?= e(order_status_label($o['status'])) ?></span></div><strong><?= e($o['nama_pelanggan']) ?></strong>
                    <div><small><?= date('d M Y · H:i', strtotime($o['created_at'])) ?></small><b><?= rupiah($o['total']) ?></b></div>
                </a><?php endforeach; ?><?php if (!$orders): ?><div class="table-empty">Belum ada pesanan pada kategori ini.</div><?php endif; ?>
        </section>
        <section class="order-detail-panel"><?php if ($detailOrder): ?><div class="panel-heading">
                    <div><span class="eyebrow">DETAIL PESANAN</span>
                        <h2><?= e($detailOrder['nomor_pesanan']) ?></h2>
                    </div><span class="status-badge status-<?= e($detailOrder['status']) ?>"><?= e(order_status_label($detailOrder['status'])) ?></span>
                </div>
                <div class="detail-customer-grid">
                    <div><small>PELANGGAN</small><b><?= e($detailOrder['nama_pelanggan']) ?></b><span><?= e($detailOrder['no_whatsapp']) ?></span></div>
                    <div><small>ALAMAT PENGIRIMAN</small><b><?= e($detailOrder['kota']) ?></b><span><?= nl2br(e($detailOrder['alamat'])) ?></span></div>
                </div>
                <h3>Produk yang Dipesan</h3><?php foreach ($detailItems as $it): ?><div class="order-product-row">
                        <div><b><?= e($it['nama_produk']) ?></b><small><?= (int)$it['jumlah'] ?> pack × <?= rupiah($it['harga']) ?></small></div><strong><?= rupiah($it['subtotal']) ?></strong>
                    </div><?php endforeach; ?><div class="summary-line"><span>Subtotal</span><b><?= rupiah($detailOrder['subtotal']) ?></b></div>
                <div class="summary-line"><span>Ongkos kirim</span><b><?= rupiah($detailOrder['ongkir']) ?></b></div>
                <div class="summary-total"><span>Total Pesanan</span><strong><?= rupiah($detailOrder['total']) ?></strong></div>
                <div class="customer-note"><b>Catatan Pelanggan</b>
                    <p><?= $detailOrder['catatan'] ? nl2br(e($detailOrder['catatan'])) : 'Tidak ada catatan khusus.' ?></p><small>Metode pembayaran: Transfer manual <?= strtoupper($detailOrder['metode_pembayaran']) ?></small>
                </div>
                <?php if ($detailOrder['status'] === 'menunggu_konfirmasi'): ?><form method="post" action="<?= url('admin/aksi.php') ?>" class="admin-actions"><?= csrf_field() ?><input type="hidden" name="pesanan_id" value="<?= (int)$detailOrder['id'] ?>"><button class="btn btn-primary" name="action" value="approve_order">Setujui Pesanan</button><button class="btn btn-danger" name="action" value="reject_order" data-confirm="Tolak pesanan ini?">Tolak Pesanan</button></form><?php elseif ($detailOrder['status'] === 'diproses'): ?><form method="post" action="<?= url('admin/aksi.php') ?>" class="admin-actions"><?= csrf_field() ?><input type="hidden" name="pesanan_id" value="<?= (int)$detailOrder['id'] ?>"><button class="btn btn-primary" name="action" value="complete_order">Tandai Pesanan Selesai</button></form><?php endif; ?><?php else: ?><div class="empty-state">
                        <h3>Pilih pesanan</h3>
                        <p>Pilih salah satu pesanan di sebelah kiri untuk melihat detailnya.</p>
                    </div><?php endif; ?>
        </section>
    </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>