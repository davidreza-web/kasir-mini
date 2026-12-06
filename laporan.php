<?php
session_start();
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';
$mulai = $_GET['mulai'] ?? date('Y-m-d');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $mulai)) $mulai = date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) $sampai = date('Y-m-d');
$stmt = $pdo->prepare('SELECT * FROM transaksi WHERE DATE(tanggal) BETWEEN ? AND ? ORDER BY tanggal DESC');
$stmt->execute([$mulai, $sampai]);
$rows = $stmt->fetchAll();
$totalOmzet = array_sum(array_column($rows, 'total'));
$pageTitle = 'Laporan Penjualan';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">REKAP PENJUALAN</p><h1>Laporan Penjualan</h1><p class="muted">Lihat transaksi berdasarkan rentang tanggal.</p></div></section>
<section class="panel"><form method="get" class="filter-form"><label>Dari tanggal<input type="date" name="mulai" value="<?= e($mulai) ?>" required></label><label>Sampai tanggal<input type="date" name="sampai" value="<?= e($sampai) ?>" required></label><button class="button" type="submit">Tampilkan</button></form>
    <div class="report-summary"><div><span>Jumlah Transaksi</span><strong><?= count($rows) ?></strong></div><div><span>Total Pendapatan</span><strong><?= rupiah($totalOmzet) ?></strong></div></div>
    <?php if (!$rows): ?><div class="empty-state">Tidak ada transaksi pada rentang tanggal tersebut.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>No.</th><th>Kode Transaksi</th><th>Tanggal</th><th>Total</th><th>Detail</th></tr></thead><tbody><?php foreach ($rows as $i => $row): ?><tr><td><?= $i + 1 ?></td><td class="strong"><?= e($row['kode_transaksi']) ?></td><td><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td><td><?= rupiah($row['total']) ?></td><td><a class="text-link" href="struk.php?id=<?= (int)$row['id_transaksi'] ?>">Lihat struk</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
