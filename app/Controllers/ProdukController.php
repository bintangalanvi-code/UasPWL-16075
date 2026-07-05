<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Dompdf\Dompdf;

class ProdukController extends Controller
{
    // 1. Ini fungsi untuk memunculkan HALAMAN UTAMA di browser (yang ada tombol merahnya)
    public function index()
    {
        return view('v_produk');
    }

    // 2. Ini fungsi yang dipicu saat tombol merah diklik untuk download PDF
    public function downloadPdf()
    {
        $dompdf = new Dompdf();
        
        // Memanggil file tampilan khusus PDF
        $html = view('v_produk_pdf');
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Otomatis mendownload file bernama dokumen-produk.pdf
        $dompdf->stream('dokumen-produk.pdf', array("Attachment" => 1));
    }
}