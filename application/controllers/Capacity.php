<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Capacity extends CI_Controller
{
     private $cashflow_data;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_capacity');
        $this->load->model('m_capital');
        $this->load->helper('url');
        $this->load->library(array('session'));
    }

    public function index()
    {
        $data['id_lb'] = $_GET['id_lb'];
        $data['title'] = 'Capacity';
        $data['user'] = $this->db->get_where('user', ['email' =>
        $this->session->userdata('email')])->row_array();
        $data['query'] = $this->m_capacity->tampil_data();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('kredit/capacity', $data);
        $this->load->view('templates/footer');
    }
    
    //CRUD dengan jquery Ajax
    function data_capa()
    {
        $id_lb = $this->input->post('id_lb');
        $data = $this->m_capacity->capa_list($id_lb);
        echo json_encode($data);
    }

    function get_capa()
    {
        $id_cap = $this->input->get('id');
        $data = $this->m_capacity->get_capa_by_kode($id_cap);
        echo json_encode($data);
    }

    // GANTI FUNGSI update_capa() LAMA ANDA DENGAN YANG INI
public function update_capa()
{
    // Mengambil semua data dari $_POST, persis seperti cara asli Anda
    $id_cap = $this->input->post('id_cap');
    $id_lb = $this->input->post('id_lb');
    $nama_usaha = $this->input->post('nama_usaha');
    $sektor = $this->input->post('sektor');
    $bidang = $this->input->post('bidang');
    $alamat_usaha = $this->input->post('alamat_usaha');
    $status_usaha = $this->input->post('status_usaha');
    $tlp_usaha = $this->input->post('tlp_usaha');
    $tgl_mulai = $this->input->post('tgl_mulai');
    $tgl_nasabah = $this->input->post('tgl_nasabah');
    $akta = $this->input->post('akta');
    $tgl_akta = $this->input->post('tgl_akta');
    $npwp = $this->input->post('npwp');
    $tgl_npwp = $this->input->post('tgl_npwp');
    $usaha_skrg = $this->input->post('usaha_skrg');
    $alokasi1 = $this->input->post('alokasi1');
    $alokasi2 = $this->input->post('alokasi2');
    $alokasi3 = $this->input->post('alokasi3');
    $dana1 = $this->input->post('dana1');
    $dana2 = $this->input->post('dana2');
    $dana3 = $this->input->post('dana3');
    $total = ($dana1 ? (int)preg_replace("/[^0-9]/", "", $dana1) : 0) + 
             ($dana2 ? (int)preg_replace("/[^0-9]/", "", $dana2) : 0) + 
             ($dana3 ? (int)preg_replace("/[^0-9]/", "", $dana3) : 0);
    $usaha_realisasi = $this->input->post('usaha_realisasi');

    // --- BARIS BARU YANG PENTING: Ambil juga data slik dari form ---
    $slik_data = $this->input->post('slik');
    
    // Memanggil fungsi update_capa di model dengan SEMUA data yang dibutuhkan, termasuk slik
    $result = $this->m_capacity->update_capa($id_cap, $id_lb, $nama_usaha, $sektor, $bidang, $alamat_usaha, $status_usaha, $tlp_usaha, $tgl_mulai, $tgl_nasabah, $akta, $tgl_akta, $npwp, $tgl_npwp, $usaha_skrg, $alokasi1, $alokasi2, $alokasi3, $dana1, $dana2, $dana3, $total, $usaha_realisasi, $slik_data);

    // Menyiapkan dan mengirim respon JSON ke AJAX
    if ($result) {
        $response = ['status' => 'success', 'message' => 'Data berhasil diperbarui.'];
    } else {
        $response = ['status' => 'error', 'message' => 'Gagal memperbarui data.'];
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}

    function delete_capa()
    {
        $id_cap = $this->input->post('kode');
        $data = $this->m_capacity->delete_capa($id_cap);
        echo json_encode($data);
    }
    //End CRUD Jquery Ajax

    public function add()
{
    $id_cap = $this->input->post('id_cap');
    // Jika 'id_cap' tidak ada dari form, cek dari 'id_lb' sebagai alternatif
    if (empty($id_cap)) {
        $id_lb = $this->input->post('id_lb');
        $query = $this->db->get_where('capacity', ['id_lb' => $id_lb])->num_rows();
    } else {
        $query = $this->m_capacity->cek_id($id_cap)->num_rows();
    }
    
    $result = false; // Set default result ke false

    if (empty($query)) {
        // Panggil method add_data dan simpan hasilnya (true/false)
        $result = $this->m_capacity->add_data($id_cap);
    } else {
        // Panggil method edit_data dan simpan hasilnya (true/false)
        $result = $this->m_capacity->edit_data($id_cap);
    }

    // Siapkan respon berdasarkan hasil dari model
    if ($result) {
        $response = ['status' => 'success', 'message' => 'Data berhasil disimpan.'];
    } else {
        $response = ['status' => 'error', 'message' => 'Gagal menyimpan data.'];
    }

    // Atur header sebagai JSON dan kirim respon
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}

    public function next()
    {
        $id_lb = $_GET['id_lb'];
        redirect('capital?id_lb=' . $id_lb);
    }

	// public function templateword()
    // {
    //     $id_lb = $_GET['id_lb'];
    //     require 'vendor/autoload.php';
    //     $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor("C:/xampp/htdocs/analisakredit/capacity.docx");
    //     $surat = $this->db->query("SELECT * FROM capacity WHERE id_lb='$id_lb'");
    //     foreach ($surat->result() as $row) {
    //         if($row->tgl_mulai == '0000-00-00'){
    //             $tgl_mulai = '-';
    //         } else {
    //             $tgl_mulai = date('d-m-Y', strtotime($row->tgl_mulai));
    //         }
            
    //         if($row->tgl_nasabah == '0000-00-00'){
    //             $tgl_nasabah = '-';
    //         } else {
    //             $tgl_nasabah = date('d-m-Y', strtotime($row->tgl_nasabah));
    //         }
            
    //         if($row->tgl_akta == '0000-00-00'){
    //             $tgl_akta = '-';
    //         } else {
    //             $tgl_akta = date('d-m-Y', strtotime($row->tgl_akta));
    //         }
            
    //         if($row->tgl_npwp == '0000-00-00'){
    //             $tgl_npwp = '-';
    //         } else {
    //             $tgl_npwp = date('d-m-Y', strtotime($row->tgl_npwp));
    //         }

    //         $templateProcessor->setValues([
    //             'nama_usaha'    => $row->nama_usaha,
    //             'sektor'        => $row->sektor,
    //             'bidang'        => $row->bidang,
    //             'status_usaha'  => $row->status_usaha,
    //             'alamat_usaha'  => $row->alamat_usaha,
    //             'tlp_usaha'     => $row->tlp_usaha,
    //             'tgl_mulai'     => $tgl_mulai,
    //             'tgl_nasabah'   => $tgl_nasabah,
    //             'akta'          => $row->akta,
    //             'tgl_akta'      => $tgl_akta,
    //             'npwp'          => $row->npwp,
    //             'tgl_npwp'      => $tgl_npwp,
    //             'usaha_skrg'    => $row->usaha_skrg,
    //             'alokasi1'    => $row->alokasi1,
    //             'alokasi2'    => $row->alokasi2,
    //             'alokasi3'    => $row->alokasi3,
    //             // 'dana1'    => number_format($row->dana1),
    //             // 'dana2'    => number_format($row->dana2),
    //             // 'dana3'    => number_format($row->dana3),
    //             // 'total'    => number_format($row->total),
    //             'dana1'    => $row->dana1,
    //             'dana2'    => $row->dana2,
    //             'dana3'    => $row->dana3,
    //             'total'    => $row->total,
    //             'usaha_realisasi'    => $row->usaha_realisasi,
    //         ]);
    //         $next = $this->db->query("SELECT * FROM latar_belakang WHERE id_lb='$id_lb'");
    //         foreach ($next->result() as $row) {
    //             $pathToSave = "C:/xampp/htdocs/analisakredit/cache/" . $row->nama_debitur . date('d-m-y') . ".docx";
    //             $templateProcessor->saveAs($pathToSave);
    //             force_download('C:/xampp/htdocs/analisakredit/cache/' . $row->nama_debitur . date('d-m-y') . '.docx', NULL);
    //             @unlink('C:/xampp/htdocs/analisakredit/cache/' . $row->nama_debitur . date('d-m-y') . '.docx');
    //         }
    //         /*redirect('capacity/next?id_lb=' . $row->id_lb);*/
    //     }
    //     redirect('main?id_lb=' . $row->id_lb);
    // }

//     public function templateword()
// {
//     $id_lb = $_GET['id_lb'];
//     require 'vendor/autoload.php';

//     // --- PERUBAHAN UTAMA ADA DI SINI ---
//     // Hapus path yang lama (hardcoded ke XAMPP)
//     // $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor("C:/xampp/htdocs/analisakredit/capacity.docx");

//     // Gunakan path dinamis yang benar menggunakan FCPATH CodeIgniter
//     $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(FCPATH . "capacity.docx");
//     // --- AKHIR PERUBAHAN ---


//     // --- BAGIAN 1: Mengambil dan mengisi data utama (capacity) ---
//     $surat = $this->db->query("SELECT * FROM capacity WHERE id_lb='$id_lb'");
//     $row_capacity = $surat->row(); 

//     if ($row_capacity) {
//         $tgl_mulai = ($row_capacity->tgl_mulai == '0000-00-00' || empty($row_capacity->tgl_mulai)) ? '-' : date('d-m-Y', strtotime($row_capacity->tgl_mulai));
//         $tgl_nasabah = ($row_capacity->tgl_nasabah == '0000-00-00' || empty($row_capacity->tgl_nasabah)) ? '-' : date('d-m-Y', strtotime($row_capacity->tgl_nasabah));
//         $tgl_akta = ($row_capacity->tgl_akta == '0000-00-00' || empty($row_capacity->tgl_akta)) ? '-' : date('d-m-Y', strtotime($row_capacity->tgl_akta));
//         $tgl_npwp = ($row_capacity->tgl_npwp == '0000-00-00' || empty($row_capacity->tgl_npwp)) ? '-' : date('d-m-Y', strtotime($row_capacity->tgl_npwp));

//         $templateProcessor->setValues([
//             'nama_usaha'      => $row_capacity->nama_usaha,
//             'sektor'          => $row_capacity->sektor,
//             'bidang'          => $row_capacity->bidang,
//             'status_usaha'    => $row_capacity->status_usaha,
//             'alamat_usaha'    => $row_capacity->alamat_usaha,
//             'tlp_usaha'       => $row_capacity->tlp_usaha,
//             'tgl_mulai'       => $tgl_mulai,
//             'tgl_nasabah'     => $tgl_nasabah,
//             'akta'            => $row_capacity->akta,
//             'tgl_akta'        => $tgl_akta,
//             'npwp'            => $row_capacity->npwp,
//             'tgl_npwp'        => $tgl_npwp,
//             'usaha_skrg'      => $row_capacity->usaha_skrg,
//             'alokasi1'        => $row_capacity->alokasi1,
//             'alokasi2'        => $row_capacity->alokasi2,
//             'alokasi3'        => $row_capacity->alokasi3,
//             'dana1'           => number_format($row_capacity->dana1),
//             'dana2'           => number_format($row_capacity->dana2),
//             'dana3'           => number_format($row_capacity->dana3),
//             'total'           => number_format($row_capacity->total),
//             'usaha_realisasi' => $row_capacity->usaha_realisasi,
//         ]);
//     }

//     // --- BAGIAN 2: Mengambil dan mengisi data SLIK ---
//     $slik_query = $this->db->query("SELECT * FROM tbl_slik WHERE id_lb='$id_lb'");
//     $slik_data = $slik_query->result_array();

//     if (!empty($slik_data)) {
//         $templateProcessor->cloneRow('slik.no', count($slik_data));
//         $i = 1;
//         foreach ($slik_data as $slik) {
//             $templateProcessor->setValue('slik.no#'.$i, $i);
//             $templateProcessor->setValue('slik.bank#'.$i, $slik['bank']);
//             $templateProcessor->setValue('slik.plafond#'.$i, number_format($slik['plafond']));
//             $templateProcessor->setValue('slik.saldo#'.$i, number_format($slik['saldo']));
//             $templateProcessor->setValue('slik.bunga#'.$i, $slik['bunga']);
//             $templateProcessor->setValue('slik.angsuran#'.$i, number_format($slik['angsuran']));
//             $templateProcessor->setValue('slik.keterangan#'.$i, $slik['keterangan']);
//             $i++;
//         }
//     } else {
//         $templateProcessor->setValues([
//             'slik.no'         => '1',
//             'slik.bank'       => '-',
//             'slik.plafond'    => '-',
//             'slik.saldo'      => '-',
//             'slik.bunga'      => '-',
//             'slik.angsuran'   => '-',
//             'slik.keterangan' => 'Tidak ada data.',
//         ]);
//     }

//     // --- BAGIAN 3: Menyimpan dan mengunduh file ---
//     $next = $this->db->query("SELECT * FROM latar_belakang WHERE id_lb='$id_lb'");
//     $row_latar_belakang = $next->row();

//     if ($row_latar_belakang) {
//         $nama_file = $row_latar_belakang->nama_debitur . ' - Capacity - ' . date('d-m-Y') . ".docx";
//         $pathToSave = FCPATH . "cache/" . $nama_file; // Gunakan FCPATH juga di sini
//         $templateProcessor->saveAs($pathToSave);
//         force_download($pathToSave, NULL);
//         @unlink($pathToSave);
//     } else {
//         redirect('main?error=datanotfound');
//     }
// }
private function _load_cashflow_data($id_lb)
    {
        // Fungsi ini akan mengambil data dari cashflow_a sekali saja
        // dan menyimpannya di properti agar bisa dipakai oleh fungsi lain
        if ($this->cashflow_data === null) {
            $this->cashflow_data = $this->db->get_where('cashflow_a', ['id_lb' => $id_lb])->row();
        }
    }
public function templateword()
{
    $id_lb = $_GET['id_lb'];
     $this->_load_cashflow_data($id_lb);
    require 'vendor/autoload.php';
    $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor(FCPATH . "capacity.docx");
    // --- BARU: Ambil nomor versi dari config dan isikan ke placeholder ---
    $app_version = $this->config->item('app_version');
    $templateProcessor->setValue('app_version', $app_version);
    // --- AKHIR BAGIAN BARU ---


    // --- BAGIAN 1: Mengambil dan mengisi data utama (dari tabel 'capacity') ---
    $surat = $this->db->query("SELECT * FROM capacity WHERE id_lb='$id_lb'");
    $row_capacity = $surat->row(); 

    if ($row_capacity) {
        $tgl_mulai = ($row_capacity->tgl_mulai == '0000-00-00' || empty($row_capacity->tgl_mulai)) ? '-' : date('d-m-Y', strtotime($row_capacity->tgl_mulai));
        $tgl_nasabah = ($row_capacity->tgl_nasabah == '0000-00-00' || empty($row_capacity->tgl_nasabah)) ? '-' : date('d-m-Y', strtotime($row_capacity->tgl_nasabah));
        $tgl_akta = ($row_capacity->tgl_akta == '0000-00-00' || empty($row_capacity->tgl_akta)) ? '-' : date('d-m-Y', strtotime($row_capacity->tgl_akta));
        $tgl_npwp = ($row_capacity->tgl_npwp == '0000-00-00' || empty($row_capacity->tgl_npwp)) ? '-' : date('d-m-Y', strtotime($row_capacity->tgl_npwp));

        $templateProcessor->setValues([
            'nama_usaha'      => $row_capacity->nama_usaha,
            'sektor'          => $row_capacity->sektor,
            'bidang'          => $row_capacity->bidang,
            'status_usaha'    => $row_capacity->status_usaha,
            'alamat_usaha'    => $row_capacity->alamat_usaha,
            'tlp_usaha'       => $row_capacity->tlp_usaha,
            'tgl_mulai'       => $tgl_mulai,
            'tgl_nasabah'     => $tgl_nasabah,
            'akta'            => $row_capacity->akta,
            'tgl_akta'        => $tgl_akta,
            'npwp'            => $row_capacity->npwp,
            'tgl_npwp'        => $tgl_npwp,
            'usaha_skrg'      => $row_capacity->usaha_skrg,
            'alokasi1'        => $row_capacity->alokasi1,
            'alokasi2'        => $row_capacity->alokasi2,
            'alokasi3'        => $row_capacity->alokasi3,
            'dana1' => !empty($row_capacity->dana1) ? number_format($row_capacity->dana1) : '-',
'dana2' => !empty($row_capacity->dana2) ? number_format($row_capacity->dana2) : '-',
'dana3' => !empty($row_capacity->dana3) ? number_format($row_capacity->dana3) : '-',
'total' => !empty($row_capacity->total) ? number_format($row_capacity->total) : '-',
            'usaha_realisasi' => $row_capacity->usaha_realisasi,
        ]);
    }

    // --- BAGIAN 2: Mengambil dan mengisi data SLIK (dari tabel 'tbl_slik') ---
    $slik_query = $this->db->query("SELECT * FROM tbl_slik WHERE id_lb='$id_lb'");
    $slik_data = $slik_query->result_array();

    if (!empty($slik_data)) {
        $templateProcessor->cloneRow('slik.no', count($slik_data));
        $i = 1;
        foreach ($slik_data as $slik) {
            $templateProcessor->setValue('slik.no#'.$i, $i);
            $templateProcessor->setValue('slik.bank#'.$i, $slik['bank']);
            $templateProcessor->setValue('slik.plafond#'.$i, number_format($slik['plafond']));
            $templateProcessor->setValue('slik.saldo#'.$i, number_format($slik['saldo']));
            $templateProcessor->setValue('slik.bunga#'.$i, $slik['bunga']);
            $templateProcessor->setValue('slik.angsuran#'.$i, number_format($slik['angsuran']));
            $templateProcessor->setValue('slik.keterangan#'.$i, $slik['keterangan']);
            $i++;
        }
    } else {
        $templateProcessor->setValues([
            'slik.no'         => '1',
            'slik.bank'       => '-',
            'slik.plafond'    => '-',
            'slik.saldo'      => '-',
            'slik.bunga'      => '-',
            'slik.angsuran'   => '-',
            'slik.keterangan' => 'Tidak ada data.',
        ]);
    }

    // --- Sub-bagian 2b: BARU - Mengisi ringkasan Pinjaman 1, 2, 3 dari data SLIK ---
    $pinjaman_1 = isset($slik_data[0]['saldo']) ? $slik_data[0]['saldo'] : 0;
    $pinjaman_2 = isset($slik_data[1]['saldo']) ? $slik_data[1]['saldo'] : 0;
    $pinjaman_3 = isset($slik_data[2]['saldo']) ? $slik_data[2]['saldo'] : 0;
    $total_pinjaman_slik = $pinjaman_1 + $pinjaman_2 + $pinjaman_3;

    // Mengisi placeholder pinjaman di kedua bagian template
    $templateProcessor->setValues([
        'pinjaman_1'     => number_format($pinjaman_1),
        'pinjaman_2'     => number_format($pinjaman_2),
        'pinjaman_3'     => number_format($pinjaman_3),
        'pinjaman_total' => number_format($total_pinjaman_slik),
        'pinjaman_1_2'   => number_format($pinjaman_1),
        'pinjaman_2_2'   => number_format($pinjaman_2),
        'pinjaman_3_2'   => number_format($pinjaman_3),
        'pinjaman_total_2' => number_format($total_pinjaman_slik),
    ]);

    // --- BAGIAN 3: Mengambil dan mengisi data dari 'capital_a' dan 'capital_b' ---
    
    // ====================================================================================
    // == BAGIAN YANG DIPERBAIKI: Mengambil dan mengisi data dari capital_a dan capital_b ==
    // ====================================================================================

    // --- PROSES DATA DARI TABEL capital_b (UNTUK BAGIAN PERTAMA / BEFORE) ---
// Query yang diperbaiki - sekarang mengambil data yang sama dengan $lb
$capital_b_query = $this->db->query("SELECT capital_b.*, latar_belakang.nama_debitur 
                                     FROM capital_b 
                                     JOIN latar_belakang ON capital_b.id_lb=latar_belakang.id_lb
                                     WHERE capital_b.id_lb='$id_lb'");
$capital_b = $capital_b_query->row();

if ($capital_b) {
    $total_aktiva_lancar_b = (float)($capital_b->kas ?? 0) + (float)($capital_b->tabungan ?? 0) +
                             (float)($capital_b->deposito ?? 0) + (float)($capital_b->piutang ?? 0) +
                             (float)($capital_b->peralatan ?? 0) + (float)($capital_b->barang ?? 0) +
                             (float)($capital_b->barang2 ?? 0) + (float)($capital_b->barang3 ?? 0) +
                             (float)($capital_b->sewa ?? 0) + (float)($capital_b->lahan ?? 0) +
                             (float)($capital_b->gedung ?? 0) + (float)($capital_b->operasional ?? 0) +
                             (float)($capital_b->lain ?? 0);
    // BEFORE: Data LANGSUNG dari database (tanpa penambahan method)
    // SAMA seperti PDF Document 3
    
    $templateProcessor->setValues([
    // Header
    'cif_before'  => $capital_b->id_lb,
    'nama_before' => $capital_b->nama_debitur,
    
    // ========================================
    // AKTIVA PRODUKTIF
    // ========================================
    'aktiva_kas'      => number_format((float)($capital_b->kas ?? 0)),
    'aktiva_tab'      => number_format((float)($capital_b->tabungan ?? 0)),
    'aktiva_deposito' => number_format((float)($capital_b->deposito ?? 0)),
    'aktiva_piutang'  => number_format((float)($capital_b->piutang ?? 0)),
    'aktiva_alat'     => number_format((float)($capital_b->peralatan ?? 0)),
    'aktiva_brg'      => number_format((float)($capital_b->barang ?? 0)),
    'aktiva_brg2'     => number_format((float)($capital_b->barang2 ?? 0)),
    'aktiva_brg3'     => number_format((float)($capital_b->barang3 ?? 0)),
    'aktiva_sewa'     => number_format((float)($capital_b->sewa ?? 0)),
    'aktiva_lahan'    => number_format((float)($capital_b->lahan ?? 0)),
    'aktiva_gedung'   => number_format((float)($capital_b->gedung ?? 0)),
    'aktiva_kend'     => number_format((float)($capital_b->operasional ?? 0)),
    'aktiva_lain'     => number_format((float)($capital_b->lain ?? 0)),

    // jumlah dari aktiva lancar
    'aktiva_total' => number_format((float)$this->aktivaLancar_b()),
    
    // ========================================
    // AKTIVA LAINNYA (AKTIVA TETAP)
    // ========================================
    'aktiva_tanah'      => number_format((float)($capital_b->tanah ?? 0)),
    'aktiva_bangunan'   => number_format((float)($capital_b->bangunan ?? 0)),
    'aktiva_kendaraan'  => number_format((float)($capital_b->kendaraan ?? 0)),
    'aktiva_inventaris' => number_format((float)($capital_b->inventaris ?? 0)),
    'aktiva_lain2'      => number_format((float)($capital_b->lain2 ?? 0)),
    
	'jumlah_aktiva_tetap' => number_format((float)$this->aktivaTetap_sebelum()),
   
    // ========================================
    // KEWAJIBAN (HUTANG)
    // ========================================
    'hutang_jpk'    => number_format((float)($capital_b->hutang_jpk ?? 0)),
    'hutang_jpg'    => number_format((float)($capital_b->hutang_jpg ?? 0)),
    'hutang_lain'   => number_format((float)($capital_b->hutang_lain ?? 0)),
    'hutang_dagang' => number_format((float)($capital_b->hutang_dagang ?? 0)),
    
]);
}

// --- PROSES DATA DARI TABEL capital_a (UNTUK BAGIAN KEDUA / AFTER) ---
$capital_a_query = $this->db->query("SELECT capital_a.*, latar_belakang.nama_debitur 
                                     FROM capital_a 
                                     JOIN latar_belakang ON capital_a.id_lb=latar_belakang.id_lb
                                     WHERE capital_a.id_lb='$id_lb'");
$capital_a = $capital_a_query->row();

if ($capital_a) {
    // ==========================================
    // STEP 1: INSERT/UPDATE ke capital_cache
    // (Sama seperti di PDF - untuk menyimpan data final)
    // ==========================================
    $capital = array(
        'id_lb'         => $id_lb,
        'kas'           => $capital_a->kas + $this->kas(),
        'tabungan'      => $capital_a->tabungan + $this->tabungan(),
        'deposito'      => $capital_a->deposito + $this->deposito(),
        'piutang'       => $capital_a->piutang + $this->piutang(),
        'peralatan'     => $capital_a->peralatan + $this->peralatan(),
        'barang'        => $capital_a->barang + $this->barang1(),
        'barang2'       => $capital_a->barang2 + $this->barang2(),
        'barang3'       => $capital_a->barang3 + $this->barang3(),
        'sewa'          => $capital_a->sewa + $this->sewa(),
        'lahan'         => $capital_a->lahan + $this->lahan(),
        'gedung'        => $capital_a->gedung + $this->gedung(),
        'operasional'   => $capital_a->operasional + $this->operasional(),
        'lain'          => $capital_a->lain + $this->Lain(),
        'total_al'      => $this->aktivaLancar(),
        'tanah'         => $capital_a->tanah + $this->tanah(),
        'bangunan'      => $capital_a->bangunan + $this->bangunan(),
        'kendaraan'     => $capital_a->kendaraan + $this->kendaraan(),
        'inventaris'    => $capital_a->inventaris + $this->inventaris(),
        'lain2'         => $capital_a->lain2 + $this->lain2(),
        'total_at'      => $this->aktivaTetap(),
        'hutang_jpk'    => $capital_a->hutang_jpk + $this->hutangPendek(),
        'hutang_jpg'    => $capital_a->hutang_jpg + $this->hutangPanjang(),
        'hutang_dagang' => $capital_a->hutang_dagang + $this->hutangDagang(),
        'hutang_lain'   => $capital_a->hutang_lain + $this->hutangLain(),
        'laba_rugi'     => $this->surplus(),
        'modal'         => $this->modal(),
        'harta'         => $this->aktivaTetap(),
        'total_hutang'  => $this->totalHutang(),
        'total_aset'    => $this->aset(),
        'total_kjb'     => $this->aset(),
        'total_angsuran'=> $this->kreditAngsuran(),
    );

    // Cek apakah data sudah ada
    $query = $this->m_capital->cek_idlb($id_lb)->num_rows();
    if (empty($query)) {
        $this->db->insert('capital_cache', $capital);
    } else {
        $this->db->where('id_lb', $id_lb);
        $this->db->update('capital_cache', $capital);
    }

    // ==========================================
    // STEP 2: ISI TEMPLATE WORD
    // AFTER: Data + method (SAMA seperti PDF Document 2)
    // ==========================================
    
    $templateProcessor->setValues([
    // Header
    'cif_after'  => $capital_a->id_lb,
    'nama_after' => $capital_a->nama_debitur,
    
    // ========================================
    // AKTIVA PRODUKTIF
    // ========================================
    'aktiva_kas_2'      => number_format((float)($capital_a->kas + $this->kas() + $this->surplus())),
    'aktiva_tab_2'      => number_format((float)($capital_a->tabungan + $this->tabungan())),
    'aktiva_deposito_2' => number_format((float)($capital_a->deposito + $this->deposito())),
    'aktiva_piutang_2'  => number_format((float)($capital_a->piutang + $this->piutang())),
    'aktiva_alat_2'     => number_format((float)($capital_a->peralatan + $this->peralatan())),
    'aktiva_brg_2'      => number_format((float)($capital_a->barang + $this->barang1())),
    'aktiva_brg2_2'     => number_format((float)($capital_a->barang2 + $this->barang2())),
    'aktiva_brg3_2'     => number_format((float)($capital_a->barang3 + $this->barang3())),
    'aktiva_sewa_2'     => number_format((float)($capital_a->sewa + $this->sewa())),
    'aktiva_lahan_2'    => number_format((float)($capital_a->lahan + $this->lahan())),
    'aktiva_gedung_2'   => number_format((float)($capital_a->gedung + $this->gedung())),
    'aktiva_kend_2'     => number_format((float)($capital_a->operasional + $this->operasional())),
    'aktiva_lain_2'     => number_format((float)($capital_a->lain + $this->Lain())),
    
    // Jumlah dari aktiva lancar
    'aktiva_total_2' => number_format((float)$this->aktivaLancar()),
    
    // ========================================
    // AKTIVA LAINNYA (AKTIVA TETAP)
    // ========================================
    'aktiva_tanah_2'      => number_format((float)($capital_a->tanah + $this->tanah())),
    'aktiva_bangunan_2'   => number_format((float)($capital_a->bangunan + $this->bangunan())),
    'aktiva_kendaraan_2'  => number_format((float)($capital_a->kendaraan + $this->kendaraan())),
    'aktiva_inventaris_2' => number_format((float)($capital_a->inventaris + $this->inventaris())),
    'aktiva_lain2_2'      => number_format((float)($capital_a->lain2 + $this->lain2())),
    
    // Jumlah dari method
    'jumlah_aktiva_tetap_2' => number_format((float)$this->aktivaTetap()),
    'harta_2'                 => number_format((float)$this->aktivaTetap()),
    
    // ========================================
    // KEWAJIBAN (HUTANG)
    // ========================================
    'hutang_jpk_2'    => number_format((float)($capital_a->hutang_jpk + $this->hutangPendek())),
    'hutang_jpg_2'    => number_format((float)($capital_a->hutang_jpg + $this->hutangPanjang())),
    'hutang_lain_2'   => number_format((float)($capital_a->hutang_lain + $this->hutangLain())),
    'hutang_dagang_2' => number_format((float)($capital_a->hutang_dagang + $this->hutangDagang())),
    
    // Jumlah dari method
    'total_hutang_2' => number_format((float)$this->totalHutang()),
    
    // ========================================
    // LABA/RUGI DAN MODAL
    // ========================================
    'laba_rugi_2'   => number_format((float)$this->rugiLaba()),
    'modal_usaha_2' => $this->formatModal($this->modal()), // Dibiarkan
    
    // ========================================
    // TOTAL
    // ========================================
    'total_aset_2'      => number_format((float)$this->aset()),
    'total_kewajiban_2' => number_format((float)$this->aset()),
    
]);

}

    
    // Hitung dan isi perbandingan Hutang dengan Aktiva Lancar untuk DUA bagian
    // Perbandingan Pertama (Before): Menggunakan total pinjaman dari SLIK dan total aktiva dari capital_b
if ($total_aktiva_lancar_b > 0) {
    $perbandingan_b = ($total_pinjaman_slik / $total_aktiva_lancar_b) * 100;
    $templateProcessor->setValue('perbandingan_ha', number_format($perbandingan_b, 2));
} else {
    $templateProcessor->setValue('perbandingan_ha', '0.00');
}

// Perbandingan Kedua (After): Menggunakan total pinjaman dari SLIK dan total aktiva dari capital_a
// Langkah 1: Panggil fungsi aktivaLancar() dan simpan hasilnya ke variabel
$total_aktiva_lancar_a = $this->aktivaLancar($capital_a);

// Langkah 2: Gunakan variabel tersebut di dalam blok IF Anda
if ($total_aktiva_lancar_a > 0) {
    $perbandingan_a = ($total_pinjaman_slik / $total_aktiva_lancar_a) * 100;
    $templateProcessor->setValue('perbandingan_ha_2', number_format($perbandingan_a, 2));
} else {
    $templateProcessor->setValue('perbandingan_ha_2', '0.00');
}

$usulan = $this->db->query("SELECT * FROM usulan WHERE id_lb='$id_lb'")->row();
// --- BARU: Mengisi data 'plafond_usulan' dari tabel 'usulan' ---
    if ($usulan) {
        $templateProcessor->setValue('plafond_usulan', number_format($usulan->plafond_usulan ?? 0));
    } else {
        $templateProcessor->setValue('plafond_usulan', '0');
    }
    
    
    // --- BAGIAN 4: Menyimpan dan mengunduh file ---
    $next = $this->db->query("SELECT * FROM latar_belakang WHERE id_lb='$id_lb'");
    $row_latar_belakang = $next->row();

    if ($row_latar_belakang) {
        $nama_file = $row_latar_belakang->nama_debitur . ' - Capacity - ' . date('d-m-Y') . ".docx";
        $pathToSave = FCPATH . "cache/" . $nama_file;
        $templateProcessor->saveAs($pathToSave);
        force_download($pathToSave, NULL);
        @unlink($pathToSave);
    } else {
        redirect('main?error=datanotfound');
    }
    
}
// --- KUMPULAN FUNGSI KALKULASI LENGKAP ---

private function formatModal($modal)
{
    if ($modal < 0) {
        return '(' . number_format(abs($modal)) . ')';
    }
    return number_format($modal);
}

function debit()
	{
		//Pemasukan
		$id_lb = $_GET['id_lb'];
		$debit = $this->db->query("SELECT * FROM cashflow_a WHERE MID(kode_perkiraan,1,3) = '4.1' && id_lb='$id_lb'");
		if (!empty($debit->result())) {

			foreach ($debit->result() as $row) {
				$array_debit[] = $row->saldo;
			}
			$sum_debit = array_sum($array_debit);
		} else
			$sum_debit = 0;
		return $sum_debit;
	}

	function kredit()
	{
		//Pengeluaran
		$id_lb = $_GET['id_lb'];
		$kredit = $this->db->query("SELECT * FROM cashflow_a WHERE id_lb='$id_lb' && MID(kode_perkiraan,1,3) = '5.1'");
		if (!empty($kredit->result())) {

			foreach ($kredit->result() as $row) {
				$array_kredit[] = $row->saldo;
			}
			$sum_kredit = array_sum($array_kredit);
		} else
			$sum_kredit = 0;
		return $sum_kredit;
	}

	function kredit2()
	{
		//Pengeluaran
		$id_lb = $_GET['id_lb'];
		$kredit = $this->db->query("SELECT * FROM cashflow_a WHERE id_lb='$id_lb' && MID(kode_perkiraan,1,3) ='5.2'");
		if (!empty($kredit->result())) {

			foreach ($kredit->result() as $row) {
				$array_kredit[] = $row->saldo;
			}
			$sum_kredit = array_sum($array_kredit);
		} else
			$sum_kredit = 0;
		return $sum_kredit;
	}

	function kredit3()
	{
		//Pengeluaran
		$id_lb = $_GET['id_lb'];
		$kredit = $this->db->query("SELECT * FROM cashflow_a WHERE id_lb='$id_lb' && MID(kode_perkiraan,1,3) = '5.3'");
		if (!empty($kredit->result())) {

			foreach ($kredit->result() as $row) {
				$array_kredit[] = $row->saldo;
			}
			$sum_kredit = array_sum($array_kredit);
		} else
			$sum_kredit = 0;
		return $sum_kredit;
	}

	function tot_kredit()
	{
		$sum_kredit = $this->kredit() + $this->kredit2() + $this->kredit3();
		return $sum_kredit;
	}

	function surplus()
	{
		//Pengeluaran
		$surplus = $this->debit() - $this->tot_kredit();
		return $surplus;
	}

	function kreditLain()
	{
		//Pemasukan
		$id_lb = $_GET['id_lb'];
		$kreditLain = $this->db->query("SELECT * FROM cashflow_a WHERE MID(kode_perkiraan,1,3) = '5.4' && id_lb='$id_lb'");
		if (!empty($kreditLain->result())) {

			foreach ($kreditLain->result() as $row) {
				$array_kreditLain[] = $row->saldo;
			}
			$sum_kreditLain = array_sum($array_kreditLain);
		} else
			$sum_kreditLain = 0;
		return $sum_kreditLain;
	}

	function kreditAngsuran()
	{
		//Pemasukan
		$id_lb = $_GET['id_lb'];
		$kreditAngsuran = $this->db->query("SELECT * FROM cashflow_a WHERE MID(kode_perkiraan,1,3) = '5.5' && id_lb='$id_lb'");
		if (!empty($kreditAngsuran->result())) {

			foreach ($kreditAngsuran->result() as $row) {
				$array_kreditAngsuran[] = $row->saldo;
			}
			$sum_kreditAngsuran = array_sum($array_kreditAngsuran);
		} else
			$sum_kreditAngsuran = 0;
		return $sum_kreditAngsuran;
	}

	function rugiLaba()
	{
		//Pemasukan
		$rugiLaba = $this->debit() - ($this->tot_kredit() + $this->kreditLain() + $this->kreditAngsuran());
		return $rugiLaba;
	}

	//Capital
	function kas()
	{
		//kas debit
		$id_lb = $_GET['id_lb'];
		$kas = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Kas' && jenis='hutang' && id_lb='$id_lb'");
		if (!empty($kas->result())) {
			foreach ($kas->result() as $row) {
				$array_kas[] = $row->saldo;
			}
			$sum_kas = array_sum($array_kas);
		} else {
			$sum_kas = 0;
		}
		return $sum_kas;
		/*
        $kasd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Kas' && kode_jenis='D' && id_lb='$id_lb'");
        $kask = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Kas' && kode_jenis='K' && id_lb='$id_lb'");
        if (!empty($kasd->result())) {
            foreach ($kasd->result() as $row) {
                $array_kasd[] = $row->saldo;
            }
            $sum_kasd = array_sum($array_kasd);
        } else
            $sum_kasd = 0;

        if (!empty($kask->result())) {
            //kas kredit
            foreach ($kask->result() as $row) {
                $array_kask[] = $row->saldo;
            }
            $sum_kask = array_sum($array_kask);
        } else
            $sum_kask = 0;

        $tot_kas = $sum_kasd - $sum_kask;
        return $tot_kas;
        */
	}

	function tabungan()
	{
		//tabungan debit
		$id_lb = $_GET['id_lb'];
		$tabungand = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Tabungan' && kode_jenis='D' && id_lb='$id_lb'");
		$tabungank = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Tabungan' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($tabungand->result())) {
			foreach ($tabungand->result() as $row) {
				$array_tabungand[] = $row->saldo;
			}
			$sum_tabungand = array_sum($array_tabungand);
		} else
			$sum_tabungand = 0;

		if (!empty($tabungank->result())) {
			//tabungan kredit
			foreach ($tabungank->result() as $row) {
				$array_tabungank[] = $row->saldo;
			}
			$sum_tabungank = array_sum($array_tabungank);
		} else
			$sum_tabungank = 0;

		$tot_tabungan = $sum_tabungand - $sum_tabungank;
		return $tot_tabungan;
	}

	function deposito()
	{
		//deposito debit
		$id_lb = $_GET['id_lb'];
		$depositod = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Deposito' && kode_jenis='D' && id_lb='$id_lb'");
		$depositok = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Deposito' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($depositod->result())) {
			foreach ($depositod->result() as $row) {
				$array_depositod[] = $row->saldo;
			}
			$sum_depositod = array_sum($array_depositod);
		} else
			$sum_depositod = 0;

		if (!empty($depositok->result())) {
			//deposito kredit
			foreach ($depositok->result() as $row) {
				$array_depositok[] = $row->saldo;
			}
			$sum_depositok = array_sum($array_depositok);
		} else
			$sum_depositok = 0;

		$tot_deposito = $sum_depositod - $sum_depositok;
		return $tot_deposito;
	}

	function piutang()
	{
		//piutang debit
		$id_lb = $_GET['id_lb'];
		$piutangd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'piutang' && kode_jenis='D' && id_lb='$id_lb'");
		$piutangk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'piutang' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($piutangd->result())) {
			foreach ($piutangd->result() as $row) {
				$array_piutangd[] = $row->saldo;
			}
			$sum_piutangd = array_sum($array_piutangd);
		} else
			$sum_piutangd = 0;

		if (!empty($piutangk->result())) {
			//piutang kredit
			foreach ($piutangk->result() as $row) {
				$array_piutangk[] = $row->saldo;
			}
			$sum_piutangk = array_sum($array_piutangk);
		} else
			$sum_piutangk = 0;

		$tot_piutang = $sum_piutangd - $sum_piutangk;
		return $tot_piutang;
	}

	function peralatan()
	{
		//peralatan debit
		$id_lb = $_GET['id_lb'];
		$peralatand = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Peralatan' && kode_jenis='D' && id_lb='$id_lb'");
		$peralatank = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Peralatan' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($peralatand->result())) {
			foreach ($peralatand->result() as $row) {
				$array_peralatand[] = $row->saldo;
			}
			$sum_peralatand = array_sum($array_peralatand);
		} else
			$sum_peralatand = 0;

		if (!empty($peralatank->result())) {
			//peralatan kredit
			foreach ($peralatank->result() as $row) {
				$array_peralatank[] = $row->saldo;
			}
			$sum_peralatank = array_sum($array_peralatank);
		} else
			$sum_peralatank = 0;

		$tot_peralatan = $sum_peralatand - $sum_peralatank;
		return $tot_peralatan;
	}

	function barang1()
	{
		//barang1 debit
		$id_lb = $_GET['id_lb'];
		$barang1d = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Persediaan Barang Usaha 1' && kode_jenis='D' && id_lb='$id_lb'");
		$barang1k = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Persediaan Barang Usaha 1' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($barang1d->result())) {
			foreach ($barang1d->result() as $row) {
				$array_barang1d[] = $row->saldo;
			}
			$sum_barang1d = array_sum($array_barang1d);
		} else
			$sum_barang1d = 0;

		if (!empty($barang1k->result())) {
			//barang1 kredit
			foreach ($barang1k->result() as $row) {
				$array_barang1k[] = $row->saldo;
			}
			$sum_barang1k = array_sum($array_barang1k);
		} else
			$sum_barang1k = 0;

		$tot_barang1 = $sum_barang1d - $sum_barang1k;
		return $tot_barang1;
	}

	function barang2()
	{
		//barang2 debit
		$id_lb = $_GET['id_lb'];
		$barang2d = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Persediaan Barang Usaha 2' && kode_jenis='D' && id_lb='$id_lb'");
		$barang2k = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Persediaan Barang Usaha 2' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($barang2d->result())) {
			foreach ($barang2d->result() as $row) {
				$array_barang2d[] = $row->saldo;
			}
			$sum_barang2d = array_sum($array_barang2d);
		} else
			$sum_barang2d = 0;

		if (!empty($barang2k->result())) {
			//barang2 kredit
			foreach ($barang2k->result() as $row) {
				$array_barang2k[] = $row->saldo;
			}
			$sum_barang2k = array_sum($array_barang2k);
		} else
			$sum_barang2k = 0;

		$tot_barang2 = $sum_barang2d - $sum_barang2k;
		return $tot_barang2;
	}

	function barang3()
	{
		//barang3 debit
		$id_lb = $_GET['id_lb'];
		$barang3d = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Persediaan Barang Usaha 3' && kode_jenis='D' && id_lb='$id_lb'");
		$barang3k = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Persediaan Barang Usaha 3' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($barang3d->result())) {
			foreach ($barang3d->result() as $row) {
				$array_barang3d[] = $row->saldo;
			}
			$sum_barang3d = array_sum($array_barang3d);
		} else
			$sum_barang3d = 0;

		if (!empty($barang3k->result())) {

			//barang3 kredit
			foreach ($barang3k->result() as $row) {
				$array_barang3k[] = $row->saldo;
			}
			$sum_barang3k = array_sum($array_barang3k);
		} else
			$sum_barang3k = 0;

		$tot_barang3 = $sum_barang3d - $sum_barang3k;
		return $tot_barang3;
	}

	function sewa()
	{
		//sewa debit
		$id_lb = $_GET['id_lb'];
		$sewad = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Sewa Dibayar Dimuka' && kode_jenis='D' && id_lb='$id_lb'");
		$sewak = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Sewa Dibayar Dimuka' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($sewad->result())) {
			foreach ($sewad->result() as $row) {
				$array_sewad[] = $row->saldo;
			}
			$sum_sewad = array_sum($array_sewad);
		} else
			$sum_sewad = 0;

		if (!empty($sewak->result())) {
			//sewa kredit
			foreach ($sewak->result() as $row) {
				$array_sewak[] = $row->saldo;
			}
			$sum_sewak = array_sum($array_sewak);
		} else
			$sum_sewak = 0;

		$tot_sewa = $sum_sewad - $sum_sewak;
		return $tot_sewa;
	}

	function lahan()
	{
		//lahan debit
		$id_lb = $_GET['id_lb'];
		$lahand = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Lahan Garap' && kode_jenis='D' && id_lb='$id_lb'");
		$lahank = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Lahan Garap' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($lahand->result())) {
			foreach ($lahand->result() as $row) {
				$array_lahand[] = $row->saldo;
			}
			$sum_lahand = array_sum($array_lahand);
		} else
			$sum_lahand = 0;

		if (!empty($lahank->result())) {
			//lahan kredit
			foreach ($lahank->result() as $row) {
				$array_lahank[] = $row->saldo;
			}
			$sum_lahank = array_sum($array_lahank);
		} else
			$sum_lahank = 0;

		$tot_lahan = $sum_lahand - $sum_lahank;
		return $tot_lahan;
	}

	function gedung()
	{
		//gedung debit
		$id_lb = $_GET['id_lb'];
		$gedungd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Gedung / Ruko' && kode_jenis='D' && id_lb='$id_lb'");
		$gedungk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Gedung / Ruko' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($gedungd->result())) {
			foreach ($gedungd->result() as $row) {
				$array_gedungd[] = $row->saldo;
			}
			$sum_gedungd = array_sum($array_gedungd);
		} else
			$sum_gedungd = 0;

		if (!empty($gedungk->result())) {
			//gedung kredit
			foreach ($gedungk->result() as $row) {
				$array_gedungk[] = $row->saldo;
			}
			$sum_gedungk = array_sum($array_gedungk);
		} else
			$sum_gedungk = 0;

		$tot_gedung = $sum_gedungd - $sum_gedungk;
		return $tot_gedung;
	}

	function operasional()
	{
		//operasional debit
		$id_lb = $_GET['id_lb'];
		$operasionald = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Kendaraan Operasional' && kode_jenis='D' && id_lb='$id_lb'");
		$operasionalk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Kendaraan Operasional' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($operasionald->result())) {
			foreach ($operasionald->result() as $row) {
				$array_operasionald[] = $row->saldo;
			}
			$sum_operasionald = array_sum($array_operasionald);
		} else
			$sum_operasionald = 0;

		if (!empty($operasionalk->result())) {

			//operasional kredit
			foreach ($operasionalk->result() as $row) {
				$array_operasionalk[] = $row->saldo;
			}
			$sum_operasionalk = array_sum($array_operasionalk);
		} else
			$sum_operasionalk = 0;

		$tot_operasional = $sum_operasionald - $sum_operasionalk;
		return $tot_operasional;
	}

	function Lain()
	{
		//lain debit
		$id_lb = $_GET['id_lb'];
		$laind = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Lain - Lain' && kode_jenis='D' && id_lb='$id_lb'");
		$laink = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Lain - Lain' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($laind->result())) {
			foreach ($laind->result() as $row) {
				$array_laind[] = $row->saldo;
			}
			$sum_laind = array_sum($array_laind);
		} else
			$sum_laind = 0;

		if (!empty($laink->result())) {

			//lain kredit
			foreach ($laink->result() as $row) {
				$array_laink[] = $row->saldo;
			}
			$sum_laink = array_sum($array_laink);
		} else
			$sum_laink = 0;

		$tot_lain = $sum_laind - $sum_laink;
		return $tot_lain;
	}

	function tanah()
	{
		//tanah debit
		$id_lb = $_GET['id_lb'];
		$tanahd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Tanah' && kode_jenis='D' && id_lb='$id_lb'");
		$tanahk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Tanah' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($tanahd->result())) {
			foreach ($tanahd->result() as $row) {
				$array_tanahd[] = $row->saldo;
			}
			$sum_tanahd = array_sum($array_tanahd);
		} else
			$sum_tanahd = 0;

		if (!empty($tanahk->result())) {

			//tanah kredit
			foreach ($tanahk->result() as $row) {
				$array_tanahk[] = $row->saldo;
			}
			$sum_tanahk = array_sum($array_tanahk);
		} else
			$sum_tanahk = 0;

		$tot_tanah = $sum_tanahd - $sum_tanahk;
		return $tot_tanah;
	}

	function bangunan()
	{
		//bangunan debit
		$id_lb = $_GET['id_lb'];
		$bangunand = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Bangunan' && kode_jenis='D' && id_lb='$id_lb'");
		$bangunank = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Bangunan' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($bangunand->result())) {
			foreach ($bangunand->result() as $row) {
				$array_bangunand[] = $row->saldo;
			}
			$sum_bangunand = array_sum($array_bangunand);
		} else
			$sum_bangunand = 0;

		if (!empty($bangunank->result())) {
			//bangunan kredit
			foreach ($bangunank->result() as $row) {
				$array_bangunank[] = $row->saldo;
			}
			$sum_bangunank = array_sum($array_bangunank);
		} else
			$sum_bangunank = 0;

		$tot_bangunan = $sum_bangunand - $sum_bangunank;
		return $tot_bangunan;
	}

	function kendaraan()
	{
		//kendaraan debit
		$id_lb = $_GET['id_lb'];
		$kendaraand = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Kendaraan Pribadi' && kode_jenis='D' && id_lb='$id_lb'");
		$kendaraank = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Kendaraan Pribadi' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($kendaraand->result())) {
			foreach ($kendaraand->result() as $row) {
				$array_kendaraand[] = $row->saldo;
			}
			$sum_kendaraand = array_sum($array_kendaraand);
		} else
			$sum_kendaraand = 0;

		if (!empty($kendaraank->result())) {

			//kendaraan kredit
			foreach ($kendaraank->result() as $row) {
				$array_kendaraank[] = $row->saldo;
			}
			$sum_kendaraank = array_sum($array_kendaraank);
		} else
			$sum_kendaraank = 0;

		$tot_kendaraan = $sum_kendaraand - $sum_kendaraank;
		return $tot_kendaraan;
	}

	function inventaris()
	{
		//inventaris debit
		$id_lb = $_GET['id_lb'];
		$inventarisd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Inventaris' && kode_jenis='D' && id_lb='$id_lb'");
		$inventarisk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Inventaris' && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($inventarisd->result())) {
			foreach ($inventarisd->result() as $row) {
				$array_inventarisd[] = $row->saldo;
			}
			$sum_inventarisd = array_sum($array_inventarisd);
		} else
			$sum_inventarisd = 0;

		if (!empty($inventarisk->result())) {

			//inventaris kredit
			foreach ($inventarisk->result() as $row) {
				$array_inventarisk[] = $row->saldo;
			}
			$sum_inventarisk = array_sum($array_inventarisk);
		} else
			$sum_inventarisk = 0;

		$tot_inventaris = $sum_inventarisd - $sum_inventarisk;
		return $tot_inventaris;
	}

	function lain2()
	{
		//lain debit
		$id_lb = $_GET['id_lb'];//COLLATE utf8_bin untuk membedakan case sensitive
		$laind = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Lain - lain' COLLATE utf8_bin && kode_jenis='D' && id_lb='$id_lb'");
		$laink = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Lain - lain' COLLATE utf8_bin && kode_jenis='K' && id_lb='$id_lb'");
		if (!empty($laind->result())) {
			foreach ($laind->result() as $row) {
				$array_laind[] = $row->saldo;
			}
			$sum_laind = array_sum($array_laind);
		} else
			$sum_laind = 0;

		if (!empty($laink->result())) {
			//lain kredit
			foreach ($laink->result() as $row) {
				$array_laink[] = $row->saldo;
			}
			$sum_laink = array_sum($array_laink);
		} else
			$sum_laink = 0;

		$tot_lain = $sum_laind - $sum_laink;
		return $tot_lain;
	}

	function hutangPendek()
	{
		//hutangPendek debit
		$id_lb = $_GET['id_lb'];
		$hutangPendekd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Hutang Jangka Pendek' && kode_jenis='D' && id_lb='$id_lb'");
		$hutangPendekk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Hutang Jangka Pendek' && kode_jenis='K' && id_lb='$id_lb'");
		$p_hutangPendekd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Pelunasan Hutang Jangka Pendek' && kode_jenis='D' && id_lb='$id_lb'");
		$p_hutangPendekk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Pelunasan Hutang Jangka Pendek' && kode_jenis='K' && id_lb='$id_lb'");
		$ba_hutangPendekd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Biaya Angsuran Hutang Jangka Pendek' && kode_jenis='D' && id_lb='$id_lb'");
		$ba_hutangPendekk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Biaya Angsuran Hutang Jangka Pendek' && kode_jenis='K' && id_lb='$id_lb'");

		if (!empty($hutangPendekd->result())) {
			foreach ($hutangPendekd->result() as $row) {
				$array_hutangPendekd[] = $row->saldo;
			}
			$sum_hutangPendekd = array_sum($array_hutangPendekd);
		} else
			$sum_hutangPendekd = 0;

		if (!empty($hutangPendekk->result())) {
			//hutangPendek kredit
			foreach ($hutangPendekk->result() as $row) {
				$array_hutangPendekk[] = $row->saldo;
			}
			$sum_hutangPendekk = array_sum($array_hutangPendekk);
		} else
			$sum_hutangPendekk = 0;

		if (!empty($p_hutangPendekd->result())) {
			foreach ($p_hutangPendekd->result() as $row) {
				$array_p_hutangPendekd[] = $row->saldo;
			}
			$sum_p_hutangPendekd = array_sum($array_p_hutangPendekd);
		} else
			$sum_p_hutangPendekd = 0;

		if (!empty($p_hutangPendekk->result())) {
			//hutangPendek kredit
			foreach ($p_hutangPendekk->result() as $row) {
				$array_p_hutangPendekk[] = $row->saldo;
			}
			$sum_p_hutangPendekk = array_sum($array_p_hutangPendekk);
		} else
			$sum_p_hutangPendekk = 0;

		if (!empty($ba_hutangPendekd->result())) {
			foreach ($ba_hutangPendekd->result() as $row) {
				$array_ba_hutangPendekd[] = $row->saldo;
			}
			$sum_ba_hutangPendekd = array_sum($array_ba_hutangPendekd);
		} else
			$sum_ba_hutangPendekd = 0;

		if (!empty($ba_hutangPendekk->result())) {
			//hutangPendek kredit
			foreach ($ba_hutangPendekk->result() as $row) {
				$array_ba_hutangPendekk[] = $row->saldo;
			}
			$sum_ba_hutangPendekk = array_sum($array_ba_hutangPendekk);
		} else
			$sum_ba_hutangPendekk = 0;

		$tot_hutangPendek = ($sum_hutangPendekk - $sum_hutangPendekd) + ($sum_p_hutangPendekk - $sum_p_hutangPendekd) + ($sum_ba_hutangPendekk - $sum_ba_hutangPendekd);
		return $tot_hutangPendek;
	}

	function hutangPanjang()
	{
		//hutangPanjang debit
		$id_lb = $_GET['id_lb'];
		$hutangPanjangd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Hutang Jangka Panjang' && kode_jenis='D' && id_lb='$id_lb'");
		$hutangPanjangk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Hutang Jangka Panjang' && kode_jenis='K' && id_lb='$id_lb'");
		$p_hutangPanjangd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Pelunasan Hutang Jangka Panjang' && kode_jenis='D' && id_lb='$id_lb'");
		$p_hutangPanjangk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Pelunasan Hutang Jangka Panjang' && kode_jenis='K' && id_lb='$id_lb'");
		$ba_hutangPanjangd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Biaya Angsuran Hutang Jangka Panjang' && kode_jenis='D' && id_lb='$id_lb'");
		$ba_hutangPanjangk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Biaya Angsuran Hutang Jangka Panjang' && kode_jenis='K' && id_lb='$id_lb'");

		if (!empty($hutangPanjangd->result())) {
			foreach ($hutangPanjangd->result() as $row) {
				$array_hutangPanjangd[] = $row->saldo;
			}
			$sum_hutangPanjangd = array_sum($array_hutangPanjangd);
		} else
			$sum_hutangPanjangd = 0;

		if (!empty($hutangPanjangk->result())) {
			//hutangPanjang kredit
			foreach ($hutangPanjangk->result() as $row) {
				$array_hutangPanjangk[] = $row->saldo;
			}
			$sum_hutangPanjangk = array_sum($array_hutangPanjangk);
		} else
			$sum_hutangPanjangk = 0;

		if (!empty($p_hutangPanjangd->result())) {
			foreach ($p_hutangPanjangd->result() as $row) {
				$array_p_hutangPanjangd[] = $row->saldo;
			}
			$sum_p_hutangPanjangd = array_sum($array_p_hutangPanjangd);
		} else
			$sum_p_hutangPanjangd = 0;

		if (!empty($p_hutangPanjangk->result())) {
			//hutangPanjang kredit
			foreach ($p_hutangPanjangk->result() as $row) {
				$array_p_hutangPanjangk[] = $row->saldo;
			}
			$sum_p_hutangPanjangk = array_sum($array_p_hutangPanjangk);
		} else
			$sum_p_hutangPanjangk = 0;

		if (!empty($ba_hutangPanjangd->result())) {
			foreach ($ba_hutangPanjangd->result() as $row) {
				$array_ba_hutangPanjangd[] = $row->saldo;
			}
			$sum_ba_hutangPanjangd = array_sum($array_ba_hutangPanjangd);
		} else
			$sum_ba_hutangPanjangd = 0;

		if (!empty($ba_hutangPanjangk->result())) {
			//hutangPanjang kredit
			foreach ($ba_hutangPanjangk->result() as $row) {
				$array_ba_hutangPanjangk[] = $row->saldo;
			}
			$sum_ba_hutangPanjangk = array_sum($array_ba_hutangPanjangk);
		} else
			$sum_ba_hutangPanjangk = 0;

		$tot_hutangPanjang = ($sum_hutangPanjangk - $sum_hutangPanjangd) + ($sum_p_hutangPanjangk - $sum_p_hutangPanjangd) + ($sum_ba_hutangPanjangk - $sum_ba_hutangPanjangd);
		return $tot_hutangPanjang;
	}

	function hutangLain()
	{
		//hutangLain debit
		$id_lb = $_GET['id_lb'];
		$hutangLaind = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Hutang Lain' && kode_jenis='D' && id_lb='$id_lb'");
		$hutangLaink = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Hutang Lain' && kode_jenis='K' && id_lb='$id_lb'");
		$p_hutangLaind = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Pelunasan Hutang Lain' && kode_jenis='D' && id_lb='$id_lb'");
		$p_hutangLaink = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Pelunasan Hutang Lain' && kode_jenis='K' && id_lb='$id_lb'");
		$ba_hutangLaind = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Biaya Angsuran Hutang Lain' && kode_jenis='D' && id_lb='$id_lb'");
		$ba_hutangLaink = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Biaya Angsuran Hutang Lain' && kode_jenis='K' && id_lb='$id_lb'");

		if (!empty($hutangLaind->result())) {
			foreach ($hutangLaind->result() as $row) {
				$array_hutangLaind[] = $row->saldo;
			}
			$sum_hutangLaind = array_sum($array_hutangLaind);
		} else
			$sum_hutangLaind = 0;

		if (!empty($hutangLaink->result())) {

			//hutangLain kredit
			foreach ($hutangLaink->result() as $row) {
				$array_hutangLaink[] = $row->saldo;
			}
			$sum_hutangLaink = array_sum($array_hutangLaink);
		} else
			$sum_hutangLaink = 0;

		if (!empty($p_hutangLaind->result())) {
			foreach ($p_hutangLaind->result() as $row) {
				$array_p_hutangLaind[] = $row->saldo;
			}
			$sum_p_hutangLaind = array_sum($array_p_hutangLaind);
		} else
			$sum_p_hutangLaind = 0;

		if (!empty($p_hutangLaink->result())) {

			//hutangLain kredit
			foreach ($p_hutangLaink->result() as $row) {
				$array_p_hutangLaink[] = $row->saldo;
			}
			$sum_p_hutangLaink = array_sum($array_p_hutangLaink);
		} else
			$sum_p_hutangLaink = 0;

		if (!empty($ba_hutangLaink->result())) {

			//angsuran hutangLain kredit
			foreach ($ba_hutangLaink->result() as $row) {
				$array_ba_hutangLaink[] = $row->saldo;
			}
			$sum_ba_hutangLaink = array_sum($array_ba_hutangLaink);
		} else
			$sum_ba_hutangLaink = 0;

		if (!empty($ba_hutangLaind->result())) {

			//angsuran hutangLain kredit
			foreach ($ba_hutangLaind->result() as $row) {
				$array_ba_hutangLaind[] = $row->saldo;
			}
			$sum_ba_hutangLaind = array_sum($array_ba_hutangLaind);
		} else
			$sum_ba_hutangLaind = 0;

		$tot_hutangLain = ($sum_hutangLaink - $sum_hutangLaind) + ($sum_p_hutangLaink - $sum_p_hutangLaind) + ($sum_ba_hutangLaink - $sum_ba_hutangLaind);
		return $tot_hutangLain;
	}

	function hutangDagang()
	{
		//hutangDagang debit
		$id_lb = $_GET['id_lb'];
		$hutangDagangd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Hutang Dagang' && kode_jenis='D' && id_lb='$id_lb'");
		$hutangDagangk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Hutang Dagang' && kode_jenis='K' && id_lb='$id_lb'");
		$p_hutangDagangd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Pelunasan Hutang Dagang' && kode_jenis='D' && id_lb='$id_lb'");
		$p_hutangDagangk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Pelunasan Hutang Dagang' && kode_jenis='K' && id_lb='$id_lb'");
		$ba_hutangDagangd = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Biaya Angsuran Hutang Dagang' && kode_jenis='D' && id_lb='$id_lb'");
		$ba_hutangDagangk = $this->db->query("SELECT * FROM cashflow_a WHERE nama_perkiraan= 'Biaya Angsuran Hutang Dagang' && kode_jenis='K' && id_lb='$id_lb'");

		if (!empty($hutangDagangd->result())) {
			foreach ($hutangDagangd->result() as $row) {
				$array_hutangDagangd[] = $row->saldo;
			}
			$sum_hutangDagangd = array_sum($array_hutangDagangd);
		} else
			$sum_hutangDagangd = 0;

		if (!empty($hutangDagangk->result())) {
			//hutangDagang kredit
			foreach ($hutangDagangk->result() as $row) {
				$array_hutangDagangk[] = $row->saldo;
			}
			$sum_hutangDagangk = array_sum($array_hutangDagangk);
		} else
			$sum_hutangDagangk = 0;

		if (!empty($p_hutangDagangd->result())) {
			foreach ($p_hutangDagangd->result() as $row) {
				$array_p_hutangDagangd[] = $row->saldo;
			}
			$sum_p_hutangDagangd = array_sum($array_p_hutangDagangd);
		} else
			$sum_p_hutangDagangd = 0;

		if (!empty($p_hutangDagangk->result())) {
			//hutangDagang kredit
			foreach ($p_hutangDagangk->result() as $row) {
				$array_p_hutangDagangk[] = $row->saldo;
			}
			$sum_p_hutangDagangk = array_sum($array_p_hutangDagangk);
		} else
			$sum_p_hutangDagangk = 0;

		if (!empty($ba_hutangDagangd->result())) {
			foreach ($ba_hutangDagangd->result() as $row) {
				$array_ba_hutangDagangd[] = $row->saldo;
			}
			$sum_ba_hutangDagangd = array_sum($array_ba_hutangDagangd);
		} else
			$sum_ba_hutangDagangd = 0;

		if (!empty($ba_hutangDagangk->result())) {
			//hutangDagang kredit
			foreach ($ba_hutangDagangk->result() as $row) {
				$array_ba_hutangDagangk[] = $row->saldo;
			}
			$sum_ba_hutangDagangk = array_sum($array_ba_hutangDagangk);
		} else
			$sum_ba_hutangDagangk = 0;

		$tot_hutangDagang = ($sum_hutangDagangk - $sum_hutangDagangd) + ($sum_p_hutangDagangk - $sum_p_hutangDagangd) + ($sum_ba_hutangDagangk - $sum_ba_hutangDagangd);
		return $tot_hutangDagang;
	}

	function totalHutang()
	{

		$id_lb = $_GET['id_lb'];
		$lb = $this->db->query("SELECT * FROM capital_a WHERE id_lb='$id_lb'");
		foreach ($lb->result() as $data) {
			$totalHutang = ($data->hutang_jpk + $this->hutangPendek()) + ($data->hutang_jpg + $this->hutangPanjang()) + ($data->hutang_lain + $this->hutangLain()) +
				($data->hutang_dagang + $this->hutangDagang());
		}
		return $totalHutang;
	}

	function aktivaLancar()
	{
		$id_lb = $_GET['id_lb'];
		$lb = $this->db->query("SELECT * FROM capital_a WHERE id_lb='$id_lb'");
		foreach ($lb->result() as $data) {

			$aktivaLancar = ($data->kas + $this->kas() + $this->surplus()) + ($data->tabungan + $this->tabungan()) + ($data->deposito + $this->deposito()) +
				($data->piutang + $this->piutang()) + ($data->peralatan + $this->peralatan()) + ($data->barang + $this->barang1()) +
				($data->barang2 + $this->barang2()) + ($data->barang3 + $this->barang3()) + ($data->sewa + $this->sewa()) + ($data->lahan + $this->lahan()) +
				($data->gedung + $this->gedung()) + ($data->operasional + $this->operasional()) + ($data->lain + $this->Lain());
		}
		return $aktivaLancar;
	}

	function aktivaTetap()
	{
		$id_lb = $_GET['id_lb'];
		$lb = $this->db->query("SELECT * FROM capital_a WHERE id_lb='$id_lb'");
		foreach ($lb->result() as $data) {

			$aktivaTetap = ($data->tanah + $this->tanah()) + ($data->bangunan + $this->bangunan()) + ($data->kendaraan + $this->kendaraan()) +
				($data->inventaris + $this->inventaris()) + ($data->lain2 + $this->lain2());
		}
		return $aktivaTetap;
	}

	function aktivaTetap_sebelum()
	{
		$id_lb = $_GET['id_lb'];
		$lb = $this->db->query("SELECT * FROM capital_b WHERE id_lb='$id_lb'");
		foreach ($lb->result() as $data) {

			$aktivaTetap = ($data->tanah + $this->tanah()) + ($data->bangunan + $this->bangunan()) + ($data->kendaraan + $this->kendaraan()) +
				($data->inventaris + $this->inventaris()) + ($data->lain2 + $this->lain2());
		}
		return $aktivaTetap;
	}

	function aset()
	{
		$aset = $this->aktivaLancar() + $this->aktivaTetap();
		return $aset;
	}

	function modal()
	{
		$modal = $this->aset() - ($this->rugiLaba() + $this->aktivaTetap() + $this->totalHutang());

		return $modal;
	}
// -- Fungsi-fungsi ini adalah kalkulasi total dari nilai SETELAH ditambah --
// Anda tidak perlu mengubah bagian ini
private function aktivaLancar_b(){
    $capital_b = $this->db->get_where('capital_b', ['id_lb' => $_GET['id_lb']])->row();
    if (!$capital_b) return 0;
    return ($capital_b->kas) + ($capital_b->tabungan) + ($capital_b->deposito) + ($capital_b->piutang) + ($capital_b->peralatan) + ($capital_b->barang) + ($capital_b->barang2) + ($capital_b->barang3) + ($capital_b->sewa) + ($capital_b->lahan) + ($capital_b->gedung) + ($capital_b->operasional) + ($capital_b->lain);
}
// private function aktivaTetap_b() {
//     $capital_b = $this->db->get_where('capital_b', ['id_lb' => $_GET['id_lb']])->row();
//     if (!$capital_b) return 0;
//     return ($capital_b->tanah) + ($capital_b->bangunan) + ($capital_b->kendaraan) + ($capital_b->inventaris) + ($capital_b->lain2);
// }
// private function aktivaLancar() {
//     $capital_a = $this->db->get_where('capital_a', ['id_lb' => $_GET['id_lb']])->row();
//     if (!$capital_a) return 0;
//     return ($capital_a->kas + $this->kas()) + ($capital_a->tabungan + $this->tabungan()) + ($capital_a->deposito + $this->deposito()) + ($capital_a->piutang + $this->piutang()) + ($capital_a->peralatan + $this->peralatan()) + ($capital_a->barang + $this->barang1()) + ($capital_a->barang2 + $this->barang2()) + ($capital_a->barang3 + $this->barang3()) + ($capital_a->sewa + $this->sewa()) + ($capital_a->lahan + $this->lahan()) + ($capital_a->gedung + $this->gedung()) + ($capital_a->operasional + $this->operasional()) + ($capital_a->lain + $this->Lain());
// }
// private function aktivaTetap() {
//     $capital_a = $this->db->get_where('capital_a', ['id_lb' => $_GET['id_lb']])->row();
//     if (!$capital_a) return 0;
//     return ($capital_a->tanah + $this->tanah()) + ($capital_a->bangunan + $this->bangunan()) + ($capital_a->kendaraan + $this->kendaraan()) + ($capital_a->inventaris + $this->inventaris()) + ($capital_a->lain2 + $this->lain2());
// }
// private function totalHutang() {
//     $capital_a = $this->db->get_where('capital_a', ['id_lb' => $_GET['id_lb']])->row();
//     if (!$capital_a) return 0;
//     return ($capital_a->hutang_jpk + $this->hutangPendek()) + ($capital_a->hutang_jpg + $this->hutangPanjang()) + ($capital_a->hutang_dagang + $this->hutangDagang()) + ($capital_a->hutang_lain + $this->hutangLain());
// }
// private function aset() {
//     return $this->aktivaLancar() + $this->aktivaTetap();
// }
// private function rugiLaba() {
//     // Rumus: Surplus - biaya lain - angsuran baru
//     if (!$this->cashflow_data) return 0;
//     $biaya_lain = (float)($this->cashflow_data->biaya_lain ?? 0);
//     return $this->surplus() - $biaya_lain - $this->kreditAngsuran();
// }
// private function modal() {
//     // Rumus akuntansi standar: Total Aset - Total Hutang
//     return $this->aset() - $this->totalHutang();
// }
}
