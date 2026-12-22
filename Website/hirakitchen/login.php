<?php
require_once __DIR__ . '/includes/functions.php';
if (!empty($_SESSION['owner_id'])) redirect('admin/dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = db()->prepare('SELECT * FROM pemilik WHERE email=? LIMIT 1');
    $stmt->execute([$email]);
    $owner = $stmt->fetch();
    if ($owner && password_verify($password, $owner['password'])) {
        session_regenerate_id(true);
        $_SESSION['owner_id'] = $owner['id'];
        $_SESSION['owner_name'] = $owner['nama'];
        redirect('admin/dashboard.php');
    }
    $error = 'Email atau password yang Anda masukkan salah. Silakan periksa kembali kredensial Anda.';
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Pemilik | HiraKitchen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="login-only">
    <section class="login-page">
        <div class="login-card">
            <div class="login-logo">
                <img
                    src="<?= url('assets/images/logo.jpeg') ?>"
                    alt="Logo HiraKitchen"
                    class="brand-logo">
            </div><span class="eyebrow">AKSES KHUSUS PENGELOLA</span>
            <h1>Portal Pemilik HiraKitchen</h1>
            <p>Masuk untuk mengelola pesanan frozen food dan transaksi pelanggan.</p><?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><label>Email Pemilik Dapur *<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="owner@hirakitchen.com"></label><label>Kata Sandi *<input type="password" name="password" required placeholder="Masukkan kata sandi"></label><button class="btn btn-primary btn-wide">Masuk ke Dashboard Dapur</button></form>
            <div class="login-security"><b>KEAMANAN TERLINDUNGI</b>
                <p>Halaman ini hanya dapat diakses oleh pemilik HiraKitchen.</p>
            </div>
        </div><small class="login-foot">HIRAKITCHEN HOMEMADE FOOD © <?= date('Y') ?> · Sistem Pemesanan Aktif</small>
    </section>
</body>

</html>