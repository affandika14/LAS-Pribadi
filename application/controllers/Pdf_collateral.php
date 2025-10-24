<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pdf_collateral extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_collateral', 'm_collateral_tanah');
        $this->load->library('Pdf'); // MEMANGGIL LIBRARY YANG KITA BUAT TADI
    }

    function index()
    {
        $pdf = new FPDF('P', 'mm', 'A4');
        // membuat halaman baru
        $pdf->AddPage();
        
		$pdf->SetAutoPageBreak(1,5);
        // margin
        $pdf->SetMargins(10, 10, 10);
        // setting jenis font yang akan digunakan
        $pdf->SetFont('Times', 'B', 12);
        // mencetak string 
        $pdf->Cell(79, 5.5, '6. COLLATERAL (JAMINAN)', 0, 1, '');
        $pdf->Cell(5, 5.5, '', 0, 1);

        $no = 0;
        $id_lb = $_GET['id_lb'];
        // $lb = $this->db->get_where('collateral_tanah', array('id_lb' => $id_lb))->result();
		$query_tanah = $this->db->query("SELECT * FROM collateral_tanah 
                                        JOIN usulan 
                                        ON collateral_tanah.id_lb=usulan.id_lb
                                        WHERE collateral_tanah.id_lb='$id_lb'")->result();
        foreach ($query_tanah as $data_tanah) {

            $taksiran_sppt_tanah = $data_tanah->luas_t * $data_tanah->harga_t;
            $taksiran_sppt_bangunan = $data_tanah->luas_b  * $data_tanah->harga_b;
            $taksiran_pasar_tanah = $data_tanah->luas_t  * $data_tanah->harga_t2;
            $taksiran_pasar_bangunan = $data_tanah->luas_b  * $data_tanah->harga_b2;
            $taksasi = ($taksiran_pasar_tanah + $taksiran_pasar_bangunan) * ($data_tanah->taksasi/100);

            // $ht = $data_tanah->plafond_usulan  * (125 / 100);
            // $ht = $data_tanah->ht  * (125 / 100);
            $ht = $data_tanah->ht;
            $ht_akan_ditotal[] = $ht;

            $no++;
            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(79, 5.5, $no . '. Sebidang tanah ' . $data_tanah->jenis . ' dengan kondisi :', 0, 1, '');
            $pdf->Cell(5, 5.5, '', 0, 1, '');
            $pdf->SetFont('Times', '', 12);
            $pdf->Cell(49, 5.5, 'Nama Pemilik', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_tanah->nama, 0, 1);
            $pdf->Cell(49, 5.5, 'Alamat Pemilik', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->MultiCell(0, 5.5, $data_tanah->alamat, 0, 1);
            $pdf->Cell(49, 5.5, 'No. SHM', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_tanah->no_shm, 0, 1);
            $pdf->Cell(49, 5.5, 'Lokasi Jaminan', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_tanah->lokasi, 0, 1);
            $pdf->Cell(49, 5.5, 'Tanggal Surat Ukur', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, date('d-m-Y', strtotime($data_tanah->tgl_ukur)), 0, 1);
            $pdf->Cell(49, 5.5, 'No. di Surat Ukur', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_tanah->no_ukur, 0, 1);
            $pdf->Cell(49, 5.5, 'Luas Tanah', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(10, 5.5, $data_tanah->luas_t.' M2', 0, 1);
            // $pdf->Cell(49, 5.5, 'M2', 0, 1, '');
            $pdf->Cell(49, 5.5, 'Kepemilikan	', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(59, 5.5, $data_tanah->milik, 0, 1);
            $pdf->Cell(49, 5.5, 'Keterangan', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->MultiCell(0, 5.5, $data_tanah->fisik_jaminan);
            $pdf->Cell(5, 5.5, '', 0, 1, '');

            $pdf->Cell(49, 5.5, 'Taksiran Harga', 0, 1, '');
            $pdf->Cell(49, 5.5, '- Sebidang tanah ' . $data_tanah->jenis . ' :', 0, 1, '');
            $pdf->Cell(49, 5.5, 'Taksiran harga didasarkan SPPT :', 0, 1, '');
            // $pdf->Cell(89, 5.5, 'Luas Tanah ' . $data_tanah->luas_t . ' M2 x Rp. ' . number_format($data_tanah->harga_t, 3) . ',-', 0, 0, '');
            $pdf->Cell(89, 5.5, 'Luas Tanah ' . $data_tanah->luas_t . ' M2 x Rp. ' . number_format($data_tanah->harga_t) . ',-', 0, 0, '');
            $pdf->Cell(25, 5.5, '= Rp.', 0, 0, '');
            $pdf->Cell(20, 5.5, number_format($taksiran_sppt_tanah) . ',-', 0, 1, 'R');
            // $pdf->Cell(89, 5.5, 'Luas Bangunan ' . $data_tanah->luas_b . ' M2 x Rp. ' . number_format($data_tanah->harga_b, 3) . ',-', 0, 0, '');
            $pdf->Cell(89, 5.5, 'Luas Bangunan ' . $data_tanah->luas_b . ' M2 x Rp. ' . number_format($data_tanah->harga_b) . ',-', 0, 0, '');
            $pdf->Cell(25, 5.5, '= Rp.', 0, 0, '');
            $pdf->Cell(20, 5.5, number_format($taksiran_sppt_bangunan) . ',-', 0, 1, 'R');
            $pdf->Cell(89, 5.5, 'Total ', 0, 0, '');
            $pdf->Cell(25, 5.5, '= Rp.', 0, 0, '');
            $pdf->Cell(20, 5.5, number_format($taksiran_sppt_bangunan + $taksiran_sppt_tanah) . ',-', 0, 1, 'R');
            $pdf->Cell(25, 5.5, '', 0, 1, '');

            $pdf->Cell(49, 5.5, 'Taksiran harga didasarkan Harga Pasar :', 0, 1, '');
            // $pdf->Cell(89, 5.5, 'Luas Tanah ' . $data_tanah->luas_t . ' M2 x Rp. ' . number_format($data_tanah->harga_t2,3) . ',-', 0, 0, '');
            $pdf->Cell(89, 5.5, 'Luas Tanah ' . $data_tanah->luas_t . ' M2 x Rp. ' . number_format($data_tanah->harga_t2) . ',-', 0, 0, '');
            $pdf->Cell(25, 5.5, '= Rp.', 0, 0, '');
            $pdf->Cell(20, 5.5, number_format($taksiran_pasar_tanah) . ',-', 0, 1, 'R');
            // $pdf->Cell(89, 5.5, 'Luas Bangunan ' . $data_tanah->luas_b . ' M2 x Rp. ' . number_format($data_tanah->harga_b2, 3) . ',-', 0, 0, '');
            $pdf->Cell(89, 5.5, 'Luas Bangunan ' . $data_tanah->luas_b . ' M2 x Rp. ' . number_format($data_tanah->harga_b2) . ',-', 0, 0, '');
            $pdf->Cell(25, 5.5, '= Rp.', 0, 0, '');
            $pdf->Cell(20, 5.5, number_format($taksiran_pasar_bangunan) . ',-', 0, 1, 'R');
            $pdf->Cell(89, 5.5, 'Total ', 0, 0, '');
            $pdf->Cell(25, 5.5, '= Rp.', 0, 0, '');
            $pdf->Cell(20, 5.5, number_format($taksiran_pasar_tanah + $taksiran_pasar_bangunan) . ',-', 0, 1, 'R');
            $pdf->Cell(25, 5.5, '', 0, 1, '');

            $pdf->Cell(49, 5.5, 'Taksiran Harga Bank adalah', 0, 1, '');
            $pdf->Cell(89, 5.5, 'Rp. ' . number_format($taksiran_pasar_tanah + $taksiran_pasar_bangunan) . ',- x '. $data_tanah->taksasi.' %', 0, 0, '');
            $pdf->Cell(25, 5.5, '= Rp.', 0, 0, '');
            $pdf->Cell(20, 5.5, number_format($taksasi) . ',-', 0, 1, 'R');
            $pdf->Cell(25, 5.5, '', 0, 1, '');

            // $pdf->Cell(89, 5.5, 'HT Rp. ' . number_format($data_tanah->ht) . ',- x 125%', 0, 0, '');
            $pdf->Cell(89, 5.5, 'Nilai Hak Tanggungan', 0, 0, '');
            $pdf->Cell(25, 5.5, '= Rp.', 0, 0, '');
            $pdf->Cell(20, 5.5, number_format($ht) . ',-', 0, 1, 'R');
            $pdf->Cell(25, 5.5, '', 0, 1, '');

            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(89, 5.5, 'Harga Tanah Rp. ' . number_format($taksiran_pasar_tanah) . ',-', 0, 1, '');
            $pdf->Cell(89, 5.5, 'SPPT Rp. ' . number_format($taksiran_sppt_bangunan + $taksiran_sppt_tanah) . ',-', 0, 1, '');
            $pdf->Cell(89, 5.5, 'Taksasi Rp. ' . number_format($taksasi) . ',-', 0, 1, '');



			//Harga Penilaian KJPP 
			$pdf->SetFont('Times', 'B', 12);
			$pdf->Cell(49, 5.5, 'Harga Penilaian KJJP', 0, 1, '');
			
			

			// Header tabel
			$pdf->Cell(7, 6, 'No', 1, 0, 'C');
			$pdf->Cell(45, 6, 'Nama KJJP', 1, 0, 'C');
			$pdf->Cell(44, 6, 'Agunan', 1, 0, 'C');
			$pdf->Cell(44, 6, 'Nilai Pasar', 1, 0, 'C');
			//$pdf->Cell(30, 6, 'No. SHM', 1, 0, 'C');
			$pdf->Cell(50, 6, 'Nilai Liquidasi', 1, 1, 'C');

			$pdf->SetFont('Times', '', 12);

if (!function_exists('cetakBarisKjjp1')) {
    function cetakBarisKjjp1($pdf, $no, $nama_kjjp, $agunan, $nilai_pasar, $nilai_liquidasi)
    {
    $cellHeight = 6;
    $widths = [
        'no' => 7,
        'nama_kjjp' => 45,
        'agunan' => 44,
        'nilai_pasar' => 44,
        'nilai_liquidasi' => 50
    ];

    $x = $pdf->GetX();
    $y = $pdf->GetY();

    $baris = ceil($pdf->GetStringWidth($nilai_liquidasi) / ($widths['nilai_liquidasi'] - 2));
    $tinggiBaris = max($baris, 1) * $cellHeight;

    $pdf->Cell($widths['no'], $tinggiBaris, $no, 1, 0, 'C');
    $pdf->Cell($widths['nama_kjjp'], $tinggiBaris, $nama_kjjp, 1, 0);
    $pdf->Cell($widths['agunan'], $tinggiBaris, $agunan, 1, 0);
    $pdf->Cell($widths['nilai_pasar'], $tinggiBaris, $nilai_pasar, 1, 0);

    $pdf->SetXY($x + $widths['no'] + $widths['nama_kjjp'] + $widths['agunan'] + $widths['nilai_pasar'], $y);
    $pdf->MultiCell($widths['nilai_liquidasi'], $cellHeight, $nilai_liquidasi, 1, 'L');

    if ($pdf->GetY() < $y + $tinggiBaris) {
        $pdf->SetY($y + $tinggiBaris);
    }
	}
}
cetakBarisKjjp1($pdf, 1, $data_tanah->nm_kjjp1, $data_tanah->nm_agunan1, $data_tanah->nm_npasar1, $data_tanah->nm_nliquid1);
cetakBarisKjjp1($pdf, 2, $data_tanah->nm_kjjp2, $data_tanah->nm_agunan2, $data_tanah->nm_npasar2, $data_tanah->nm_nliquid2);
cetakBarisKjjp1($pdf, 3, $data_tanah->nm_kjjp3, $data_tanah->nm_agunan3, $data_tanah->nm_npasar3, $data_tanah->nm_nliquid3);


			//$pdf->Cell(49, 5.5, '', 0, 1, '');




            $pdf->SetFont('Times', '', 12);
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->Cell(49, 5.5, 'Usulan :', 0, 1, '');
            $pdf->MultiCell(0, 5.5, $data_tanah->usulan);
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            // $pdf->AddPage();

			
			// penambahan tabel verifikasi 
			$pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(49, 5.5, 'Informasi Verifikasi', 0, 1, '');
            //$pdf->Cell(5, 5.5, '', 0, 1);
			$pdf->SetFont('Times', 'B', 12);
$pdf->SetFont('Times', 'B', 12);
// Header (total lebar = 7 + 25 + 80 + 25 + 53 = 190 mm)
$pdf->Cell(7, 6, 'No', 1, 0, 'C');
$pdf->Cell(25, 6, 'Nama', 1, 0, 'C');
$pdf->Cell(80, 6, 'Alamat', 1, 0, 'C');
$pdf->Cell(25, 6, 'Tlp. / HP', 1, 0, 'C');
$pdf->Cell(53, 6, 'Keterangan', 1, 1, 'C');

$pdf->SetFont('Times', '', 12);

// Fungsi cetak baris
if (!function_exists('cetakBaris')) {
function cetakBaris($pdf, $no, $nm, $al, $hp, $ket)
{
    $cellHeight = 6;
    $widths = [
        'no' => 7,
        'nm' => 25,
        'al' => 80,
        'hp' => 25,
        'ket' => 53
    ];

    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Hitung tinggi baris berdasarkan panjang teks keterangan
    $ketLines = ceil($pdf->GetStringWidth($ket) / ($widths['ket'] - 2));
    $baris_keterangan = max($ketLines, 1);
    $tinggiBaris = $cellHeight * $baris_keterangan;

    // Cetak Cell tetap
    $pdf->Cell($widths['no'], $tinggiBaris, $no, 1, 0, 'C');
    $pdf->Cell($widths['nm'], $tinggiBaris, $nm, 1, 0);
    $pdf->Cell($widths['al'], $tinggiBaris, $al, 1, 0);
    $pdf->Cell($widths['hp'], $tinggiBaris, $hp, 1, 0);

    // Cetak MultiCell (keterangan)
    $pdf->SetXY($x + $widths['no'] + $widths['nm'] + $widths['al'] + $widths['hp'], $y);
    $pdf->MultiCell($widths['ket'], $cellHeight, $ket, 1, 'L');

    // Atur Y jika belum turun otomatis
    if ($pdf->GetY() < $y + $tinggiBaris) {
        $pdf->SetY($y + $tinggiBaris);
    }
	}
}

// Cetak data 3 baris
cetakBaris($pdf, 1, $data_tanah->nm11, $data_tanah->al11, $data_tanah->hp11, $data_tanah->keterangan00);
cetakBaris($pdf, 2, $data_tanah->nm22, $data_tanah->al22, $data_tanah->hp22, $data_tanah->keterangan11);
cetakBaris($pdf, 3, $data_tanah->nm33, $data_tanah->al33, $data_tanah->hp33, $data_tanah->keterangan22);
$pdf->Cell(49, 5.5, '', 0, 1, '');
        }

        
        //JIKA JAMINAN HANYA TANAH
        $cek_coll_kendaraan = $this->db->get_where('collateral', array('id_lb' => $id_lb))->result();
        $cek_coll_tanah = $this->db->get_where('collateral_tanah', array('id_lb' => $id_lb))->result();
        $ht_total = array_sum($ht_akan_ditotal);
        if($cek_coll_tanah != null && $cek_coll_kendaraan == null){

            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(89, 5.5, 'Total HT sesuai perhitungan analisa AO = Rp. ' . number_format($ht_total), 0, 1, '');
            $pdf->Cell(89, 5.5, 'HT sesuai ketentuan 125% dari plafond  = Rp. ' . number_format($data_tanah->plafond_usulan * (125 / 100)), 0, 1, '');
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->SetFont('Times', '', 12);
            // $pdf->AddPage();
        }else{
            
        }


		$nl_akan_ditotal = []; // ← inisialisasi sekali saja, sebelum loop

$query_kendaraan = $this->db->get_where('collateral', array('id_lb' => $id_lb))->result();

foreach ($query_kendaraan as $data_kendaraan) {
    if($data_kendaraan->persentase == null){
        $persentase = 70;
    } else {
        $persentase = $data_kendaraan->persentase;
    }

    $taksasi_kendaraan = $data_kendaraan->taksiran * ($persentase / 100);

    $nl = $data_kendaraan->nl;
    $nl_akan_ditotal[] = $nl;
    $no++;


// lalu, setelah loop:
//$total_nilai_kendaraan = array_sum($nl_akan_ditotal);

        /*$query_kendaraan = $this->db->get_where('collateral', array('id_lb' => $id_lb))->result();
        foreach ($query_kendaraan as $data_kendaraan) {
            
			$nl_akan_ditotal = []; // default kosong
            if($data_kendaraan->persentase == null){
                $persentase = 70;
            }else{
                $persentase = $data_kendaraan->persentase;
            }
            $taksasi_kendaraan = $data_kendaraan->taksiran  * ($persentase / 100);

            $nl = $data_kendaraan->nl;
            $nl_akan_ditotal[] = $nl;
            $no++;*/
            
            $pdf->AddPage();//auto page break
            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(79, 5.5, $no . '. Kendaraan bermotor roda ' . $data_kendaraan->roda, 0, 1, '');
            $pdf->Cell(5, 5.5, '', 0, 1, '');
            $pdf->SetFont('Times', '', 12);
            $pdf->Cell(49, 5.5, 'Nomor Polisi', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_kendaraan->nopol, 0, 1);
            $pdf->Cell(49, 5.5, 'Nama di STNK', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_kendaraan->nama_stnk, 0, 1);
            $pdf->Cell(49, 5.5, 'Alamat', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->MultiCell(0, 5.5, $data_kendaraan->alamat, 0, 1);
            $pdf->Cell(49, 5.5, 'Merk / Type', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_kendaraan->type, 0, 1);
            $pdf->Cell(49, 5.5, 'Jenis / Model', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_kendaraan->jenis, 0, 1);
            $pdf->Cell(49, 5.5, 'Tahun', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(0, 5.5, $data_kendaraan->tahun, 0, 1);
            $pdf->Cell(49, 5.5, 'Warna', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(59, 5.5, $data_kendaraan->warna, 0, 1);
            $pdf->Cell(49, 5.5, 'Isi Silinder	', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(59, 5.5, $data_kendaraan->silinder, 0, 1);
            $pdf->Cell(49, 5.5, 'No. Rangka', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(59, 5.5, $data_kendaraan->no_rangka, 0, 1);
            $pdf->Cell(49, 5.5, 'No. Mesin', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(59, 5.5, $data_kendaraan->no_mesin, 0, 1);
            $pdf->Cell(49, 5.5, 'No. BPKB', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(59, 5.5, $data_kendaraan->no_bpkb, 0, 1);
            $pdf->Cell(49, 5.5, 'Kepemilikan', 0, 0, '');
            $pdf->Cell(5, 5.5, ':', 0, 0, '');
            $pdf->Cell(59, 5.5, $data_kendaraan->milik, 0, 1);
            $pdf->Cell(5, 5.5, '', 0, 1, '');

            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(89, 5.5, 'Harga pasaran Rp. ' . number_format($data_kendaraan->taksiran) . ',-', 0, 1, '');
            $pdf->Cell(89, 5.5, 'Taksasi harga bank Rp. ' . number_format($taksasi_kendaraan) . ',-', 0, 1, '');
            $pdf->Cell(89, 5.5, '', 0, 1, '');

            $pdf->SetFont('Times', '', 12);
            $pdf->Cell(89, 5.5, 'NL Rp. ' . number_format($data_kendaraan->nl) . ',-', 0, 1, '');
            $pdf->Cell(89, 5.5, '', 0, 1, '');

            $pdf->Cell(49, 5.5, 'Usulan :', 0, 1, '');
            $pdf->MultiCell(0, 5.5, $data_kendaraan->usulan);
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            // $pdf->AddPage();
        }

        $nl_total = array_sum($nl_akan_ditotal);
        //JIKA JAMINAN HANYA KENDARAAN
        $cek_coll_kendaraan = $this->db->get_where('collateral', array('id_lb' => $id_lb))->result();
        $cek_coll_tanah = $this->db->get_where('collateral_tanah', array('id_lb' => $id_lb))->result();
        if($cek_coll_kendaraan != null && $cek_coll_tanah == null){

            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(89, 5.5, 'Total Nilai Likuidasi = Rp. ' . number_format($nl_total), 0, 1, '');
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->SetFont('Times', '', 12);
            // $pdf->AddPage();
        }elseif($cek_coll_kendaraan != null && $cek_coll_tanah != null){

            $pdf->SetFont('Times', 'B', 12);
            $pdf->Cell(89, 5.5, 'Total Nilai Jaminan (HT + NL) Sesuai Usulan AO = Rp. ' . number_format($nl_total + $ht_total), 0, 1, '');
            $pdf->Cell(89, 5.5, 'Total Nilai Jaminan (HT + NL) Minimal 125% dari plafond = Rp. ' . number_format($data_tanah->plafond_usulan * (125 / 100)), 0, 1, '');
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->Cell(49, 5.5, '', 0, 1, '');
            $pdf->SetFont('Times', '', 12);
            // $pdf->AddPage();                     
        }else{

        }

        $pdf->Output('Collateral','I');
    }


}
