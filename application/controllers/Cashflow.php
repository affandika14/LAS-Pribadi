<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cashflow extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_cashflow');
        $this->load->helper('url');
        $this->load->library(array('session'));
    }
    

    // Method untuk mengambil data sektor utama
public function get_sektor_usaha() {
    $this->load->model('m_sektor');
    $data = $this->m_sektor->get_all_sektor();
    echo json_encode($data);
}

// Method untuk mengambil sub sektor berdasarkan sektor yang dipilih
public function get_sub_sektor() {
    $sektor_id = $this->input->post('sektor_id');
    $this->load->model('m_sektor');
    $data = $this->m_sektor->get_sub_sektor_by_sektor($sektor_id);
    echo json_encode($data);
}

// Method untuk mengambil detail margin range berdasarkan sub sektor
public function get_margin_range() {
    $sub_sektor_id = $this->input->post('sub_sektor_id');
    $this->load->model('m_sektor');
    $data = $this->m_sektor->get_margin_range($sub_sektor_id);
    echo json_encode($data);
}


// yng perlu diganti start 
	//CRUD dengan jquery Ajax cashflow awal pendapatan
	function data_cashawpend()
	{
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->cashawpend_list($id_lb);
		echo json_encode($data);
	}

	function get_cashawpend()
	{
		$id_cf = $this->input->get('id');
		$data = $this->m_cashflow->get_cashawpend_by_kode($id_cf);
		echo json_encode($data);
	}

	public function seleksi_cashawpend() {
    $id_cf = $this->input->post('id_cf');
    $id_lb = $this->input->post('id_lb');
    $kode = $this->input->post('kode');
    $query = $this->m_cashflow->cek_id($id_lb, $kode)->num_rows();
    
    if (empty($query)) {
        $this->m_cashflow->add_cashawpend($id_cf);
    } else {
        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_b');
        $this->m_cashflow->edit_cashawpend($kode);
    }
}

	public function update_cashawpend() {
    // 1. Ambil data kunci dari form
    $id_lb = $this->input->post('id_lb');
    $kode  = $this->input->post('kode');
    $kode_perkiraan = $this->input->post('kode_perkiraan'); // Kunci untuk logika

    // 2. Hapus record lama terlebih dahulu (mengikuti alur Anda)
    $this->db->where(array('id_lb' => $id_lb, 'kode' => $kode));
    $this->db->delete('cashflow_b');

    // =================================================================
    // 3. LOGIKA KONDISIONAL BARU UNTUK MENENTUKAN SEKTOR & SUB SEKTOR
    // =================================================================
    $sektor = null;
    $sub_sektor = null;

    if ($kode_perkiraan === '4.1.4') {
        // Jika jenis pendapatan adalah "Gaji", set sektor manual dan ambil dari 'asal_pendapatan'
        $sektor = 12; // ID Sektor untuk Gaji
        $sub_sektor = $this->input->post('asal_pendapatan');
    } else {
        // Jika jenis pendapatan adalah "Usaha", ambil dari input sektor seperti biasa
        $sektor = $this->input->post('sektor');
        $sub_sektor = $this->input->post('sub_sektor');
    }
    // =================================================================

    // 4. Siapkan array LENGKAP dengan data yang sudah benar
    $data_to_save = array(
        'id_lb'           => $id_lb,
        'kode'            => $kode,
        'id_cf'           => $this->input->post('id_cf'), // Hati-hati dengan ini, lihat catatan di bawah
        'keterangan'      => $this->input->post('keterangan'),
        'sektor'          => $sektor, // MENGGUNAKAN VARIABEL YANG SUDAH DIPROSES
        'sub_sektor'      => $sub_sektor, // MENGGUNAKAN VARIABEL YANG SUDAH DIPROSES
        'omset'           => $this->input->post('omset'),
        'saldo'           => $this->input->post('margin'),
        'jenis'           => 'pendapatan',
        'kode_perkiraan'  => $kode_perkiraan,
        'kode_perkiraan2' => $this->input->post('kode_perkiraan2'),
        'nama_perkiraan'  => $this->input->post('nama_perkiraan'),
        'nama_perkiraan2' => $this->input->post('nama_perkiraan2')
    );

    // 5. Panggil fungsi 'edit_cashawpend' di model untuk menyimpan ulang data
    // Pastikan model Anda (m_cashflow) sudah di-load
    $this->m_cashflow->edit_cashawpend($data_to_save);
    
    // 6. Kirim respon sukses dalam format JSON
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success']);
}
	function delete_cashawpend()
	{
		$kode = $this->input->post('kode');
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->delete_cashawpend($kode,$id_lb);
		echo json_encode($data);
	}
	//End CRUD Jquery Ajax
// yang perlu diganti end
	    
	//CRUD dengan jquery Ajax cashflow awal pengeluaran
	function data_cashawpeng()
	{
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->cashawpeng_list($id_lb);
		echo json_encode($data);
	}

	function get_cashawpeng()
	{
		$id_cf = $this->input->get('id');
		$data = $this->m_cashflow->get_cashawpend_by_kode($id_cf);
		echo json_encode($data);
	}
    // Tambahkan fungsi ini di dalam controller cashflow Anda
public function get_saldo_perkiraan()
{
    // Ambil data dari AJAX POST
    $id_lb = $this->input->post('id_lb');
    $kode_perkiraan = $this->input->post('kode_perkiraan');
    
    // Panggil fungsi model
    $data = $this->m_cashflow->get_saldo_by_perkiraan($id_lb, $kode_perkiraan);
    
    // Jika tidak ada transaksi, total_saldo akan NULL. Ubah menjadi 0.
    if ($data->total_saldo === null) {
        $data->total_saldo = 0;
    }
    
    // Kirim hasil sebagai JSON
    header('Content-Type: application/json');
    echo json_encode($data);
}

	function seleksi_cashawpeng()
	{
		$id_cf = $this->input->post('id_cf');
		$id_lb = $this->input->post('id_lb');
		$kode = $this->input->post('kode');
		$query = $this->m_cashflow->cek_id($id_lb, $kode)->num_rows();
		if (empty($query)) {
			$this->m_cashflow->add_cashawpeng($id_cf);
		} else {
			$this->db->where(array('id_lb' => $id_lb));
			$this->db->where(array('kode' => $kode));
			$this->db->delete('cashflow_b');
			$this->m_cashflow->edit_cashawpeng($kode);
		}
	}

	function update_cashawpeng()
	{
		$id_lb = $this->input->post('id_lb');
        $kode = $this->input->post('kode');

        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_b');

        $hasil = $this->m_cashflow->edit_cashawpeng($kode);
		echo json_encode($hasil);
	}

	function delete_cashawpeng()
	{
		$kode = $this->input->post('kode');
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->delete_cashawpend($kode,$id_lb);
		echo json_encode($data);
	}

    // File: controllers/Cashflow.php

// controllers/Cashflow.php
// UPDATE METHOD CONTROLLER
public function cek_validasi_laporan_sebelum_ajax($id_lb)
{
    // Memanggil fungsi summary untuk data SEBELUM (dari tabel cashflow_b)
    $summary = $this->m_cashflow->get_summary_per_usaha_sebelum($id_lb); 

    // Margin ranges lama - tetap dipertahankan untuk backward compatibility
    $marginRanges = [ 
        '2.1' => ['min' => 0.10, 'max' => 0.20], '2.2' => ['min' => 0.05, 'max' => 0.15],
        '2.3' => ['min' => 0.20, 'max' => 0.40], '2.4' => ['min' => 0.15, 'max' => 0.30],
        '2.5' => ['min' => 0.15, 'max' => 0.30], '2.6' => ['min' => 0.15, 'max' => 0.35],
        '2.7' => ['min' => 0.20, 'max' => 0.40], '2.8' => ['min' => 0.15, 'max' => 0.30],
        '2.9' => ['min' => 0.25, 'max' => 0.50], '2.10' => ['min' => 0.30, 'max' => 0.60],
        '2.11' => ['min' => 0.30, 'max' => 0.50], '2.12' => ['min' => 0.25, 'max' => 0.50],
        '2.13' => ['min' => 0.20, 'max' => 0.40], '2.14' => ['min' => 0.15, 'max' => 0.25],
        '2.15' => ['min' => 0.08, 'max' => 0.18], '2.16' => ['min' => 0.10, 'max' => 0.20],
        '2.17' => ['min' => 0.10, 'max' => 0.50], '2.18' => ['min' => 0.80, 'max' => 1]
    ];

    // Load model untuk akses database margin ranges
    $this->load->model('m_sektor');
    
    $resultData = [];

    foreach ($summary as $usaha) {
        $status = 'Aman';
        $minExpense = 0;
        $maxExpense = 0;
        $persen_range = 'N/A';
        $nama_usaha = 'Usaha ' . ($usaha['kelompok_usaha'] ?? 'Tidak Diketahui');
        
        // Nama usaha berdasarkan sumber pendapatan
        if (isset($usaha['sumber_pendapatan'])) {
            if ($usaha['sumber_pendapatan'] == '4.1.1') $nama_usaha = "Pendapatan Usaha 1";
            elseif ($usaha['sumber_pendapatan'] == '4.1.2') $nama_usaha = "Pendapatan Usaha 2";
            elseif ($usaha['sumber_pendapatan'] == '4.1.3') $nama_usaha = "Pendapatan Usaha 3";
            elseif ($usaha['sumber_pendapatan'] == '4.1.4') $nama_usaha = "Pendapatan Lain/Gaji";
        }

        if (isset($usaha['total_omset']) && $usaha['total_omset'] > 0) {
            $sektor = $usaha['sektor_usaha'];
            $range = null;
            
            // === HYBRID LOGIC: DETEKSI SISTEM LAMA VS BARU ===
            if ($this->isOldSektorFormat($sektor)) {
                // === SISTEM LAMA: Ambil dari array marginRanges ===
                $range = isset($marginRanges[$sektor]) ? $marginRanges[$sektor] : null;
                
            } else {
                // =========================================================================
                // PERBAIKAN DI SINI: Gunakan 'sub_sektor_usaha' bukan 'sektor_usaha'
                // =========================================================================

                // Ambil ID sub_sektor yang benar dari hasil query model
                $id_sub_sektor = $usaha['sub_sektor_usaha']; 
                
                // Panggil fungsi dengan ID yang benar
                $range = $this->getMarginFromDatabase($id_sub_sektor);
            }

            // Proses validasi sama untuk kedua sistem
            if ($range) {
                $persen_range = ($range['min'] * 100) . '% - ' . ($range['max'] * 100) . '%';
                $minExpense = $usaha['total_omset'] - ($usaha['total_omset'] * $range['max']);
                $maxExpense = $usaha['total_omset'] - ($usaha['total_omset'] * $range['min']);
                
                if ($usaha['total_pengeluaran'] < $minExpense || $usaha['total_pengeluaran'] > $maxExpense) {
                    $status = 'Di Luar Range';
                }
            }
        }
        
        $resultData[] = [
            'nama_usaha'        => $nama_usaha,
            'total_omset'       => $usaha['total_omset'] ?? 0,
            'total_pengeluaran' => $usaha['total_pengeluaran'] ?? 0,
            'range_min'         => $minExpense,
            'range_max'         => $maxExpense,
            'persen_range'      => $persen_range,
            'status'            => $status
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($resultData);
}

// === HELPER METHODS ===

/**
 * Deteksi apakah sektor menggunakan format lama (2.1, 2.2, dst)
 */
private function isOldSektorFormat($sektor) {
    return $sektor && strpos($sektor, '.') !== false;
}

/**
 * Ambil margin range dari database untuk sistem baru
 */
public function getMarginFromDatabase($sub_sektor_id = null)
{
    // Menentukan apakah ini panggilan dari AJAX atau dari fungsi internal
    $is_ajax_call = ($sub_sektor_id === null);

    // Jika ini panggilan dari AJAX, ambil ID dari POST request
    if ($is_ajax_call) {
        $sub_sektor_id = $this->input->post('sub_sektor_id');
    }

    // =================================================================
    // LOGIKA INTI & STRUKTUR OUTPUT MENIRU REFERENSI ANDA SECARA PERSIS
    // =================================================================
    $data = null; // Nilai default jika data tidak ditemukan

    // 1. Pastikan ID yang masuk adalah numerik untuk keamanan
    if (!is_numeric($sub_sektor_id)) {
        // Biarkan $data tetap null
    } else {
        // 2. Mengambil kolom dengan alias 'min' dan 'max'
        $this->db->select('margin_min as min, margin_max as max');
        $this->db->from('sub_sektor_usaha');
        
        // 3. Mencari berdasarkan ID unik dari sub_sektor
        $this->db->where('id', $sub_sektor_id);
        
        $query = $this->db->get();
        
        // 4. Mengambil satu baris hasil query
        $result = $query->row_array();
        
        // 5. Cek dan format hasilnya persis seperti referensi
        if ($result && isset($result['min']) && isset($result['max'])) {
            $data = [
                'min' => (float)$result['min'],
                'max' => (float)$result['max']
            ];
        }
    }
    // =================================================================
    // AKHIR DARI LOGIKA REFERENSI
    // =================================================================

    // Menentukan output berdasarkan jenis panggilan
    if ($is_ajax_call) {
        // Mode AJAX: cetak output JSON
        header('Content-Type: application/json');
        echo json_encode($data);
    } else {
        // Mode Internal: kembalikan (return) data
        return $data;
    }
}
// Di dalam file: application/controllers/Cashflow.php

// 1. UPDATE cek_validasi_laporan_ajax - Support hybrid validation
public function cek_validasi_laporan_ajax($id_lb) {
    $summary = $this->m_cashflow->get_summary_per_usaha($id_lb); 

    $marginRanges = [ 
        '2.1' => ['min' => 0.10, 'max' => 0.20], '2.2' => ['min' => 0.05, 'max' => 0.15],
        '2.3' => ['min' => 0.20, 'max' => 0.40], '2.4' => ['min' => 0.15, 'max' => 0.30],
        '2.5' => ['min' => 0.15, 'max' => 0.30], '2.6' => ['min' => 0.15, 'max' => 0.35],
        '2.7' => ['min' => 0.20, 'max' => 0.40], '2.8' => ['min' => 0.15, 'max' => 0.30],
        '2.9' => ['min' => 0.25, 'max' => 0.50], '2.10' => ['min' => 0.30, 'max' => 0.60],
        '2.11' => ['min' => 0.30, 'max' => 0.50], '2.12' => ['min' => 0.25, 'max' => 0.50],
        '2.13' => ['min' => 0.20, 'max' => 0.40], '2.14' => ['min' => 0.15, 'max' => 0.25],
        '2.15' => ['min' => 0.08, 'max' => 0.18], '2.16' => ['min' => 0.10, 'max' => 0.20],
        '2.17' => ['min' => 0.10, 'max' => 0.50], '2.18' => ['min' => 0.80, 'max' => 1]
    ];
    
    $this->load->model('m_sektor');
    $resultData = [];

    foreach ($summary as $usaha) {
        $status = 'Aman';
        $minExpense = 0;
        $maxExpense = 0;
        $persen_range = 'N/A';
        
        $nama_usaha = 'Usaha Tidak Diketahui';
        if (isset($usaha['sumber_pendapatan'])) {
            if ($usaha['sumber_pendapatan'] == '4.1.1') $nama_usaha = "Pendapatan Usaha 1";
            elseif ($usaha['sumber_pendapatan'] == '4.1.2') $nama_usaha = "Pendapatan Usaha 2";
            elseif ($usaha['sumber_pendapatan'] == '4.1.3') $nama_usaha = "Pendapatan Usaha 3";
            elseif ($usaha['sumber_pendapatan'] == '4.1.4') $nama_usaha = "Pendapatan Lain/Gaji";
        }

        if (isset($usaha['total_omset']) && $usaha['total_omset'] > 0) {
            $sektor = $usaha['sektor_usaha'];
            $sub_sektor = $usaha['sub_sektor_usaha'];
            $range = null;
            
            // === HYBRID LOGIC ===
            if ($this->isOldSektorFormat_setelah($sektor)) {
                // Sistem lama: ambil dari array marginRanges
                $range = isset($marginRanges[$sektor]) ? $marginRanges[$sektor] : null;
                
            } elseif ($sub_sektor) {
                // =========================================================================
                // PERBAIKAN DI SINI: Gunakan 'sub_sektor_usaha' bukan 'sektor_usaha'
                // =========================================================================

                // Ambil ID sub_sektor yang benar dari hasil query model
                $id_sub_sektor = $usaha['sub_sektor_usaha']; 
                
                // Panggil fungsi dengan ID yang benar
                $range = $this->getMarginFromDatabase($id_sub_sektor);
            }

            // Validasi margin
            if ($range) {
                $persen_range = ($range['min'] * 100) . '% - ' . ($range['max'] * 100) . '%';
                $minExpense = $usaha['total_omset'] - ($usaha['total_omset'] * $range['max']);
                $maxExpense = $usaha['total_omset'] - ($usaha['total_omset'] * $range['min']);
                
                if ($usaha['total_pengeluaran'] < $minExpense || $usaha['total_pengeluaran'] > $maxExpense) {
                    $status = 'Di Luar Range';
                }
            }
        }
        
        $resultData[] = [
            'nama_usaha'        => $nama_usaha,
            'total_omset'       => $usaha['total_omset'],
            'total_pengeluaran' => $usaha['total_pengeluaran'],
            'range_min'         => $minExpense,
            'range_max'         => $maxExpense,
            'persen_range'      => $persen_range,
            'status'            => $status
        ];
    }

    header('Content-Type: application/json');
    echo json_encode($resultData);
}

// 2. UPDATE data_cashsetpend - Tidak berubah
public function data_cashsetpend() {
    $id_lb = $this->input->post('id_lb');
    $data = $this->m_cashflow->cashsetpend_list($id_lb);
    echo json_encode($data);
}

// 3. UPDATE get_cashsetpend - Tidak berubah  
public function get_cashsetpend() {
    $id_cf = $this->input->get('id');
    $data = $this->m_cashflow->get_cashsetpend_by_kode($id_cf);
    echo json_encode($data);
}

// 4. UPDATE seleksi_cashsetpend - Support sub_sektor
public function seleksi_cashsetpend() {
    $id_lb = $this->input->post('id_lb');
    $kode  = $this->input->post('kode');
    
    $query = $this->m_cashflow->cek_id_set($id_lb, $kode)->num_rows();

    if (empty($query)) {
        // Data baru
        $result = $this->m_cashflow->add_cashsetpend();
    } else {
        // Data edit, hapus dulu kemudian insert ulang
        $this->db->where(['id_lb' => $id_lb, 'kode' => $kode]);
        $this->db->delete('cashflow_a');
        
        $data_to_save = array(
            'id_lb'           => $this->input->post('id_lb'),
            'keterangan'      => $this->input->post('keterangan'),
            'sektor'          => $this->input->post('sektor'),
            'sub_sektor'      => $this->input->post('sub_sektor'), // BARU
            'saldo'           => $this->input->post('saldo'),
            'jenis'           => $this->input->post('jenis'),
            'kode'            => $kode,
            'kode_perkiraan'  => $this->input->post('kode_perkiraan_cp'),
            'kode_perkiraan2' => $this->input->post('kode_perkiraan_cp2'),
            'nama_perkiraan'  => $this->input->post('nama_perkiraan_cp'),
            'nama_perkiraan2' => $this->input->post('nama_perkiraan_cp2')
        );
        
        $result = $this->m_cashflow->edit_cashsetpend($data_to_save);
    }
    
    if ($result) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data']);
    }
}

// 5. UPDATE update_cashsetpend - Support sub_sektor  
public function update_cashsetpend() {
    // 1. Ambil data kunci dari form (disamakan dengan cashawpend)
    $id_lb = $this->input->post('id_lb');
    $kode  = $this->input->post('kode');
    $kode_perkiraan = $this->input->post('kode_perkiraan'); // Kunci untuk logika

    // 2. Hapus record lama dari tabel 'cashflow_a' (sesuai fungsi aslinya)
    $this->db->where(['id_lb' => $id_lb, 'kode' => $kode]);
    $this->db->delete('cashflow_a');

    // =================================================================
    // 3. LOGIKA KONDISIONAL DARI 'update_cashawpend' DITERAPKAN DI SINI
    // =================================================================
    $sektor = null;
    $sub_sektor = null;

    if ($kode_perkiraan === '4.1.4') {
        // Jika jenis pendapatan adalah "Gaji", set sektor manual dan ambil sub_sektor dari 'asal_pendapatan'
        // Pastikan form edit Anda juga mengirimkan 'asal_pendapatan' jika '4.1.4' dipilih.
        $sektor = 12; // ID Sektor untuk Gaji/Lainnya
        $sub_sektor = $this->input->post('asal_pendapatan');
    } else {
        // Jika jenis pendapatan adalah "Usaha", ambil dari input sektor seperti biasa
        $sektor = $this->input->post('sektor');
        $sub_sektor = $this->input->post('sub_sektor');
    }
    // =================================================================

    // 4. Siapkan array LENGKAP dengan data yang sudah benar
    $data_to_save = array(
        'id_lb'           => $this->input->post('id_lb'),
        'keterangan'      => $this->input->post('keterangan'),
        'sektor'          => $sektor, // MENGGUNAKAN VARIABEL YANG SUDAH DIPROSES
        'sub_sektor'      => $sub_sektor, // MENGGUNAKAN VARIABEL YANG SUDAH DIPROSES
        'saldo'           => $this->input->post('saldo'),
        'jenis'           => $this->input->post('jenis'),
        'kode'            => $kode,
        'kode_perkiraan'  => $kode_perkiraan,
        'kode_perkiraan2' => $this->input->post('kode_perkiraan2'),
        'nama_perkiraan'  => $this->input->post('nama_perkiraan'),
        'nama_perkiraan2' => $this->input->post('nama_perkiraan2')
    );

    // 5. Panggil model 'edit_cashsetpend' (sesuai fungsi aslinya)
    $result = $this->m_cashflow->edit_cashsetpend($data_to_save);
    
    // 6. Kirim respon (sesuai fungsi aslinya)
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil diupdate']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate data']);
    }
}

// 6. UPDATE delete_cashsetpend - Tidak berubah
public function delete_cashsetpend() {
    $kode = $this->input->post('kode');
    $id_lb = $this->input->post('id_lb');
    $data = $this->m_cashflow->delete_cashsetpend($kode, $id_lb);
    echo json_encode($data);
}

// === HELPER METHODS BARU ===

/**
 * Deteksi format sektor lama untuk cashflow setelah
 */
private function isOldSektorFormat_setelah($sektor) {
    return $sektor && strpos($sektor, '.') !== false;
}

/**
 * Ambil margin range dari database untuk sistem baru (cashflow setelah)
 */
private function getMarginFromSubSektor_setelah($sub_sektor_id) {
    $this->db->select('margin_min as min, margin_max as max');
    $this->db->from('sub_sektor_usaha');
    $this->db->where('id', $sub_sektor_id);
    $query = $this->db->get();
    
    $result = $query->row_array();
    
    if ($result && $result['min'] && $result['max']) {
        return [
            'min' => (float)$result['min'],
            'max' => (float)$result['max']
        ];
    }
    
    return null;
}
	//End CRUD Jquery Ajax
// yang perlu diganti end
		    
	//CRUD dengan jquery Ajax cashflow setelah pengeluaran
	// BARU: Fungsi untuk mengambil saldo dari tabel cashflow_a
public function get_saldo_perkiraan_a()
{
    // Ambil data dari AJAX POST
    $id_lb = $this->input->post('id_lb');
    $kode_perkiraan = $this->input->post('kode_perkiraan');
    
    // Panggil fungsi model yang baru
    $data = $this->m_cashflow->get_saldo_by_perkiraan_a($id_lb, $kode_perkiraan);
    
    // Jika tidak ada transaksi, total_saldo akan NULL. Ubah menjadi 0.
    if ($data->total_saldo === null) {
        $data->total_saldo = 0;
    }
    
    // Kirim hasil sebagai JSON
    header('Content-Type: application/json');
    echo json_encode($data);
}

//CRUD dengan jquery Ajax cashflow setelah pengeluaran 
function data_cashsetpeng()
{
    $id_lb = $this->input->post('id_lb');
    $data = $this->m_cashflow->cashsetpeng_list($id_lb);
    echo json_encode($data);
}

function get_cashsetpeng()
{
    $id_cf = $this->input->get('id');
    // DIUBAH: Menggunakan fungsi yang telah diperbaiki di model
    $data = $this->m_cashflow->get_cashsetpeng_by_kode($id_cf); 
    echo json_encode($data);
}

function seleksi_cashsetpeng()
{
    // Logika ini sudah benar (menggunakan add_cashsetpeng)
    $id_cf = $this->input->post('id_cf');
    $id_lb = $this->input->post('id_lb');
    $kode = $this->input->post('kode');
    $query = $this->m_cashflow->cek_id_set($id_lb, $kode)->num_rows();
    
    if (empty($query)) {
        $this->m_cashflow->add_cashsetpeng($id_cf);
        // TAMBAHKAN response untuk JavaScript
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil ditambahkan']);
    } else {
        // Logika "Delete then Insert" untuk update, jika diperlukan.
        // Tapi umumnya ini di-handle oleh fungsi update_cashsetpeng
        echo json_encode(['status' => 'info', 'message' => 'Data sudah ada']);
    }
}

function update_cashsetpeng()
{
    $id_lb = $this->input->post('id_lb');
    $kode = $this->input->post('kode_setpeng'); // Mengambil dari nama input form

    // Hapus entri lama
    $this->db->where(array('id_lb' => $id_lb));
    $this->db->where(array('kode' => $kode));
    $this->db->delete('cashflow_a');

    // Panggil fungsi edit (yang akan insert ulang)
    // Fungsi model edit_cashsetpeng akan mengambil data dari post secara langsung
    $hasil = $this->m_cashflow->edit_cashsetpeng(); 
    echo json_encode($hasil);
}

function delete_cashsetpeng()
{
    $kode = $this->input->post('kode');
    $id_lb = $this->input->post('id_lb');
    // DIUBAH: Pastikan memanggil fungsi delete yang benar
    $data = $this->m_cashflow->delete_cashsetpeng($kode, $id_lb); 
    echo json_encode($data);
}

	//End CRUD Jquery Ajax		  

	//CRUD dengan jquery Ajax cashflow setelah hutang
	function data_cashsethut()
	{
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->cashsethut_list($id_lb);
		echo json_encode($data);
	}

	function get_cashsethut()
	{
		$id_cf = $this->input->get('id');
		$data = $this->m_cashflow->get_cashsetpend_by_kode($id_cf);
		echo json_encode($data);
	}
    
    function get_cashsethut_by_kode()
{
    $id_cf = $this->input->get('id_cf');
    
    // Ambil kode dan id_lb dari id_cf yang diterima
    $first_data = $this->db->query("
        SELECT kode, id_lb FROM cashflow_a 
        WHERE id_cf = '$id_cf' 
        LIMIT 1
    ")->row();
    
    if($first_data) {
        // Ambil semua data dengan kode dan id_lb yang sama (baik K maupun D)
        $data = $this->db->query("
            SELECT * FROM cashflow_a 
            WHERE kode = '{$first_data->kode}' 
            AND id_lb = '{$first_data->id_lb}'
            AND jenis = 'hutang' 
            ORDER BY kode_jenis DESC
        ")->result();
        
        echo json_encode($data);
    } else {
        echo json_encode(array());
    }
}

	function seleksi_cashsethut()
	{
		$id_cf = $this->input->post('id_cf');
		$id_lb = $this->input->post('id_lb');
		$kode = $this->input->post('kode');
		$query = $this->m_cashflow->cek_id_set($id_lb, $kode)->num_rows();
		if (empty($query)) {
			$this->m_cashflow->add_cashsethut($id_cf);
		} else {
			$this->db->where(array('id_lb' => $id_lb));
			$this->db->where(array('kode' => $kode));
			$this->db->delete('cashflow_a');
			$this->m_cashflow->edit_cashsethut($kode);
		}
	}

	function update_cashsethut()
	{
		$id_lb = $this->input->post('id_lb');
        $kode = $this->input->post('kode');

        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_a');

        $hasil = $this->m_cashflow->edit_cashsethut($kode);
		echo json_encode($hasil);
	}

	function delete_cashsethut()
	{
		$kode = $this->input->post('kode');
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->delete_cashsetpend($kode,$id_lb);
		echo json_encode($data);
	}
	//End CRUD Jquery Ajax 
    
	//CRUD dengan jquery Ajax cashflow lain pendapatan
/**
 * It takes the value of the id_lb field from the form, and uses it to query the database for the data
 * that matches that id_lb
 */
	function data_cashpendlain()
	{
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->cashpendlain_list($id_lb);
		echo json_encode($data);
	}

/**
 * It gets the data from the database and returns it as a JSON object
 */
	function get_cashpendlain()
	{
		$id_cf = $this->input->get('id');
		$data = $this->m_cashflow->get_cashpendlain_by_kode($id_cf);
		echo json_encode($data);
	}

/**
 * It checks if the row exists, if it doesn't, it inserts a new row, if it does, it deletes the row and
 * inserts a new one
 */
	function seleksi_cashpendlain()
	{
		$id_cf = $this->input->post('id_cf');
		$id_lb = $this->input->post('id_lb');
		$kode = $this->input->post('kode');
		$query = $this->m_cashflow->cek_id_lain($id_lb, $kode)->num_rows();
		if (empty($query)) {
			$this->m_cashflow->add_cashpendlain($id_cf);
		} else {
			$this->db->where(array('id_lb' => $id_lb));
			$this->db->where(array('kode' => $kode));
			$this->db->delete('cashflow_lain');
			$this->m_cashflow->edit_cashpendlain($kode);
		}
	}

/**
 * It takes the id_lb and kode from the form, deletes the old data from the database, and then inserts
 * the new data
 */
	function update_cashpendlain()
	{
		$id_lb = $this->input->post('id_lb');
        $kode = $this->input->post('kode');

        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_lain');

        $hasil = $this->m_cashflow->edit_cashpendlain($kode);
		echo json_encode($hasil);
	}

/**
 * The above function is used to delete the cash flow data.
 */
	function delete_cashpendlain()
	{
		$kode = $this->input->post('kode');
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->delete_cashpendlain($kode,$id_lb);
		echo json_encode($data);
	}
	//End CRUD Jquery Ajax
	    
	//CRUD dengan jquery Ajax cashflow lain pengeluaran
/**
 * It takes the value of the id_lb field from the form, and uses it to query the database for the data
 * that matches that id_lb
 */
	function data_cashpenglain()
	{
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->cashpenglain_list($id_lb);
		echo json_encode($data);
	}

/**
 * The above function is used to get the cash flow data from the database.
 */
	function get_cashpenglain()
	{
		$id_cf = $this->input->get('id');
		$data = $this->m_cashflow->get_cashpendlain_by_kode($id_cf);
		echo json_encode($data);
	}

/**
 * It checks if the row exists, if it doesn't, it inserts a new row, if it does, it updates the
 * existing row
 */
	function seleksi_cashpenglain()
	{
		$id_cf = $this->input->post('id_cf');
		$id_lb = $this->input->post('id_lb');
		$kode = $this->input->post('kode');
		$query = $this->m_cashflow->cek_id_lain($id_lb, $kode)->num_rows();
		if (empty($query)) {
			$this->m_cashflow->add_cashpenglain($id_cf);
		} else {
			$this->db->where(array('id_lb' => $id_lb));
			$this->db->where(array('kode' => $kode));
			$this->db->delete('cashflow_lain');
			$this->m_cashflow->edit_cashpenglain($kode);
		}
	}

	/**
	 * It takes the id_lb and kode from the form, deletes the row from the database, and then updates the
	 * database with the new values
	 */
	function update_cashpenglain()
	{
		$id_lb = $this->input->post('id_lb');
        $kode = $this->input->post('kode');

        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_lain');

        $hasil = $this->m_cashflow->edit_cashpenglain($kode);
		echo json_encode($hasil);
	}

/**
 * The above function is used to delete the cash flow data.
 */
	function delete_cashpenglain()
	{
		$kode = $this->input->post('kode');
		$id_lb = $this->input->post('id_lb');
		$data = $this->m_cashflow->delete_cashpendlain($kode,$id_lb);
		echo json_encode($data);
	}
	//End CRUD Jquery Ajax
	 






    public function index()
    {
        $data['title'] = 'Latar Belakang';
        $data['user'] = $this->db->get_where('user', ['email' =>
        $this->session->userdata('email')])->row_array();
        $data['query'] = $this->m_cashflow->tampil_data();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('kredit/lb', $data);
        $this->load->view('templates/footer');
    }

    public function add()
    {
        $id_cf = $this->input->post('id_cf');

        $this->m_cashflow->add_data($id_cf);
    }

    public function edit()
    {
        $id_lb = $this->input->post('id_lbcp');
        $kode = $this->input->post('kodecp');

        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_a');

        $this->m_cashflow->edit_data($kode);
    }
    
    public function hapusCashflowsPendapatan()
	{
		$idt = $this->input->post('idHapusCashflowsPendapatan');        
		$id_lb = $this->input->post('id_lb');
		$this->m_cashflow->hapusCashflowsPendapatan($idt, $id_lb);
	}

    public function add2()
    {
        $id_cf = $this->input->post('id_cf');
        $this->m_cashflow->add_data2($id_cf);
    }
    
    public function editp()
    {
        $id_lb = $this->input->post('id_lbcpe');
        $kode = $this->input->post('kodecpe');
        
        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_a');

        $this->m_cashflow->edit_datap($kode);
    }
        
    public function hapusCashflowsPengeluaran()
	{
		$idt = $this->input->post('idHapusCashflowsPengeluaran');        
		$id_lb = $this->input->post('id_lb');
		$this->m_cashflow->hapusCashflowsPengeluaran($idt, $id_lb);
	}

    public function add_hutang()
    {
        $id_cf = $this->input->post('id_cf');
        $this->m_cashflow->add_data_hutang($id_cf);
    }

	
/*
    public function templateword()
    {
        $id_lb = $_GET['id_lb'];
        $next = $this->db->query("SELECT * FROM latar_belakang WHERE id_lb='$id_lb'");
        foreach ($next->result() as $row) {
            require 'vendor/autoload.php';
            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor("C:/xampp/htdocs/analisakredit/cache/" . $row->nama_debitur . date('d-m-y') . ".docx");
        }

        $surat = $this->db->query("SELECT * FROM cashflow_b WHERE id_lb='$id_lb'");
        foreach ($surat->result() as $row) {

            $replacements = array();
            foreach ($surat->result() as $row) {

                $replacements[] = array(
                    'no_cf'    => $row->no,
                    'ket_cf'    => $row->keterangan,
                    'pemasukan'        => number_format($row->pemasukan),
                    'pengeluaran'        => number_format($row->pengeluaran),
                    'saldo_cf'  => number_format($row->saldo)
                );
            }
            $templateProcessor->cloneRowAndSetValues('no_cf', $replacements);

            foreach ($next->result() as $row) {
                $pathToSave = "C:/xampp/htdocs/analisakredit/cache/" . $row->nama_debitur . date('d-m-y') . ".docx";
                $templateProcessor->saveAs($pathToSave);
            }
            redirect('test?id_lb=' . $id_lb);
        }
    }

    public function templateword2()
    {
        $id_lb = $_GET['id_lb'];
        $next = $this->db->query("SELECT * FROM latar_belakang WHERE id_lb='$id_lb'");
        foreach ($next->result() as $row) {
            require 'vendor/autoload.php';
            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor("C:/xampp/htdocs/analisakredit/cache/" . $row->nama_debitur . date('d-m-y') . ".docx");
        }

        $surat = $this->db->query("SELECT * FROM cashflow_a WHERE id_lb='$id_lb'");
        foreach ($surat->result() as $row) {

            $replacements = array();
            foreach ($surat->result() as $row) {

                $replacements[] = array(
                    'no_cf_'    => $row->no,
                    'ket_cf_'    => $row->keterangan,
                    'pemasukan_'        => number_format($row->pemasukan),
                    'pengeluaran_'        => number_format($row->pengeluaran),
                    'saldo_cf_'  => number_format($row->saldo)
                );
            }
            $templateProcessor->cloneRowAndSetValues('no_cf_', $replacements);

            foreach ($next->result() as $row) {
                $pathToSave = "C:/xampp/htdocs/analisakredit/cache/" . $row->nama_debitur . date('d-m-y') . ".docx";
                $templateProcessor->saveAs($pathToSave);
            }
            redirect('test?id_lb=' . $id_lb);
        }
    }

*/
}