<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Space Laundry</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f9f9f9; }
        .container { max-width: 800px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin: auto; }
        h1 { color: #4A90E2; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #4A90E2; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h1>SPACE LAUNDRY</h1>
    <p>Selamat datang di sistem manajemen Space Laundry.</p>
    
    <!-- TOMBOL MERAH UNTUK SOAL NO 4 -->
    <div style="margin: 20px 0;">
        <a href="<?= base_url('produkcontroller/downloadPdf') ?>" style="padding: 12px 20px; background-color: #d9534f; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block;">
            🖨️ Mengubah Tampilan Web ke PDF (Soal No. 4)
        </a>
    </div>

    <h3>Daftar Produk & Layanan Aktif</h3>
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
</div>

</body>
</html>