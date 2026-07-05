<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

// 1. Panggil library Dompdf di sini
use Dompdf\Dompdf;
use Dompdf\Options;

class ProdukController extends BaseController
{
    public function index()
    {
        return view('v_produk');
    }

    // 2. Tambahkan fungsi download PDF ini
    public function downloadPdf()
    {
        // Setup opsi Dompdf agar bisa membaca layout dengan baik
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);

        // Ambil tampilan HTML dari file view khusus cetak (v_produk_pdf)
        $html = view('v_produk_pdf');

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); // Ukuran kertas A4 tegak
        $dompdf->render();

        // Download otomatis file PDF-nya
        return $dompdf->stream("halaman-produk.pdf", ["Attachment" => true]);
    }
}