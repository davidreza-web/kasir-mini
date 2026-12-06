<?php
session_start();
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = $pdo->prepare('DELETE FROM produk WHERE id_produk = ?');
            $stmt->execute([$id]);
            set_flash('Data barang berhasil dihapus.');
        }
        redirect('produk.php');
    }

    $id = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT) ?: null;
    $kode = trim($_POST['kode_produk'] ?? '');
    $nama = trim($_POST['nama_produk'] ?? '');
    $harga = filter_var($_POST['harga'] ?? null, FILTER_VALIDATE_FLOAT);
    $stok = filter_var($_POST['stok'] ?? null, FILTER_VALIDATE_INT);
    if ($kode === '' || $nama === '' || $harga === false || $harga < 0 || $stok === false || $stok < 0) {
        set_flash('Lengkapi data dengan benar. Harga dan stok tidak boleh negatif.', 'error');
        redirect('produk.php' . ($id ? '?edit=' . $id : ''));
    }
    try {
        if ($id) {
            $stmt = $pdo->prepare('UPDATE produk SET kode_produk=?, nama_produk=?, harga=?, stok=? WHERE id_produk=?');
            $stmt->execute([$kode, $nama, $harga, $stok, $id]);
            set_flash('Data barang berhasil diperbarui.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO produk (kode_produk, nama_produk, harga, stok) VALUES (?, ?, ?, ?)');
            $stmt->execute([$kode, $nama, $harga, $stok]);
            set_flash('Barang baru berhasil ditambahkan.');
        }
    } catch (PDOException $e) {
        set_flash('Gagal menyimpan. Pastikan kode barang belum digunakan.', 'error');
    }
    redirect('produk.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM produk WHERE id_produk = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$produk = $pdo->query('SELECT * FROM produk ORDER BY nama_produk ASC')->fetchAll();
$pageTitle = 'Data Barang';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div><p class="eyebrow">INVENTARIS</p><h1>Data Barang</h1><p class="muted">Tambah, ubah, dan kelola stok barang toko.</p></div></section>
<div class="content-grid">
    <section class="panel form-panel"><div class="panel-heading"><div><h2><?= $edit ? 'Edit Barang' : 'Tambah Barang' ?></h2><p class="muted">Isi informasi barang di bawah ini.</p></div></div>
        <form method="post" class="form-stack">
            <input type="hidden" name="action" value="save"><input type="hidden" name="id_produk" value="<?= e((string) ($edit['id_produk'] ?? '')) ?>">
            <label>Kode Barang<input name="kode_produk" required maxlength="30" value="<?= e($edit['kode_produk'] ?? '') ?>" placeholder="Contoh: ATK005"></label>
            <label>Nama Barang<input name="nama_produk" required maxlength="120" value="<?= e($edit['nama_produk'] ?? '') ?>" placeholder="Nama barang"></label>
            <div class="form-row"><label>Harga (Rp)<input type="number" name="harga" required min="0" step="1" value="<?= e((string) ($edit['harga'] ?? '')) ?>" placeholder="0"></label><label>Stok<input type="number" name="stok" required min="0" step="1" value="<?= e((string) ($edit['stok'] ?? '')) ?>" placeholder="0"></label></div>
            <button class="button" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah Barang' ?></button>
            <?php if ($edit): ?><a class="button button-secondary" href="produk.php">Batal Edit</a><?php endif; ?>
        </form>
    </section>
    <section class="panel"><div class="panel-heading"><div><h2>Daftar Barang</h2><p class="muted"><?= count($produk) ?> barang terdaftar.</p></div></div>
        <?php if (!$produk): ?><div class="empty-state">Belum ada data barang.</div><?php else: ?>
        <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama Barang</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($produk as $item): ?><tr><td><?= e($item['kode_produk']) ?></td><td class="strong"><?= e($item['nama_produk']) ?></td><td><?= rupiah($item['harga']) ?></td><td><span class="stock <?= (int)$item['stok'] <= 5 ? 'low' : '' ?>"><?= (int)$item['stok'] ?></span></td><td><div class="actions"><a class="text-link" href="produk.php?edit=<?= (int)$item['id_produk'] ?>">Edit</a><form method="post" onsubmit="return confirm('Hapus barang ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_produk" value="<?= (int)$item['id_produk'] ?>"><button class="link-danger" type="submit">Hapus</button></form></div></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
