<?php
session_start();
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM transaksi WHERE id_transaksi = ?');
$stmt->execute([$id ?: 0]);
$transaksi = $stmt->fetch();
if (!$transaksi) { http_response_code(404); exit('Transaksi tidak ditemukan.'); }
$stmt = $pdo->prepare('SELECT * FROM detail_transaksi WHERE id_transaksi = ? ORDER BY id_detail ASC');
$stmt->execute([$id]);
$detail = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Struk <?= e($transaksi['kode_transaksi']) ?></title><link rel="stylesheet" href="assets/style.css"></head>
<body class="receipt-page"><section class="receipt">
    <div class="receipt-head"><div class="receipt-logo">K</div><h1>Kasir Mini</h1><p>Struk Pembelian</p></div>
    <div class="receipt-meta"><div><span>Kode</span><strong><?= e($transaksi['kode_transaksi']) ?></strong></div><div><span>Tanggal</span><strong><?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])) ?></strong></div></div>
    <div class="receipt-items"><?php foreach ($detail as $row): ?><div class="receipt-item"><div><strong><?= e($row['nama_produk']) ?></strong><small><?= (int)$row['jumlah'] ?> × <?= rupiah($row['harga']) ?></small></div><strong><?= rupiah($row['subtotal']) ?></strong></div><?php endforeach; ?></div>
    <div class="receipt-totals"><div><span>Total</span><strong><?= rupiah($transaksi['total']) ?></strong></div><div><span>Bayar</span><strong><?= rupiah($transaksi['bayar']) ?></strong></div><div><span>Kembalian</span><strong><?= rupiah($transaksi['kembalian']) ?></strong></div></div>
    <p class="receipt-thanks">Terima kasih telah berbelanja!</p>
    <div class="receipt-actions"><button class="button" onclick="window.print()">Cetak Struk</button><a class="button button-secondary" href="transaksi.php">Transaksi Baru</a><a class="text-link" href="index.php">Kembali ke Dashboard</a></div>
</section></body></html>
