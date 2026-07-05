<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- Tombol untuk memicu fungsi downloadPdf di ProdukController -->
<a href="<?= base_url('produkcontroller/downloadPdf') ?>" class="btn btn-danger" style="padding: 10px 15px; background-color: #d9534f; color: white; text-decoration: none; border-radius: 4px;">
    Mengubah Tampilan Web ke PDF
</a>
    <title>Cetak Halaman Produk | Space Laundry</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 0; padding: 0; color: #4A90E2; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2>SPACE LAUNDRY</h2>
        <p>Daftar Layanan dan Produk Unggulan</p>
        <hr style="border: 1px solid #4A90E2;">
    </div>

    <h3>Halaman Produk & Layanan</h3>
    <p>Berikut adalah rincian tampilan produk aktif pada sistem aplikasi Space Laundry.</p>

    <!-- Isi dengan struktur tabel atau list produk kamu -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk/Layanan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Cuci Kering Wangi</td>
                <td>Proses cepat, bersih, dan higienis</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Setrika Exclusive</td>
                <td>Rapi maksimal dengan setrika uap</td>
            </tr>
        </tbody>
    </table>

</body>
</html>