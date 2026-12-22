<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$orderNo = trim($_GET['no'] ?? $_POST['nomor_pesanan'] ?? ($_SESSION['last_order'] ?? ''));
$phone = trim($_POST['no_whatsapp'] ?? '');
$order = null;
$details = [];
$trx = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'lookup';
    $orderNo = trim($_POST['nomor_pesanan'] ?? '');
    $phone = trim($_POST['no_whatsapp'] ?? '');
    $q = $pdo->prepare('SELECT * FROM pesanan WHERE nomor_pesanan=? AND no_whatsapp=?');
    $q->execute([$orderNo, $phone]);
    $order = $q->fetch();
    if (!$order) $error = 'Nomor pesanan atau nomor WhatsApp tidak cocok.';
    elseif ($action === 'upload_proof') {
        $t = $pdo->prepare('SELECT * FROM transaksi WHERE pesanan_id=?');
        $t->execute([$order['id']]);
        $trx = $t->fetch();
        if (!$trx || $trx['status'] !== 'menunggu_pembayaran') $error = 'Bukti transfer hanya dapat diunggah setelah pesanan disetujui.';
        elseif (empty($_FILES['bukti']['tmp_name']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK) $error = 'Pilih file bukti transfer terlebih dahulu.';
        else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['bukti']['tmp_name']);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
            if (!isset($allowed[$mime]) || $_FILES['bukti']['size'] > 3 * 1024 * 1024) $error = 'File harus JPG, PNG, atau PDF dengan ukuran maksimal 3 MB.';
            else {
                $name = 'transfer_' . preg_replace('/[^A-Z0-9-]/i', '', $orderNo) . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
                $dest = __DIR__ . '/assets/uploads/proofs/' . $name;
                if (move_uploaded_file($_FILES['bukti']['tmp_name'], $dest)) {
                    $up = $pdo->prepare("UPDATE transaksi SET bukti_transfer=?,status='menunggu_verifikasi' WHERE pesanan_id=?");
                    $up->execute(['assets/uploads/proofs/' . $name, $order['id']]);
                    flash('success', 'Bukti transfer berhasil dikirim dan menunggu verifikasi pemilik.');
                    redirect('status-pesanan.php?no=' . urlencode($orderNo));
                } else $error = 'File gagal diunggah. Coba kembali.';
            }
        }
    }
}
if (!$order && $orderNo !== '' && $phone === '') {
    $q = $pdo->prepare('SELECT * FROM pesanan WHERE nomor_pesanan=?');
    $q->execute([$orderNo]);
    $candidate = $q->fetch();
    if ($candidate && $orderNo === ($_SESSION['last_order'] ?? '')) $order = $candidate;
}
if ($order) {
    $d = $pdo->prepare('SELECT * FROM detail_pesanan WHERE pesanan_id=?');
    $d->execute([$order['id']]);
    $details = $d->fetchAll();
    $t = $pdo->prepare('SELECT * FROM transaksi WHERE pesanan_id=?');
    $t->execute([$order['id']]);
    $trx = $t->fetch();
}
$pageTitle = 'Status Pesanan';
require __DIR__ . '/includes/header.php';
?>
<section class="container page-intro compact-intro"><span class="eyebrow">STATUS PESANAN</span>
    <h1>Cek Status Pesanan</h1>
    <p>Masukkan nomor pesanan dan nomor WhatsApp yang digunakan saat checkout.</p>
</section>
<section class="container status-search-card">
    <form method="post" class="status-search-form"><?= csrf_field() ?><input type="hidden" name="action" value="lookup"><label>Nomor Pesanan<input name="nomor_pesanan" required value="<?= e($orderNo) ?>" placeholder="Contoh: HK-261215-A1B2"></label><label>Nomor WhatsApp<input name="no_whatsapp" required value="<?= e($phone) ?>" placeholder="Nomor saat checkout"></label><button class="btn btn-primary">Cek Pesanan</button></form><?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
</section>
<?php if ($order): ?><section class="container order-status-card">
        <div class="order-status-head">
            <div><span class="eyebrow">NOMOR PESANAN UNIK</span>
                <h2><?= e($order['nomor_pesanan']) ?></h2><small>Dibuat <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></small>
            </div><span class="status-badge status-<?= e($order['status']) ?>"><?= e(order_status_label($order['status'])) ?></span>
        </div>
        <div class="status-message"><b><?= $order['status'] === 'menunggu_konfirmasi' ? 'Pesanan berhasil dibuat!' : e(order_status_label($order['status'])) ?></b>
            <p><?= $order['status'] === 'menunggu_konfirmasi' ? 'Pesanan sudah tersimpan dan sedang menunggu pemeriksaan pemilik HiraKitchen.' : ($order['status'] === 'ditolak' ? 'Mohon maaf, pesanan belum dapat kami proses. Silakan hubungi pemilik untuk informasi lebih lanjut.' : 'Status pesanan diperbarui oleh pemilik melalui sistem HiraKitchen.') ?></p>
        </div>
        <div class="order-details-grid">
            <div>
                <h3>Daftar Produk yang Dipesan</h3><?php foreach ($details as $d): ?><div class="order-product-row">
                        <div><b><?= e($d['nama_produk']) ?></b><small><?= (int)$d['jumlah'] ?> pack × <?= rupiah($d['harga']) ?></small></div><strong><?= rupiah($d['subtotal']) ?></strong>
                    </div><?php endforeach; ?><div class="summary-line"><span>Subtotal Produk</span><b><?= rupiah($order['subtotal']) ?></b></div>
                <div class="summary-line"><span>Ongkos Kirim</span><b><?= rupiah($order['ongkir']) ?></b></div>
                <div class="summary-total"><span>Total Tagihan</span><strong><?= rupiah($order['total']) ?></strong></div>
            </div>
            <div>
                <h3>Data Pemesan & Pengiriman</h3>
                <div class="customer-data"><b><?= e($order['nama_pelanggan']) ?></b>
                    <p><?= e($order['no_whatsapp']) ?></p>
                    <p><?= nl2br(e($order['alamat'])) ?>, <?= e($order['kota']) ?></p><small>Jadwal: <?= $order['jadwal_pengiriman'] === 'pre_order' ? 'Batch Pre-Order' : 'Reguler Dapur Harian' ?></small>
                </div>
                <div class="customer-data"><b>Status Pembayaran</b>
                    <p><?= $trx ? e(payment_status_label($trx['status'])) : 'Belum tersedia' ?></p><small>Metode: Transfer manual <?= strtoupper($order['metode_pembayaran']) ?></small>
                </div>
            </div>
        </div>
        <?php if ($trx && $trx['status'] === 'menunggu_pembayaran'): ?><div class="payment-instructions">
                <h3>Instruksi Pembayaran Manual</h3>
                <p>Pesanan telah disetujui. Silakan transfer sesuai total tagihan ke rekening berikut.</p><?php if ($order['metode_pembayaran'] === 'bca'): ?><b>Bank BCA · 8830-4921-12 · HiraKitchen</b><?php else: ?><b>Bank Mandiri · 127-00-983192-0 · HiraKitchen</b><?php endif; ?><form method="post" enctype="multipart/form-data" class="proof-form"><?= csrf_field() ?><input type="hidden" name="action" value="upload_proof"><input type="hidden" name="nomor_pesanan" value="<?= e($order['nomor_pesanan']) ?>"><input type="hidden" name="no_whatsapp" value="<?= e($order['no_whatsapp']) ?>"><label>Unggah bukti transfer (JPG, PNG, PDF · maks. 3 MB)<input type="file" name="bukti" accept="image/jpeg,image/png,application/pdf" required></label><button class="btn btn-primary">Kirim Bukti Transfer</button></form>
            </div><?php elseif ($trx && $trx['status'] === 'menunggu_verifikasi'): ?><div class="notice">Bukti transfer sudah diterima. Pemilik sedang memverifikasi pembayaran melalui dashboard.</div><?php elseif ($trx && $trx['status'] === 'lunas'): ?><div class="notice success-notice">Pembayaran sudah terverifikasi. Pesanan sedang diproses oleh HiraKitchen.</div><?php endif; ?>
    </section><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>