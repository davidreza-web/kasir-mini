<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> - Kasir Mini</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark">K</span><span>Kasir<span class="brand-light">Mini</span></span></a>
    <nav class="nav">
        <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Dashboard</a>
        <a class="<?= $currentPage === 'produk.php' ? 'active' : '' ?>" href="produk.php">Data Barang</a>
        <a class="<?= $currentPage === 'transaksi.php' ? 'active' : '' ?>" href="transaksi.php">Transaksi</a>
        <a class="<?= $currentPage === 'laporan.php' ? 'active' : '' ?>" href="laporan.php">Laporan</a>
    </nav>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert <?= e($_SESSION['flash']['type']) ?>">
        <?= e($_SESSION['flash']['message']) ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
