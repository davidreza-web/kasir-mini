<?php
session_start();
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';

if (!isset($_SESSION['keranjang'])) $_SESSION['keranjang'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $id = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
        $qty = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);
        $stmt = $pdo->prepare('SELECT * FROM produk WHERE id_produk = ?');
        $stmt->execute([$id ?: 0]);
        $item = $stmt->fetch();
        if (!$item || !$qty || $qty < 1) {
            set_flash('Pilih barang dan jumlah yang benar.', 'error');
        } elseif ($qty + (int) ($_SESSION['keranjang'][$id]['jumlah'] ?? 0) > (int) $item['stok']) {
            set_flash('Jumlah melebihi stok yang tersedia.', 'error');
        } else {
            $_SESSION['keranjang'][$id] = [
                'id_produk' => (int) $item['id_produk'], 'kode_produk' => $item['kode_produk'],
                'nama_produk' => $item['nama_produk'], 'harga' => (float) $item['harga'],
                'jumlah' => $qty + (int) ($_SESSION['keranjang'][$id]['jumlah'] ?? 0), 'stok' => (int) $item['stok']
            ];
            set_flash('Barang dimasukkan ke keranjang.');
        }
    } elseif ($action === 'remove') {
        $id = (int) ($_POST['id_produk'] ?? 0);
        unset($_SESSION['keranjang'][$id]);
        set_flash('Barang dihapus dari keranjang.');
    } elseif ($action === 'clear') {
        $_SESSION['keranjang'] = [];
        set_flash('Keranjang dikosongkan.');
    } elseif ($action === 'checkout') {
        $cart = $_SESSION['keranjang'];
        $total = 0;
        foreach ($cart as $row) $total += $row['harga'] * $row['jumlah'];
        $bayar = filter_var($_POST['bayar'] ?? null, FILTER_VALIDATE_FLOAT);
        if (!$cart) {
            set_flash('Keranjang masih kosong.', 'error');
        } elseif ($bayar === false || $bayar < $total) {
            set_flash('Uang pembayaran kurang dari total belanja.', 'error');
        } else {
            try {
                $pdo->beginTransaction();
                foreach ($cart as $row) {
                    $check = $pdo->prepare('SELECT stok FROM produk WHERE id_produk = ? FOR UPDATE');
                    $check->execute([$row['id_produk']]);
                    $stokTerkini = $check->fetchColumn();
                    if ($stokTerkini === false || (int)$stokTerkini < $row['jumlah']) {
                        throw new RuntimeException('Stok ' . $row['nama_produk'] . ' tidak mencukupi.');
                    }
                }
                $kode = 'TRX-' . date('Ymd-His') . '-' . random_int(10, 99);
                $stmt = $pdo->prepare('INSERT INTO transaksi (kode_transaksi, total, bayar, kembalian) VALUES (?, ?, ?, ?)');
                $stmt->execute([$kode, $total, $bayar, $bayar - $total]);
                $idTransaksi = (int) $pdo->lastInsertId();
                $detail = $pdo->prepare('INSERT INTO detail_transaksi (id_transaksi, id_produk, nama_produk, harga, jumlah, subtotal) VALUES (?, ?, ?, ?, ?, ?)');
                $updateStok = $pdo->prepare('UPDATE produk SET stok = stok - ? WHERE id_produk = ?');
                foreach ($cart as $row) {
                    $detail->execute([$idTransaksi, $row['id_produk'], $row['nama_produk'], $row['harga'], $row['jumlah'], $row['harga'] * $row['jumlah']]);
                    $updateStok->execute([$row['jumlah'], $row['id_produk']]);
                }
                $pdo->commit();
                $_SESSION['keranjang'] = [];
                redirect('struk.php?id=' . $idTransaksi);
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                set_flash($e instanceof RuntimeException ? $e->getMessage() : 'Transaksi gagal disimpan. Periksa kembali data barang.', 'error');
            }
        }
    }
    redirect('transaksi.php');
}

$barang = $pdo->query('SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC')->fetchAll();
$cart = $_SESSION['keranjang'];
$total = 0;
foreach ($cart as $row) $total += $row['harga'] * $row['jumlah'];
$pageTitle = 'Transaksi';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">PENJUALAN</p><h1>Transaksi Baru</h1><p class="muted">Pilih barang, masukkan jumlah, lalu proses pembayaran.</p></div></section>
<div class="content-grid transaction-grid">
    <section class="panel"><div class="panel-heading"><div><h2>Pilih Barang</h2><p class="muted">Barang yang masih memiliki stok.</p></div></div>
        <?php if (!$barang): ?><div class="empty-state">Belum ada barang tersedia. Tambahkan barang melalui menu Data Barang.</div><?php else: ?>
        <form method="post" class="form-stack"><input type="hidden" name="action" value="add"><label>Nama Barang<select name="id_produk" required><option value="">-- Pilih barang --</option><?php foreach ($barang as $item): ?><option value="<?= (int)$item['id_produk'] ?>"><?= e($item['nama_produk']) ?> — <?= rupiah($item['harga']) ?> (stok: <?= (int)$item['stok'] ?>)</option><?php endforeach; ?></select></label><label>Jumlah<input type="number" name="jumlah" min="1" value="1" required></label><button class="button" type="submit">+ Masukkan ke Keranjang</button></form>
        <?php endif; ?>
    </section>
    <section class="panel"><div class="panel-heading"><div><h2>Keranjang Belanja</h2><p class="muted"><?= count($cart) ?> jenis barang dipilih.</p></div></div>
        <?php if (!$cart): ?><div class="empty-state">Keranjang masih kosong. Pilih barang terlebih dahulu.</div><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Barang</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody><?php foreach ($cart as $row): ?><tr><td><span class="strong"><?= e($row['nama_produk']) ?></span><small class="table-sub"><?= rupiah($row['harga']) ?> / item</small></td><td><?= (int)$row['jumlah'] ?></td><td><?= rupiah($row['harga'] * $row['jumlah']) ?></td><td><form method="post"><input type="hidden" name="action" value="remove"><input type="hidden" name="id_produk" value="<?= (int)$row['id_produk'] ?>"><button class="link-danger" type="submit">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table></div>
        <div class="checkout-box"><div class="total-line"><span>Total Belanja</span><strong><?= rupiah($total) ?></strong></div><form method="post" class="form-stack"><input type="hidden" name="action" value="checkout"><label>Uang Dibayar (Rp)<input type="number" name="bayar" min="<?= (int)$total ?>" step="1" required placeholder="Masukkan uang pembayaran"></label><button class="button" type="submit">Proses Pembayaran & Cetak Struk</button></form><form method="post" onsubmit="return confirm('Kosongkan semua isi keranjang?')"><input type="hidden" name="action" value="clear"><button class="button button-ghost" type="submit">Kosongkan Keranjang</button></form></div>
        <?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
