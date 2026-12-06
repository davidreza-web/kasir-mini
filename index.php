<?php
session_start();
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';

$jumlahProduk = (int) $pdo->query('SELECT COUNT(*) FROM produk')->fetchColumn();
$stokMenipis = (int) $pdo->query('SELECT COUNT(*) FROM produk WHERE stok <= 5')->fetchColumn();
$stmt = $pdo->prepare('SELECT COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS omzet FROM transaksi WHERE DATE(tanggal) = CURDATE()');
$stmt->execute();
$hariIni = $stmt->fetch();
$terbaru = $pdo->query('SELECT * FROM transaksi ORDER BY tanggal DESC LIMIT 5')->fetchAll();
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">RINGKASAN TOKO</p><h1>Dashboard</h1><p class="muted">Pantau aktivitas kasir hari ini dari satu halaman.</p></div>
    <a class="button" href="transaksi.php">+ Transaksi Baru</a>
</section>
<section class="stats-grid">
    <article class="stat-card"><span class="stat-label">Total Barang</span><strong><?= $jumlahProduk ?></strong><span class="stat-note">Barang terdaftar</span></article>
    <article class="stat-card"><span class="stat-label">Transaksi Hari Ini</span><strong><?= (int) $hariIni['jumlah'] ?></strong><span class="stat-note">Transaksi tersimpan</span></article>
    <article class="stat-card"><span class="stat-label">Pendapatan Hari Ini</span><strong class="stat-money"><?= rupiah($hariIni['omzet']) ?></strong><span class="stat-note">Total penjualan hari ini</span></article>
    <article class="stat-card"><span class="stat-label">Stok Menipis</span><strong><?= $stokMenipis ?></strong><span class="stat-note">Stok 5 atau kurang</span></article>
</section>
<section class="panel">
    <div class="panel-heading"><div><h2>Transaksi Terbaru</h2><p class="muted">Lima transaksi terakhir yang tercatat.</p></div><a class="text-link" href="laporan.php">Lihat laporan →</a></div>
    <?php if (!$terbaru): ?>
        <div class="empty-state">Belum ada transaksi. Mulai transaksi pertama melalui menu Transaksi.</div>
    <?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Kode Transaksi</th><th>Tanggal</th><th>Total</th><th></th></tr></thead><tbody>
        <?php foreach ($terbaru as $row): ?>
            <tr><td class="strong"><?= e($row['kode_transaksi']) ?></td><td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td><td><?= rupiah($row['total']) ?></td><td><a class="text-link" href="struk.php?id=<?= (int) $row['id_transaksi'] ?>">Lihat struk</a></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
