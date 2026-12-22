<?php $pageTitle = $pageTitle ?? 'Frozen Food Homemade'; ?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | HiraKitchen</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
  <header class="site-header">
    <div class="nav-wrap container">
      <a class="brand" href="<?= url('index.php') ?>">
        <img
          src="<?= url('assets/images/logo.jpeg') ?>"
          alt="Logo HiraKitchen"
          class="brand-logo">
        <span>
          <b>HiraKitchen</b>
          <small>Homemade Frozen</small>
        </span>
      </a>
      <button class="mobile-menu" type="button" aria-label="Buka menu" data-menu-toggle>☰</button>
      <nav class="main-nav" data-main-nav>
        <a class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>" href="<?= url('index.php') ?>">Beranda</a>
        <a class="<?= basename($_SERVER['PHP_SELF']) === 'katalog.php' ? 'active' : '' ?>" href="<?= url('katalog.php') ?>">Katalog Produk</a>
        <a class="<?= basename($_SERVER['PHP_SELF']) === 'status-pesanan.php' ? 'active' : '' ?>" href="<?= url('status-pesanan.php') ?>">Status Pesanan</a>
        <!-- <a href="<?= url('index.php#tentang') ?>">Tentang Kami</a> -->
      </nav>
      <a class="cart-link" href="<?= url('keranjang.php') ?>" aria-label="Keranjang"><i class="fa-solid fa-cart-shopping"></i><span><?= cart_count() ?></span></a>
    </div>
  </header>
  <main>
    <?php if ($msg = flash('success')): ?><div class="container">
        <div class="alert alert-success"><?= e($msg) ?></div>
      </div><?php endif; ?>
    <?php if ($msg = flash('error')): ?><div class="container">
        <div class="alert alert-error"><?= e($msg) ?></div>
      </div><?php endif; ?>