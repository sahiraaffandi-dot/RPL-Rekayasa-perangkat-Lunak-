<?php
require_once __DIR__ . '/../includes/functions.php';
require_owner();
$pdo = db();
$total = (int)$pdo->query("SELECT COUNT(*) FROM pesanan WHERE DATE(created_at)=CURDATE()")->fetchColumn();
$pending = (int)$pdo->query("SELECT COUNT(*) FROM pesanan WHERE status='menunggu_konfirmasi'")->fetchColumn();
$paid = (float)$pdo->query("SELECT COALESCE(SUM(jumlah),0) FROM transaksi WHERE status='lunas' AND MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())")->fetchColumn();
$needVerify = (int)$pdo->query("SELECT COUNT(*) FROM transaksi WHERE status='menunggu_verifikasi'")->fetchColumn();
$recent = $pdo->query("SELECT p.*,t.status AS status_transaksi FROM pesanan p LEFT JOIN transaksi t ON t.pesanan_id=p.id ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
$pageTitle = 'Dashboard Pemilik';
$activeAdmin = 'dashboard';
require __DIR__ . '/header.php';
?>
<div class="admin-content">
    <section class="admin-welcome">
        <div>
            <h1>Selamat Datang Kembali!</h1>
            <p>Berikut ringkasan pesanan pelanggan dan transaksi HiraKitchen hari ini.</p>
        </div><a class="btn btn-primary" href="<?= url('admin/pesanan.php') ?>">Kelola Pesanan</a>
    </section>
    <div class="metric-grid">
        <article class="metric-card"><span>Total Pesanan Hari Ini</span><strong><?= $total ?></strong><small>Pesanan masuk</small></article>
        <article class="metric-card"><span>Perlu Disetujui</span><strong><?= $pending ?></strong><small>Menunggu konfirmasi</small></article>
        <article class="metric-card"><span>Transaksi Terverifikasi</span><strong><?= rupiah($paid) ?></strong><small>Bulan ini</small></article>
        <article class="metric-card"><span>Perlu Verifikasi</span><strong><?= $needVerify ?></strong><small>Bukti transfer masuk</small></article>
    </div>
    <div class="admin-dashboard-grid">
        <section class="admin-panel">
            <div class="panel-heading">
                <div>
                    <h2>Daftar Pesanan Terbaru</h2>
                    <p>Pesanan yang masuk melalui website HiraKitchen.</p>
                </div><a href="<?= url('admin/pesanan.php') ?>">Lihat Semua</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($recent as $r): ?><tr>
                                <td><b><?= e($r['nomor_pesanan']) ?></b><small><?= date('d M, H:i', strtotime($r['created_at'])) ?></small></td>
                                <td><?= e($r['nama_pelanggan']) ?></td>
                                <td><?= rupiah($r['total']) ?></td>
                                <td><span class="status-badge status-<?= e($r['status']) ?>"><?= e(order_status_label($r['status'])) ?></span></td>
                                <td><a class="table-action" href="<?= url('admin/pesanan.php?id=' . $r['id']) ?>">Detail</a></td>
                            </tr><?php endforeach; ?><?php if (!$recent): ?><tr>
                                <td colspan="5" class="table-empty">Belum ada pesanan.</td>
                            </tr><?php endif; ?></tbody>
                </table>
            </div>
        </section>
        <aside class="admin-panel admin-side-note"><span class="note-icon"><i class="fa-solid fa-utensils"></i></span>
            <h3>Aktivitas Dapur</h3>
            <p>Periksa pesanan baru secara berkala agar pelanggan segera mendapatkan kepastian.</p>
            <div class="quick-link"><b><?= $pending ?> pesanan</b><small>menunggu persetujuan</small><a href="<?= url('admin/pesanan.php?status=menunggu_konfirmasi') ?>">Periksa sekarang</a></div>
            <div class="quick-link"><b><?= $needVerify ?> transaksi</b><small>menunggu verifikasi transfer</small><a href="<?= url('admin/transaksi.php') ?>">Buka transaksi</a></div>
        </aside>
    </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>