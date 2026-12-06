# Kasir Mini - Aplikasi Kasir Sederhana

Aplikasi PHP + MySQL untuk latihan/remidi RPL. Fitur utama:
- Input, ubah, hapus, dan melihat data barang.
- Transaksi pembelian dengan keranjang.
- Pemeriksaan stok dan pengurangan stok otomatis setelah pembayaran berhasil.
- Laporan penjualan berdasarkan rentang tanggal.
- Cetak struk pembelian melalui menu cetak browser.

## Persyaratan
- XAMPP (Apache dan MySQL)
- PHP 8.0 atau lebih baru
- Browser

## Cara menjalankan di XAMPP
1. Ekstrak folder `kasir-mini` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database.sql`, lalu tekan **Import/Kirim**.
5. Pastikan pengaturan database di `config/koneksi.php` sesuai dengan XAMPP. Default XAMPP biasanya user `root` dan password kosong.
6. Buka `http://localhost/kasir-mini/`.

## Cara mencoba
1. Buka **Data Barang** untuk menambahkan atau mengubah barang dan stok.
2. Buka **Transaksi**, pilih barang dan jumlah, lalu masukkan ke keranjang.
3. Masukkan uang pembayaran. Sistem akan menyimpan transaksi dan mengurangi stok.
4. Halaman struk akan terbuka. Tekan **Cetak Struk** untuk mencetak atau menyimpan sebagai PDF.
5. Buka **Laporan** untuk melihat transaksi pada rentang tanggal tertentu.

## Struktur database
- `produk`: menyimpan kode, nama, harga, dan stok barang.
- `transaksi`: menyimpan kode, tanggal, total belanja, uang bayar, dan kembalian.
- `detail_transaksi`: menyimpan rincian barang pada setiap transaksi.

## Catatan
Aplikasi ini dibuat sebagai proyek pembelajaran lokal dan belum memiliki fitur login atau pengelolaan beberapa akun. Sebelum digunakan secara nyata, perlu ditambahkan autentikasi, perlindungan CSRF, dan pengaturan hak akses.
