<?php
require_once __DIR__ . '/../includes/functions.php';
require_owner();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/dashboard.php');
verify_csrf();
$pdo = db();
$action = $_POST['action'] ?? '';
$orderId = (int)($_POST['pesanan_id'] ?? 0);
$trxId = (int)($_POST['transaksi_id'] ?? 0);
try {
    if ($action === 'approve_order' && $orderId) {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE pesanan SET status='disetujui' WHERE id=? AND status='menunggu_konfirmasi'")->execute([$orderId]);
        $pdo->prepare("UPDATE transaksi SET status='menunggu_pembayaran' WHERE pesanan_id=? AND status='menunggu_persetujuan'")->execute([$orderId]);
        $pdo->commit();
        flash('success', 'Pesanan disetujui. Instruksi pembayaran kini dapat dilihat pelanggan melalui halaman status pesanan.');
        redirect('admin/pesanan.php?id=' . $orderId);
    }
    if ($action === 'reject_order' && $orderId) {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE pesanan SET status='ditolak' WHERE id=? AND status='menunggu_konfirmasi'")->execute([$orderId]);
        $pdo->prepare("UPDATE transaksi SET status='dibatalkan' WHERE pesanan_id=?")->execute([$orderId]);
        $pdo->commit();
        flash('success', 'Pesanan berhasil ditolak.');
        redirect('admin/pesanan.php?id=' . $orderId);
    }
    if ($action === 'complete_order' && $orderId) {
        $pdo->prepare("UPDATE pesanan SET status='selesai' WHERE id=? AND status='diproses'")->execute([$orderId]);
        flash('success', 'Pesanan ditandai selesai.');
        redirect('admin/pesanan.php?id=' . $orderId);
    }
    if ($action === 'verify_payment' && $trxId) {
        $s = $pdo->prepare("SELECT pesanan_id FROM transaksi WHERE id=? AND status='menunggu_verifikasi'");
        $s->execute([$trxId]);
        $row = $s->fetch();
        if ($row) {
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE transaksi SET status='lunas',waktu_verifikasi=NOW() WHERE id=?")->execute([$trxId]);
            $pdo->prepare("UPDATE pesanan SET status='diproses' WHERE id=? AND status='disetujui'")->execute([$row['pesanan_id']]);
            $pdo->commit();
            flash('success', 'Pembayaran berhasil diverifikasi dan pesanan masuk proses.');
        } else flash('error', 'Transaksi tidak ditemukan atau sudah diverifikasi.');
        redirect('admin/transaksi.php');
    }
    if ($action === 'confirm_refund' && $trxId) {
        $s = $pdo->prepare("SELECT t.*,p.id AS order_id,p.total FROM transaksi t JOIN pesanan p ON p.id=t.pesanan_id WHERE t.id=? AND t.status='lunas'");
        $s->execute([$trxId]);
        $row = $s->fetch();
        if (!$row) {
            flash('error', 'Refund hanya dapat diproses untuk transaksi yang sudah lunas.');
            redirect('admin/transaksi.php');
        }
        $amount = (float)($_POST['jumlah_refund'] ?? 0);
        $note = trim($_POST['catatan_refund'] ?? '');
        if ($amount <= 0 || $amount > (float)$row['total']) {
            flash('error', 'Nominal refund tidak valid.');
            redirect('admin/transaksi.php');
        }
        $proof = null;
        if (!empty($_FILES['bukti_refund']['tmp_name']) && $_FILES['bukti_refund']['error'] === UPLOAD_ERR_OK) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['bukti_refund']['tmp_name']);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
            if (isset($allowed[$mime]) && $_FILES['bukti_refund']['size'] <= 3 * 1024 * 1024) {
                $name = 'refund_' . $trxId . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
                if (move_uploaded_file($_FILES['bukti_refund']['tmp_name'], __DIR__ . '/../assets/uploads/proofs/' . $name)) $proof = 'assets/uploads/proofs/' . $name;
            }
        }
        $pdo->prepare("UPDATE transaksi SET status='refund_selesai',status_refund='selesai',jumlah_refund=?,catatan_refund=?,bukti_refund=?,waktu_refund=NOW() WHERE id=?")->execute([$amount, $note, $proof, $trxId]);
        $pdo->prepare("UPDATE pesanan SET status='dibatalkan' WHERE id=?")->execute([$row['order_id']]);
        flash('success', 'Pengembalian dana berhasil dicatat.');
        redirect('admin/transaksi.php');
    }
    flash('error', 'Aksi tidak dikenali.');
    redirect('admin/dashboard.php');
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('error', 'Aksi belum berhasil diproses. Silakan coba kembali.');
    redirect('admin/dashboard.php');
}
