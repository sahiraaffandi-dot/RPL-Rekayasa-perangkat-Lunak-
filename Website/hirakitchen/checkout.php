<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$items = cart_items($pdo);
if (!$items) {
    flash('error', 'Keranjang kamu masih kosong.');
    redirect('katalog.php');
}
$subtotal = cart_total($items);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $wa = trim($_POST['whatsapp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $kota = trim($_POST['kota'] ?? '');
    $jadwal = $_POST['jadwal'] ?? 'reguler';
    $bank = $_POST['bank'] ?? 'bca';
    $catatan = trim($_POST['catatan'] ?? '');
    if ($nama === '' || $wa === '' || $alamat === '' || $kota === '') {
        $error = 'Mohon lengkapi semua data wajib.';
    } elseif (!preg_match('/^[0-9+() .-]{8,20}$/', $wa)) {
        $error = 'Nomor WhatsApp tidak valid.';
    } elseif (!in_array($jadwal, ['reguler', 'pre_order'], true) || !in_array($bank, ['bca', 'mandiri'], true)) {
        $error = 'Pilihan checkout tidak valid.';
    } else {
        $ongkir = shipping_cost($kota);
        $total = $subtotal + $ongkir;
        $nomor = 'HK-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        try {
            $pdo->beginTransaction();
            $ins = $pdo->prepare("INSERT INTO pesanan (nomor_pesanan,nama_pelanggan,no_whatsapp,alamat,kota,jadwal_pengiriman,metode_pembayaran,catatan,subtotal,ongkir,total,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,'menunggu_konfirmasi')");
            $ins->execute([$nomor, $nama, $wa, $alamat, $kota, $jadwal, $bank, $catatan, $subtotal, $ongkir, $total]);
            $orderId = (int)$pdo->lastInsertId();
            $det = $pdo->prepare('INSERT INTO detail_pesanan (pesanan_id,produk_id,nama_produk,harga,jumlah,subtotal,varian) VALUES (?,?,?,?,?,?,?)');
            foreach ($items as $it) {
                $det->execute([$orderId, $it['id'], $it['nama'], $it['harga'], $it['jumlah'], $it['subtotal_item'], null]);
            }
            $trxNo = 'TRX-' . $nomor;
            $trx = $pdo->prepare("INSERT INTO transaksi (pesanan_id,nomor_transaksi,bank,jumlah,status) VALUES (?,?,?,?, 'menunggu_persetujuan')");
            $trx->execute([$orderId, $trxNo, $bank, $total]);
            $pdo->commit();
            unset($_SESSION['cart']);
            $_SESSION['last_order'] = $nomor;
            redirect('status-pesanan.php?no=' . urlencode($nomor));
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Pesanan belum dapat disimpan. Silakan coba kembali.';
        }
    }
}
$pageTitle = 'Checkout & Informasi Pengiriman';
require __DIR__ . '/includes/header.php';
?>
<section class="container checkout-intro">
    <div><span class="eyebrow">BERANDA › KERANJANG › CHECKOUT MANDIRI</span>
        <h1>Checkout & Informasi Pengiriman</h1>
        <p>Tanpa perlu akun atau login. Pesanan tersimpan di sistem dan menunggu konfirmasi pemilik HiraKitchen.</p>
    </div>
    <div class="stepper"><span class="done">1 Keranjang</span><span class="current">2 Data & Alamat</span><span>3 Konfirmasi</span></div>
</section>
<?php if ($error): ?><div class="container">
        <div class="alert alert-error"><?= e($error) ?></div>
    </div><?php endif; ?>
<form method="post" class="container checkout-layout"><?= csrf_field() ?><div class="checkout-forms">
        <section class="form-card">
            <h2>Data Penerima Pesanan</h2>
            <p class="form-help">Pastikan nomor yang dimasukkan aktif untuk pembaruan status pesanan.</p><label>Nama Lengkap Pelanggan *<input name="nama" required value="<?= e($_POST['nama'] ?? '') ?>" placeholder="Contoh: Nadhira Azzahra"></label><label>Nomor WhatsApp Aktif *<input name="whatsapp" required value="<?= e($_POST['whatsapp'] ?? '') ?>" placeholder="081234567890"><small>Nomor hanya disimpan sebagai data kontak pesanan. Checkout tidak dialihkan ke WhatsApp.</small></label>
        </section>
        <section class="form-card">
            <h2>Alamat & Area Pengantaran</h2>
            <p class="form-help">Pilih wilayah untuk menghitung estimasi ongkos kirim.</p><label>Pilih Wilayah / Kota Antar *<select name="kota" required>
                    <option value="">Pilih kota</option><?php foreach (['Jakarta Selatan', 'Jakarta Pusat', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara', 'Depok', 'Tangerang', 'Tangerang Selatan', 'Bekasi', 'Lainnya'] as $city): ?><option <?= ($_POST['kota'] ?? '') === $city ? 'selected' : '' ?>><?= e($city) ?></option><?php endforeach; ?>
                </select></label><label>Alamat Lengkap *<textarea name="alamat" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, dan patokan"><?= e($_POST['alamat'] ?? '') ?></textarea></label><label>Jadwal Pengiriman *</label>
            <div class="choice-grid"><label class="choice"><input type="radio" name="jadwal" value="reguler" <?= ($_POST['jadwal'] ?? 'reguler') === 'reguler' ? 'checked' : '' ?>><span><b>Reguler Dapur Harian</b><small>Untuk produk ready stock</small></span></label><label class="choice"><input type="radio" name="jadwal" value="pre_order" <?= ($_POST['jadwal'] ?? '') === 'pre_order' ? 'checked' : '' ?>><span><b>Batch Pre-Order</b><small>Untuk produk pre-order</small></span></label></div><label>Catatan Khusus untuk Dapur / Kurir (Opsional)<textarea name="catatan" rows="2" placeholder="Contoh: saus dipisah, atau patokan alamat"><?= e($_POST['catatan'] ?? '') ?></textarea></label>
        </section>
        <section class="form-card">
            <h2>Metode Pembayaran Manual</h2>
            <p class="form-help">Tidak menggunakan payment gateway. Transfer dilakukan setelah pesanan disetujui pemilik.</p>
            <div class="choice-grid"><label class="choice"><input type="radio" name="bank" value="bca" <?= ($_POST['bank'] ?? 'bca') === 'bca' ? 'checked' : '' ?>><span><b>Bank BCA</b><small>Transfer manual</small></span></label><label class="choice"><input type="radio" name="bank" value="mandiri" <?= ($_POST['bank'] ?? '') === 'mandiri' ? 'checked' : '' ?>><span><b>Bank Mandiri</b><small>Transfer manual</small></span></label></div>
            <div class="notice">Setelah tombol “Buat Pesanan Sekarang” diklik, pesanan langsung dicatat di sistem. Instruksi pembayaran ditampilkan setelah pemilik menyetujui pesanan.</div>
        </section>
    </div>
    <aside class="summary-card checkout-summary">
        <h2>Review Pesanan Anda</h2><?php foreach ($items as $it): ?><div class="review-item"><img src="<?= url('assets/images/' . e($it['gambar'])) ?>" alt="">
                <div><b><?= e($it['nama']) ?></b><small><?= (int)$it['jumlah'] ?> pack × <?= rupiah($it['harga']) ?></small></div><strong><?= rupiah($it['subtotal_item']) ?></strong>
            </div><?php endforeach; ?><div class="summary-line"><span>Subtotal Produk</span><b><?= rupiah($subtotal) ?></b></div>
        <div class="summary-line"><span>Kemasan dingin</span><b class="green-text">Gratis</b></div>
        <div class="summary-line"><span>Ongkos kirim</span><small>Dihitung berdasarkan kota</small></div>
        <div class="summary-total"><span>Total sementara</span><strong><?= rupiah($subtotal) ?> + Ongkir</strong></div><button class="btn btn-primary btn-wide" type="submit">Buat Pesanan Sekarang</button>
        <p class="muted-note">Pesanan akan menunggu pemeriksaan pemilik. Belum perlu melakukan transfer sekarang.</p>
    </aside>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>