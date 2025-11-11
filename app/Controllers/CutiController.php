<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\TemplateProcessor;

class CutiController extends BaseController
{
    public function besar()
    {
        return view('form_cuti_besar');
    }

    public function generateCutiBesarDoc()
    {
        // 1. Path ke template Anda di folder writable
        $templatePath = WRITEPATH . 'templates/template_cuti_besar.docx';

        // Pastikan file template ada
        if (!file_exists($templatePath)) {
            // Tampilkan error jika template tidak ditemukan
            throw new \RuntimeException('Template file not found at: ' . $templatePath);
        }

        // 2. Inisialisasi TemplateProcessor
        $templateProcessor = new TemplateProcessor($templatePath);

        // 3. Ambil data dari form (POST request)
        $postData = $this->request->getPost();

        // Helper function untuk konversi nama bulan ke Bahasa Indonesia
        $indonesianMonths = [
            'January'   => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
            'April'     => 'April',   'May'      => 'Mei',      'June' => 'Juni',
            'July'      => 'Juli',    'August'   => 'Agustus',  'September' => 'September',
            'October'   => 'Oktober', 'November' => 'November', 'December' => 'Desember'
        ];

        // Proses Tanggal Mulai
        $tsMulai = strtotime($postData['tanggal_mulai'] ?? '');
        $bulanMulai = $indonesianMonths[date('F', $tsMulai)] ?? '';
        $tahunMulai = date('Y', $tsMulai);

        // Proses Tanggal Selesai
        $tsSelesai = strtotime($postData['tanggal_selesai'] ?? '');
        $tanggalSelesai = date('d', $tsSelesai);
        $bulanSelesai = $indonesianMonths[date('F', $tsSelesai)] ?? '';
        $tahunSelesai = date('Y', $tsSelesai);

        // Proses Tanggal Surat (Hari Ini)
        $tsSekarang = time();
        $tanggalSekarang = date('d', $tsSekarang);
        $bulanSekarang = $indonesianMonths[date('F', $tsSekarang)] ?? '';
        $tahunSekarang = date('Y', $tsSekarang);

        // 4. Ganti placeholder di template dengan data dari form
        // Sesuaikan nama placeholder ini dengan yang ada di file .docx Anda
        $templateProcessor->setValue('Nama', $postData['nama'] ?? '');
        $templateProcessor->setValue('NIK/NBM', $postData['nik_nbm'] ?? '');
        $templateProcessor->setValue('Pangkat/Gol.rung', $postData['pangkat'] ?? '');
        $templateProcessor->setValue('Jabatan', $postData['jabatan'] ?? '');
        $templateProcessor->setValue('Unit Kerja', $postData['unit_kerja'] ?? '');
        $templateProcessor->setValue('Alamat', $postData['alamat'] ?? '');
        $templateProcessor->setValue('No.HP', $postData['no_hp'] ?? '');

        // Mengisi placeholder tanggal yang terpisah
        // Untuk Tanggal Mulai
        $templateProcessor->setValue('Tanggal_mulai_tgl', '1'); // Sesuai permintaan, tanggal mulai selalu '1'
        $templateProcessor->setValue('Tanggal_mulai_bln', $bulanMulai);
        $templateProcessor->setValue('Tanggal_mulai_thn', $tahunMulai);

        // Untuk Tanggal Selesai
        $templateProcessor->setValue('Tanggal_selesai_tgl', $tanggalSelesai);
        $templateProcessor->setValue('Tanggal_selesai_bln', $bulanSelesai);
        $templateProcessor->setValue('Tanggal_selesai_thn', $tahunSelesai);

        // Untuk Tanggal Surat 
        $templateProcessor->setValue('Tanggal_surat', $tanggalSekarang . ' ' . $bulanSekarang . ' ' . $tahunSekarang);

        // 5. Simpan file DOCX sementara untuk dikonversi
        $tempDocxPath = WRITEPATH . 'temp/' . uniqid('cuti_', true) . '.docx';
        if (!is_dir(dirname($tempDocxPath))) {
            mkdir(dirname($tempDocxPath), 0777, true);
        }
        $templateProcessor->saveAs($tempDocxPath);

        // 6. Konversi DOCX ke PDF menggunakan DomPDF
        $publicPath = FCPATH . 'generated_docs/';
        if (!is_dir($publicPath)) {
            mkdir($publicPath, 0777, true);
        }

        $safeName = url_title($postData['nama'] ?? 'pegawai', '-', true);
        $uniqueId = uniqid();
        $pdfFileName = "cuti-besar-{$safeName}-{$uniqueId}.pdf";
        $pdfSavePath = $publicPath . $pdfFileName;

        // Konfigurasi PHPWord untuk menggunakan DomPDF
        \PhpOffice\PhpWord\Settings::setPdfRendererPath(ROOTPATH . 'vendor/dompdf/dompdf');
        \PhpOffice\PhpWord\Settings::setPdfRendererName('DomPDF');

        $phpWord = IOFactory::load($tempDocxPath);
        $phpWord->save($pdfSavePath, 'PDF');

        // Hapus file DOCX sementara
        unlink($tempDocxPath);

        // 7. Redirect ke halaman preview dengan nama file PDF sebagai parameter
        return redirect()->to(site_url('cuti-besar/preview/' . $pdfFileName));
    }

    public function preview($fileName)
    {
        // Pastikan nama file aman untuk digunakan di URL dan path
        $safeFileName = esc(basename($fileName));
        $data['download_url'] = base_url('generated_docs/' . $safeFileName);

        // Tampilkan view pratinjau
        return view('preview_doc', $data);
    }

 
}