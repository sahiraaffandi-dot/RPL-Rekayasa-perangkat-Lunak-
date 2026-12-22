<?php
require_once __DIR__ . '/../includes/functions.php';
require_owner();
$pdo = db();
$received = (float)$pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM transaksi WHERE status='lunas' AND MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())")->fetchColumn();
$waiting = (float)$pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM transaksi WHERE status='menunggu_verifikasi'")->fetchColumn();
$refund = (float)$pdo->query("SELECT COALESCE(SUM(jumlah_refund),0) FROM transaksi WHERE status_refund='selesai'")->fetchColumn();
$search = trim($_GET['q'] ?? '');
$filter = $_GET['status'] ?? '';
$bankFilter = $_GET['bank'] ?? '';
$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(p.nomor_pesanan LIKE ? OR t.nomor_transaksi LIKE ? OR p.nama_pelanggan LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($filter !== '' && in_array($filter, ['menunggu_verifikasi', 'lunas', 'menunggu_pembayaran', 'refund_selesai', 'dibatalkan'], true)) {
    $where[] = 't.status=?';
    $params[] = $filter;
}
if ($bankFilter !== '' && in_array($bankFilter, ['bca', 'mandiri'], true)) {
    $where[] = 't.bank=?';
    $params[] = $bankFilter;
}
$sql = "SELECT t.*,p.nomor_pesanan,p.nama_pelanggan,p.no_whatsapp,p.created_at AS tanggal_pesanan FROM transaksi t JOIN pesanan p ON p.id=t.pesanan_id" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY t.created_at DESC LIMIT 50";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$pageTitle = 'Transaksi & Pembayaran';
$activeAdmin = 'transactions';
require __DIR__ . '/header.php';
?>
<div class="admin-content">
    <div class="admin-page-heading">
        <div><span class="eyebrow">BUKU KAS & REKONSILIASI</span>
            <h1>Riwayat Transaksi & Pembayaran</h1>
            <p>Kelola pembayaran transfer manual, verifikasi bukti, dan konfirmasi pengembalian dana.</p>
        </div>
    </div>
    <div class="metric-grid three-metrics">
        <article class="metric-card"><span>Total Penerimaan Bulan Ini</span><strong><?= rupiah($received) ?></strong><small>Transaksi lunas terverifikasi</small></article>
        <article class="metric-card"><span>Menunggu Verifikasi Transfer</span><strong><?= rupiah($waiting) ?></strong><small>Bukti transfer pelanggan</small></article>
        <article class="metric-card metric-danger"><span>Total Refund / Pengembalian</span><strong><?= rupiah($refund) ?></strong><small>Pengembalian dana tercatat</small></article>
    </div>
    <form class="admin-search transaction-filter" method="get"><input name="q" value="<?= e($search) ?>" placeholder="Cari pelanggan / nomor transaksi / pesanan..."><select name="status">
            <option value="">Semua Status</option><?php foreach (['menunggu_verifikasi' => 'Menunggu Verifikasi', 'lunas' => 'Lunas', 'menunggu_pembayaran' => 'Menunggu Pembayaran', 'refund_selesai' => 'Refund Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $v): ?><option value="<?= e($k) ?>" <?= $filter === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
        </select><select name="bank">
            <option value="">Semua Bank</option>
            <option value="bca" <?= $bankFilter === 'bca' ? 'selected' : '' ?>>BCA</option>
            <option value="mandiri" <?= $bankFilter === 'mandiri' ? 'selected' : '' ?>>Mandiri</option>
        </select><button class="btn btn-primary">Filter</button></form>
    <section class="admin-panel transactions-panel">
        <div class="panel-heading">
            <div>
                <h2>Daftar Transaksi Masuk</h2>
                <p>Menampilkan maksimal 50 transaksi terbaru.</p>
            </div><span class="status-badge status-menunggu_verifikasi"><?= count(array_filter($rows, fn($r) => $r['status'] === 'menunggu_verifikasi')) ?> perlu verifikasi</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi / Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($rows as $r): ?><tr>
                            <td><b><?= e($r['nomor_transaksi']) ?></b><small><?= e($r['nomor_pesanan']) ?></small></td>
                            <td><?= e($r['nama_pelanggan']) ?><small><?= e($r['no_whatsapp']) ?></small></td>
                            <td>Transfer <?= strtoupper($r['bank']) ?><small>Manual</small></td>
                            <td><b><?= rupiah($r['jumlah']) ?></b><?php if ($r['jumlah_refund']): ?><small>Refund: <?= rupiah($r['jumlah_refund']) ?></small><?php endif; ?></td>
                            <td><span class="status-badge status-<?= e($r['status']) ?>"><?= e(payment_status_label($r['status'])) ?></span></td>
                            <td class="transaction-actions">
                                <?php if ($r['status'] === 'menunggu_verifikasi'): ?><?php if ($r['bukti_transfer']): ?><a class="table-action" target="_blank" style="margin-right: 12px;" href="<?= url($r['bukti_transfer']) ?>">Lihat Bukti</a><?php endif; ?><form method="post" action="<?= url('admin/aksi.php') ?>"><?= csrf_field() ?><input type="hidden" name="transaksi_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-small btn-primary" name="action" value="verify_payment">Verifikasi</button></form>
                        <?php elseif ($r['status'] === 'lunas'): ?><details class="refund-details">
                                <summary>Konfirmasi Refund</summary>
                                <form method="post" enctype="multipart/form-data" action="<?= url('admin/aksi.php') ?>"><?= csrf_field() ?><input type="hidden" name="transaksi_id" value="<?= (int)$r['id'] ?>"><label>Nominal refund<input type="number" name="jumlah_refund" min="1" max="<?= (float)$r['jumlah'] ?>" value="<?= (float)$r['jumlah'] ?>" required></label><label>Catatan<input name="catatan_refund" placeholder="Alasan pengembalian"></label><label>Bukti transfer balik (opsional)<input type="file" name="bukti_refund" accept="image/jpeg,image/png,application/pdf"></label><button class="btn btn-small btn-danger" name="action" value="confirm_refund" data-confirm="Konfirmasi pengembalian dana?">Konfirmasi Refund</button></form>
                            </details>
                        <?php elseif ($r['status'] === 'refund_selesai'): ?><span class="green-text">Refund tercatat</span><?php else: ?><span class="muted-note">—</span><?php endif; ?></td>
                        </tr><?php endforeach; ?><?php if (!$rows): ?><tr>
                            <td colspan="6" class="table-empty">Belum ada transaksi.</td>
                        </tr><?php endif; ?></tbody>
            </table>
        </div>
    </section>
</div>
<?php require __DIR__ . '/footer.php'; ?>