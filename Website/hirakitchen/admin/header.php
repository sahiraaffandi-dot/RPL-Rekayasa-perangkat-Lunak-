<?php require_once __DIR__ . '/../includes/functions.php';
require_owner();
$activeAdmin = $activeAdmin ?? 'dashboard';
$ownerLabel = owner_name(); ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Dashboard') ?> | HiraKitchen Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar"><a class="admin-brand" href="<?= url('admin/dashboard.php') ?>"><span class="brand-mark"><img
                        src="<?= url('assets/images/logo.jpeg') ?>"
                        alt="Logo HiraKitchen"
                        class="brand-logo"></span><span><b>HiraKitchen</b><small>Portal Pemilik / Kitchen Ops</small></span></a>
            <nav><a class="<?= $activeAdmin === 'orders' ? 'active' : '' ?>" href="<?= url('admin/pesanan.php') ?>"><i class="fa-solid fa-bag-shopping"></i><span>Pesanan Pelanggan</span></a><a class="<?= $activeAdmin === 'transactions' ? 'active' : '' ?>" href="<?= url('admin/transaksi.php') ?>"><i class="fa-solid fa-receipt"></i><span>Transaksi</span></a></nav>
            <div class="sidebar-bottom">
                <div class="owner-chip"><span><i class="fa-solid fa-user"></i></span>
                    <div><b><?= e($ownerLabel) ?></b><small>Pemilik Dapur</small></div>
                </div><a class="logout-link" href="<?= url('logout.php') ?>">Keluar</a>
            </div>
        </aside>
        <main class="admin-main">
            <header class="admin-topbar"><span>HiraKitchen • Pemilik</span><span>● Dapur Aktif <small> · <?= date('d M Y') ?></small></span></header>