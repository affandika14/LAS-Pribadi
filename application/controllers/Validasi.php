<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Validasi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_cashflow');
    }

    public function cek_laporan_ajax($id_lb = null, $tipe = 'semua')
    {
        // Validasi input dasar
        if (!$id_lb || !is_numeric($id_lb)) {
            return $this->output->set_content_type('application/json')->set_output(json_encode([
                'status' => 'error', 'message' => 'ID Laporan tidak valid.'
            ]));
        }

        // Persiapan Awal
        $errorMessages = [];
        $marginRanges = [ /* ... array margin Anda yang lengkap ... */ ];

        // Variabel untuk menampung data yang akan divalidasi
        $data_sebelum = [];
        $data_setelah = [];

        // === LOGIKA FILTER YANG DIPERBAIKI ===
        // Tentukan data mana yang akan diambil berdasarkan parameter $tipe
        if ($tipe === 'sebelum') {
            $data_sebelum = $this->m_cashflow->get_summary_per_usaha_sebelum($id_lb);
        } elseif ($tipe === 'setelah') {
            $data_setelah = $this->m_cashflow->get_summary_per_usaha($id_lb);
        } else { // Ini akan mencakup 'semua' atau nilai tak terduga lainnya
            $data_sebelum = $this->m_cashflow->get_summary_per_usaha_sebelum($id_lb);
            $data_setelah = $this->m_cashflow->get_summary_per_usaha($id_lb);
        }
        // =====================================

        // 1. Ambil data tujuan permohonan dari tabel 'latar_belakang'
// Ganti '$id_lb' dengan variabel yang sesuai di kode Anda
$latar_belakang = $this->db->select('jenis_permohonan')
                           ->from('latar_belakang')
                           ->where('id_lb', $id_lb) // Pastikan variabel ini ada
                           ->get()
                           ->row_array();

// Inisialisasi variabel untuk pengecekan
$is_restrukturisasi = false;

// 2. Cek apakah data ditemukan dan mengandung kata 'restrukturisasi' (case-insensitive)
if ($latar_belakang && isset($latar_belakang['jenis_permohonan'])) {
    // stristr digunakan untuk pencarian case-insensitive (tidak peduli huruf besar/kecil)
    if (stristr($latar_belakang['jenis_permohonan'], 'restrukturisasi') !== false) {
        $is_restrukturisasi = true;
    }
}

// 3. Tambahkan kondisi: Jalankan seluruh blok validasi HANYA JIKA BUKAN restrukturisasi
if (!$is_restrukturisasi) {

    // BLOK VALIDASI "SEBELUM" (hanya berjalan jika $data_sebelum tidak kosong)
    foreach ($data_sebelum as $usaha) {
        // ... (Seluruh logika validasi hybrid UNTUK SEBELUM) ...
        if (isset($usaha['total_omset']) && $usaha['total_omset'] > 0) {
            $range = null; $sektor = $usaha['sektor_usaha'] ?? null; $sub_sektor = $usaha['sub_sektor_usaha'] ?? null;
            if ($sektor && strpos($sektor, '.') !== false) { $range = $marginRanges[$sektor] ?? null; } 
            elseif ($sub_sektor && is_numeric($sub_sektor)) {
                $db_range = $this->db->select('margin_min as min, margin_max as max')->from('sub_sektor_usaha')->where('id', $sub_sektor)->get()->row_array();
                if ($db_range) { $range = ['min' => (float)$db_range['min'], 'max' => (float)$db_range['max']]; }
            }
            if ($range) {
                $minExpense = $usaha['total_omset'] - ($usaha['total_omset'] * $range['max']);
                $maxExpense = $usaha['total_omset'] - ($usaha['total_omset'] * $range['min']);
                if ($usaha['total_pengeluaran'] < $minExpense || $usaha['total_pengeluaran'] > $maxExpense) {
                    $nama_usaha = "Pendapatan Usaha " . substr($usaha['sumber_pendapatan'], -1);
                    $errorMessages[] = "Pengeluaran <strong>(Cashflow Sebelum)</strong> untuk <strong>".$nama_usaha."</strong> berada di luar rentang wajar.";
                }
            }
        }
    }

    // BLOK VALIDASI "SETELAH" (hanya berjalan jika $data_setelah tidak kosong)
    foreach ($data_setelah as $usaha) {
        // ... (Seluruh logika validasi hybrid UNTUK SETELAH) ...
        if (isset($usaha['total_omset']) && $usaha['total_omset'] > 0) {
            $range = null; $sektor = $usaha['sektor_usaha'] ?? null; $sub_sektor = $usaha['sub_sektor_usaha'] ?? null;
            if ($sektor && strpos($sektor, '.') !== false) { $range = $marginRanges[$sektor] ?? null; } 
            elseif ($sub_sektor && is_numeric($sub_sektor)) {
                $db_range = $this->db->select('margin_min as min, margin_max as max')->from('sub_sektor_usaha')->where('id', $sub_sektor)->get()->row_array();
                if ($db_range) { $range = ['min' => (float)$db_range['min'], 'max' => (float)$db_range['max']]; }
            }
            if ($range) {
                $minExpense = $usaha['total_omset'] - ($usaha['total_omset'] * $range['max']);
                $maxExpense = $usaha['total_omset'] - ($usaha['total_omset'] * $range['min']);
                if ($usaha['total_pengeluaran'] < $minExpense || $usaha['total_pengeluaran'] > $maxExpense) {
                    $nama_usaha = "Pendapatan Usaha " . substr($usaha['sumber_pendapatan'], -1);
                    $errorMessages[] = "Pengeluaran <strong>(Cashflow Setelah)</strong> untuk <strong>".$nama_usaha."</strong> berada di luar rentang yang ditentukan.";
                }
            }
        }
    }

} // Akhir dari kondisi if (!$is_restrukturisasi)

//  $debug_data = [
//         '1. INPUT PARAMETER' => [
//             'id_laporan_bi' => $id_lb,
//             'tipe_pengecekan' => $tipe
//         ],
//         '2. DATA CASHFLOW DARI MODEL' => [
//             'cashflow_sebelum' => $data_sebelum,
//             'cashflow_setelah' => $data_setelah
//         ],
//         '3. DATA PENENTU LOGIKA' => [
//             'data_latar_belakang' => $latar_belakang,
//             'hasil_apakah_restrukturisasi' => $is_restrukturisasi
//         ],
//         '4. HASIL AKHIR PROSES' => [
//             'pesan_error_terkumpul' => $errorMessages
//         ]
//     ];
//     var_dump($debug_data);
//     die();

        // Siapkan dan kirimkan respons JSON
        if (!empty($errorMessages)) {
            $response = ['status' => 'error', 'message' => implode('<br>', $errorMessages)];
        } else {
            $response = ['status' => 'success'];
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
}