<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Space Laundry | Home' ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f6f9; color: #333; }
        .welcome-box { max-width: 800px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin: 20px auto; text-align: center; }
        h1 { color: #4A90E2; margin-bottom: 10px; }
        .menu-nav { margin-top: 20px; }
        .menu-nav a { margin: 0 10px; text-decoration: none; color: #4A90E2; font-weight: bold; }
    </style>
</head>
<body>

    <!-- HALAMAN UTAMA WEB SPACE LAUNDRY ASLI DARI DOSEN LU -->
    <div class="welcome-box">
        <h1>SPACE LAUNDRY</h1>
        <p>Sistem Informasi Manajemen Laundry Berbasis Web</p>
        
        <!-- Menu navigasi ini disesuaikan persis dengan function di Controller Home.php -->
        <div class="menu-nav">
            <a href="<?= base_url('/') ?>">Home</a> | 
            <a href="<?= base_url('home/layanan') ?>">Layanan Kami</a> | 
            <a href="<?= base_url('home/harga') ?>">Daftar Harga</a>
        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="color: #777; font-size: 14px;">Selamat bekerja! Semua sistem utama siap digunakan.</p>
    </div>

    <!-- TOMBOL PENGUJIAN MELAYANG DI POJOK BAWAH (GA AKAN MERUSAK TAMPILAN DI ATAS) -->
    <div style="position: fixed; bottom: 20px; right: 20px; background: #fff; padding: 15px; border: 3px dashed #4A90E2; border-radius: 8px; z-index: 9999; font-family: sans-serif; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
        <h4 style="margin-top: 0; margin-bottom: 10px; color: #333; font-size: 14px;">🚀 Menu Pengujian Tugas</h4>
        <a href="<?= base_url('produkcontroller/downloadPdf') ?>" target="_blank" style="padding: 8px 12px; background-color: #d9534f; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; display: inline-block; margin-right: 5px;">
            🖨️ PDF (Soal 4)
        </a>
        <a href="<?= base_url('cart') ?>" style="padding: 8px 12px; background-color: #4A90E2; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; display: inline-block;">
            🛒 Cart (Soal 5)
        </a>
    </div>

</body>
</html>