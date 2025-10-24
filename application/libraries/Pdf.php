<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'third_party/fpdf/fpdf.php';

class Pdf extends FPDF {
    function Header()
    {
        // Cetak teks di pojok kanan atas (mengambang)
        $this->SetFont('Times', '', 10);

        // Pindah ke posisi absolut, bukan ikut margin
        $this->SetXY(-40, 5); // 40mm dari sisi kanan, 5mm dari atas
        $this->Cell(30, 5, 'L.A.S v.25.8.25', 0, 0, 'R');

        // Kembalikan posisi ke margin atas normal supaya konten tidak turun
        $this->SetY($this->tMargin);
    }
}
