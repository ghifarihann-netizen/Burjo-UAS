<?php

namespace App\Controllers;

use App\Models\MenuModel;
use CodeIgniter\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;

class Laporan extends Controller
{
    /**
     * Menghasilkan file PDF daftar menu burjo.
     * Route: GET /laporan/pdf
     */
    public function pdfMenu()
    {
        $menuModel = new MenuModel();
        $data['menu'] = $menuModel->orderBy('kategori', 'ASC')->findAll();

        // Render view HTML biasa dulu, lalu diubah jadi PDF
        $html = view('laporan/menu_pdf', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new Dompdf($options);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html);
        $dompdf->render();

        // 'stream' langsung menampilkan di browser (bisa didownload dari sana)
        // ganti ke 'Attachment' => true kalau mau langsung force download
        $dompdf->stream('laporan-menu-burjo.pdf', ['Attachment' => false]);

        return $this->response->getBody();
    }
}
