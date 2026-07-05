<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja | Space Laundry</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f9f9f9; }
        .container { max-width: 900px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin: auto; }
        h1 { color: #4A90E2; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4A90E2; color: white; }
        .btn { padding: 8px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; color: white; display: inline-block; cursor: pointer; border: none; }
        .btn-danger { background-color: #d9534f; }
        .btn-success { background-color: #5cb85c; }
        .btn-secondary { background-color: #f0ad4e; }
    </style>
</head>
<body>

<div class="container">
    <h1>Keranjang Belanja Space Laundry</h1>
    <p>Kelola item barang atau layanan jasa yang kamu pesan di sini.</p>

    <!-- TOMBOL UNTUK DESTROY() / KOSONGKAN KERANJANG -->
    <a href="<?= base_url('cart/destroy') ?>" class="btn btn-danger" style="margin-bottom: 15px;">🗑️ Kosongkan Keranjang</a>
    <a href="<?= base_url('/') ?>" class="btn btn-success" style="margin-bottom: 15px; margin-left: 10px;">+ Tambah Layanan Lagi</a>

    <table>
        <thead>
            <tr>
                <th>Nama Layanan/Produk</th>
                <th>Harga</th>
                <th>Jumlah (Qty)</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($cart)): ?>
                <?php foreach ($cart as $item): ?>
                    <tr>
                        <td><?= esc($item['nama']) ?></td>
                        <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td>
                            <!-- FORM UNTUK UPDATE() QUANTITY -->
                            <form action="<?= base_url('cart/update') ?>" method="post" style="display: inline-block;">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1" style="width: 50px; padding: 4px;">
                                <button type="submit" class="btn btn-secondary" style="padding: 4px 8px; font-size: 12px;">Update</button>
                            </form>
                        </td>
                        <td>Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></td>
                        <td>
                            <!-- TOMBOL UNTUK REMOVE() ITEM -->
                            <a href="<?= base_url('cart/remove/' . $item['id']) ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #777;">Keranjang belanja kamu masih kosong melompong.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <!-- MENAMPILKAN TOTAL() BELANJA -->
                <td colspan="3" style="text-align: right; font-weight: bold; font-size: 16px;">Total Keseluruhan:</td>
                <td colspan="2" style="font-weight: bold; font-size: 16px; color: #4A90E2;">Rp <?= number_format($total, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
</div>

</body>
</html>