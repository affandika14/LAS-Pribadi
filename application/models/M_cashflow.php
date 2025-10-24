<?php

class M_cashflow extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('session'));
    }

public function get_sektor_usaha() {
    // Debug 1: Cek apakah method terpanggil
    die('Method get_sektor_usaha dipanggil!');
    
    // Setelah yakin method terpanggil, ganti dengan ini:
    /*
    $this->load->model('m_sektor');
    die('Model berhasil di-load!');
    */
    
    // Setelah yakin model berhasil, ganti dengan ini:
    /*
    $this->load->model('m_sektor');
    $data = $this->m_sektor->get_all_sektor();
    die('Data: ' . print_r($data, true));
    */
    
    // Kalau semua OK, baru pakai yang final:
    /*
    $this->load->model('m_sektor');
    $data = $this->m_sektor->get_all_sektor();
    echo json_encode($data);
    */
}

// UNTUK MODEL - Tambahkan di m_sektor.php
public function get_all_sektor() {
    // Debug database
    die('Method model dipanggil! Database: ' . $this->db->database);
    
    // Setelah yakin method dipanggil, ganti dengan:
    /*
    $query = $this->db->get('sektor_usaha');
    die('Query result: ' . print_r($query->result(), true));
    */
    
    // Final version:
    /*
    $this->db->select('*');
    $this->db->from('sektor_usaha');
    $this->db->order_by('nama_sektor', 'ASC');
    $query = $this->db->get();
    return $query->result();
    */
}
    // untuk sektor
     // Fungsi untuk mengambil semua sektor utama
    // public function get_all_sektor() {
    //     $this->db->select('*');
    //     $this->db->from('sektor_usaha');
    //     $this->db->order_by('nama_sektor', 'ASC');
    //     $query = $this->db->get();
    //     return $query->result();
    // }

    // // Fungsi untuk mengambil sub sektor berdasarkan sektor_id
    // public function get_sub_sektor_by_sektor($sektor_id) {
    //     $this->db->select('*');
    //     $this->db->from('sub_sektor_usaha');
    //     $this->db->where('sektor_id', $sektor_id);
    //     $this->db->order_by('nama_sub_sektor', 'ASC');
    //     $query = $this->db->get();
    //     return $query->result();
    // }

    // // Fungsi untuk mengambil detail sub sektor berdasarkan ID
    // public function get_sub_sektor_detail($sub_sektor_id) {
    //     $this->db->select('ss.*, s.nama_sektor');
    //     $this->db->from('sub_sektor_usaha ss');
    //     $this->db->join('sektor_usaha s', 's.id = ss.sektor_id');
    //     $this->db->where('ss.id', $sub_sektor_id);
    //     $query = $this->db->get();
    //     return $query->row();
    // }

    // // Fungsi untuk mengambil margin range berdasarkan sub sektor ID
    // public function get_margin_range($sub_sektor_id) {
    //     $this->db->select('margin_min, margin_max, range_omzet, risiko');
    //     $this->db->from('sub_sektor_usaha');
    //     $this->db->where('id', $sub_sektor_id);
    //     $query = $this->db->get();
    //     return $query->row();
    // }

    // // Fungsi untuk mengambil semua data sektor dan sub sektor untuk dropdown
    // public function get_sektor_with_sub_sektor() {
    //     $this->db->select('s.id as sektor_id, s.nama_sektor, ss.id as sub_sektor_id, ss.nama_sub_sektor, ss.margin_min, ss.margin_max, ss.range_omzet, ss.risiko');
    //     $this->db->from('sektor_usaha s');
    //     $this->db->join('sub_sektor_usaha ss', 's.id = ss.sektor_id', 'left');
    //     $this->db->order_by('s.nama_sektor, ss.nama_sub_sektor');
    //     $query = $this->db->get();
    //     return $query->result();
    // }

// yang perlu diganti start
    //CRUD dengan jquery Ajax cashflow awal pendapatan
	function get_kode($id_lb)
    {
        $cd = $this->db->query("SELECT MAX(kode) AS kd_max FROM cashflow_b WHERE id_lb='$id_lb'");
        if ($cd->num_rows() > 0) {
            $data = $cd->row();
            $tmp = ((int)$data->kd_max) + 1;
        } else {
            $tmp = "1";
        }
        return $tmp;
    }

    // Fungsi untuk mengecek ID. TIDAK PERLU DIUBAH.
    function cek_id($id_lb, $kode)
    {
        $query = array('id_lb' => $id_lb, 'kode' => $kode);
        return $this->db->get_where('cashflow_b', $query);
    }

    // Fungsi untuk menampilkan daftar cashflow. TIDAK PERLU DIUBAH (karena SELECT *).
    function cashawpend_list($id_lb)
    {
        $hasil = $this->db->query("SELECT * FROM cashflow_b WHERE id_lb=$id_lb AND jenis='pendapatan' AND kode_jenis='K'");
        return $hasil->result();
    }

    // FUNGSI UNTUK MENGAMBIL DATA EDIT (DISESUAIKAN)
    function get_cashawpend_by_kode($id_cf) {
    $this->db->select(
        'kredit.id_cf, 
         kredit.id_lb, 
         kredit.kode, 
         kredit.keterangan, 
         kredit.saldo, 
         kredit.sektor, 
         kredit.sub_sektor,
         kredit.omset, 
         kredit.kode_perkiraan,
         debit.kode_perkiraan AS kode_perkiraan2'
    );
    $this->db->from('cashflow_b AS kredit');
    $this->db->join(
        'cashflow_b AS debit',
        'kredit.id_lb = debit.id_lb AND kredit.kode = debit.kode AND debit.kode_jenis = "D"',
        'left'
    );
    $this->db->where('kredit.id_cf', $id_cf);
    $this->db->where('kredit.kode_jenis', 'K');

    $query = $this->db->get();
    return $query->row_array(); 
}
    // FUNGSI UNTUK MENAMBAH DATA BARU (DISESUAIKAN)
    // Parameter $data tidak digunakan di dalam fungsi, jadi bisa dihapus untuk kode yang lebih bersih
function add_cashawpend() {
    // 1. Ambil semua data umum dari POST
    $id_lb = $this->input->post('id_lb');
    $kode = $this->get_kode($id_lb);
    $kode_perkiraan = $this->input->post('kode_perkiraan'); // Ini menjadi kunci logika
    $kode_perkiraan2 = $this->input->post('kode_perkiraan2');
    $nama_perkiraan = $this->input->post('nama_perkiraan');
    $nama_perkiraan2 = $this->input->post('nama_perkiraan2');
    $keterangan = $this->input->post('keterangan');
    $jenis = $this->input->post('jenis');
    $omset = $this->input->post('omset');
    $margin = $this->input->post('saldo');

    // --- LOGIKA KONDISIONAL UNTUK SEKTOR ---
    // Variabel untuk menampung nilai
    $sektor = null;
    $sub_sektor = null;
    
    // Cek jika kode perkiraan adalah untuk 'Pendapatan Lain / Gaji'
    // Asumsi kodenya sama dengan sebelumnya yaitu '4.1.4'
    if ($kode_perkiraan === '4.1.4') { 
        // Jika ya, set sektor secara manual dan ambil sub_sektor dari input 'asal_pendapatan'
        $sektor = 12; // ID Sektor "Gaji & Pendapatan Lain"
        $sub_sektor = $this->input->post('asal_pendapatan');
    } else {
        // Jika tidak, ambil dari input 'sektor' dan 'sub_sektor' seperti biasa
        $sektor = $this->input->post('sektor');
        $sub_sektor = $this->input->post('sub_sektor');
    }
    // --- AKHIR LOGIKA KONDISIONAL ---

    // 2. Susun array data KREDIT (sudah menggunakan variabel $sektor & $sub_sektor yang benar)
    $data_kredit = array(
        'id_lb'          => $id_lb,
        'kode_perkiraan' => $kode_perkiraan,
        'nama_perkiraan' => $nama_perkiraan,
        'keterangan'     => $keterangan,
        'saldo'          => $margin,
        'kode_jenis'     => 'K',
        'jenis'          => $jenis,
        'kode'           => $kode,
        'sektor'         => $sektor,     // Menggunakan variabel yang sudah diproses
        'sub_sektor'     => $sub_sektor, // Menggunakan variabel yang sudah diproses
        'omset'          => $omset,
    );

    // 3. Susun array data DEBIT
    $data_debit = array(
        'id_lb'          => $id_lb,
        'kode_perkiraan' => $kode_perkiraan2,
        'nama_perkiraan' => $nama_perkiraan2,
        'keterangan'     => $keterangan,
        'saldo'          => $margin,
        'kode_jenis'     => 'D',
        'jenis'          => $jenis,
        'kode'           => $kode,
        'sektor'         => $sektor,     // Menggunakan variabel yang sudah diproses
        'sub_sektor'     => $sub_sektor, // Menggunakan variabel yang sudah diproses
        'omset'          => $omset,
    );

    // 4. Insert kedua data ke database
    $this->db->insert('cashflow_b', $data_kredit);
    return $this->db->insert('cashflow_b', $data_debit);
}

    // FUNGSI UNTUK MENGUBAH DATA (VERSI FINAL LENGKAP)
function edit_cashawpend($data) {
    // Ambil data dari parameter yang dikirim dari controller
    $id_lb = $data['id_lb'];
    $kode = $data['kode'];
    $kode_perkiraan = $data['kode_perkiraan'];
    $kode_perkiraan2 = $data['kode_perkiraan2'];
    $nama_perkiraan = $data['nama_perkiraan'];
    $nama_perkiraan2 = $data['nama_perkiraan2'];
    $keterangan = $data['keterangan'];
    $sektor = $data['sektor'];
    $sub_sektor = $data['sub_sektor']; // BARU
    $omset = $data['omset'];
    $margin = $data['saldo'];

    // Data KREDIT
    $data_kredit = array(
        'id_lb'          => $id_lb,
        'kode_perkiraan' => $kode_perkiraan,
        'nama_perkiraan' => $nama_perkiraan,
        'keterangan'     => $keterangan,
        'saldo'          => $margin,
        'kode_jenis'     => 'K',
        'jenis'          => 'pendapatan',
        'kode'           => $kode,
        'sektor'         => $sektor,
        'sub_sektor'     => $sub_sektor, // BARU
        'omset'          => $omset,
    );

    // Data DEBIT
    $data_debit = array(
        'id_lb'          => $id_lb,
        'kode_perkiraan' => $kode_perkiraan2,
        'nama_perkiraan' => $nama_perkiraan2,
        'keterangan'     => $keterangan,
        'saldo'          => $margin,
        'kode_jenis'     => 'D',
        'jenis'          => 'pendapatan',
        'kode'           => $kode,
        'sektor'         => $sektor,
        'sub_sektor'     => $sub_sektor, // BARU
        'omset'          => $omset,
    );

    // Insert kedua data ke database
    $this->db->insert('cashflow_b', $data_kredit);
    return $this->db->insert('cashflow_b', $data_debit);
}

    // Fungsi untuk menghapus data. TIDAK PERLU DIUBAH.
    function delete_cashawpend($kode, $id_lb)
    {
        return $this->db->query("DELETE FROM cashflow_b WHERE id_lb='$id_lb' AND kode='$kode'");
    }
	//END CRUD dengan jquery Ajax
// yang perlu diganti end
	
    //CRUD dengan jquery Ajax cashflow awal pengeluaran
	function cashawpeng_list($id_lb)
	{
		$hasil = $this->db->query("SELECT * FROM cashflow_b WHERE id_lb=$id_lb AND jenis='pengeluaran' AND kode_jenis='K'");
		return $hasil->result();
	}
    // Tambahkan fungsi ini di dalam model m_cashflow Anda
function get_saldo_by_perkiraan($id_lb, $kode_perkiraan)
{
    // Query ini menghitung (Total Saldo Debit) - (Total Saldo Kredit)
    $this->db->select("(SUM(CASE WHEN kode_jenis = 'D' THEN saldo ELSE 0 END) - SUM(CASE WHEN kode_jenis = 'K' THEN saldo ELSE 0 END)) as total_saldo");
    $this->db->from('cashflow_b');
    $this->db->where('id_lb', $id_lb);
    $this->db->where('kode_perkiraan', $kode_perkiraan);
    $query = $this->db->get();
    
    // Mengembalikan satu baris hasil sebagai objek
    return $query->row();
}
	
	function add_cashawpeng($data)
    {
        // --- Mengambil semua data dari form (field lama) ---
        $id_cf = $this->input->post('id_cf');
        $id_lb = $this->input->post('id_lb');
        $kode = $this->get_kode($id_lb); // Memanggil fungsi get_kode
        $kode_perkiraan = $this->input->post('kode_perkiraanp');
        $kode_perkiraan2 = $this->input->post('kode_perkiraanp2');
        $nama_perkiraan = $this->input->post('nama_perkiraanp');
        $nama_perkiraan2 = $this->input->post('nama_perkiraanp2');
        $keterangan = $this->input->post('keteranganp');
        $saldo = $this->input->post('saldop');
        $kode_jenis = 'K'; // Sisi Kredit (Uang keluar dari Kas/Bank)
        $kode_jenis2 = 'D'; // Sisi Debit (Beban bertambah)
        $jenis = $this->input->post('jenisp');

        

        // Data untuk sisi KREDIT (sumber uang keluar)
        $data_kredit = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan,
            'nama_perkiraan'    => $nama_perkiraan,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis,
            'jenis'        => $jenis,
            'kode'        => $kode,
            
        );

        // Data untuk sisi DEBIT (tujuan uang digunakan)
        $data_debit = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan2,
            'nama_perkiraan'    => $nama_perkiraan2,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis2,
            'jenis'        => $jenis,
            'kode'        => $kode,
           
        );

        // Insert kedua data untuk menjaga keseimbangan (jurnal berpasangan)
        $this->db->insert('cashflow_b', $data_kredit);
        $hasil = $this->db->insert('cashflow_b', $data_debit);

        return $hasil;
    }

	function edit_cashawpeng($data)
	{ 
		$id_lb = $this->input->post('id_lb');
		$kode = $this->input->post('kode');
		$koper_awpeng = $this->input->post('koper_awpeng');
		$naper_awpeng = $this->input->post('naper_awpeng');
		$koper_awpeng2 = $this->input->post('koper_awpeng2');
		$naper_awpeng2 = $this->input->post('naper_awpeng2');
		$keterangan = $this->input->post('keterangan');
		$saldo = $this->input->post('saldo');
		$kode_jenis = 'K';
		$kode_jenis2 = 'D';
		$jenis = $this->input->post('jenis');

		$data = array(
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $koper_awpeng,
			'nama_perkiraan'    => $naper_awpeng,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis,
			'jenis'        => $jenis,
			'kode'        => $kode,
		);

		$data2 = array(
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $koper_awpeng2,
			'nama_perkiraan'    => $naper_awpeng2,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis2,
			'jenis'        => $jenis,
			'kode'        => $kode
		);
		
		$hasil = $this->db->insert('cashflow_b', $data); $this->db->insert('cashflow_b', $data2);

		return $hasil;

	}
    // File: models/M_cashflow.php
// Di dalam file: application/models/M_cashflow.php

// UPDATE METHOD MODEL - Tambah kolom sub_sektor
public function get_summary_per_usaha_sebelum($id_lb)
{
    $business_unit_key = "
        CASE
            WHEN kode_perkiraan LIKE '4.1.%' THEN SUBSTRING_INDEX(kode_perkiraan, '.', -1)
            WHEN kode_perkiraan LIKE '5.%' THEN SUBSTRING_INDEX(SUBSTRING_INDEX(kode_perkiraan, '.', 2), '.', -1)
            ELSE kode_perkiraan
        END
    ";

    $this->db->select("
        MAX(CASE WHEN kode_perkiraan LIKE '4.1.%' THEN kode_perkiraan ELSE NULL END) AS sumber_pendapatan,
        MAX(CASE WHEN kode_perkiraan LIKE '4.1.%' THEN sektor ELSE NULL END) AS sektor_usaha,
        MAX(CASE WHEN kode_perkiraan LIKE '4.1.%' THEN sub_sektor ELSE NULL END) AS sub_sektor_usaha,
        SUM(CASE WHEN jenis = 'pendapatan' THEN saldo ELSE 0 END) as total_omset,
        SUM(CASE WHEN jenis = 'pengeluaran' THEN saldo ELSE 0 END) as total_pengeluaran
    ");
    $this->db->from('cashflow_b');
    $this->db->where('id_lb', $id_lb);

    // Filter transaksi yang relevan
    $this->db->group_start();
        $this->db->like('kode_perkiraan', '4.1.', 'after'); // Semua pendapatan
        $this->db->or_like('kode_perkiraan', '5.1.', 'after'); // Pengeluaran Usaha 1
        $this->db->or_like('kode_perkiraan', '5.2.', 'after'); // Pengeluaran Usaha 2
        $this->db->or_like('kode_perkiraan', '5.3.', 'after'); // Pengeluaran Usaha 3
    $this->db->group_end();
    
    // Kelompokkan berdasarkan kunci penghubung
    $this->db->group_by($business_unit_key);
    
    $this->db->having('total_omset > 0');
    $query = $this->db->get();
    
    return $query->result_array();
}


	//END CRUD dengan jquery Ajax
	
// yang perlu diganti start
    //CRUD dengan jquery Ajax cashflow setelah pendapatan
	// Fungsi ini tidak perlu diubah
    function get_kode_set($id_lb)
    {
        $cd = $this->db->query("SELECT MAX(kode) AS kd_max FROM cashflow_a WHERE id_lb='$id_lb' ");
        if ($cd->num_rows() > 0) {
            $data = $cd->row();
            $tmp = ((int)$data->kd_max) + 1;
        } else {
            $tmp = "1";
        }
        return $tmp;
    }

    // Fungsi ini tidak perlu diubah
    function cek_id_set($id_lb, $kode)
    {
        $query = array('id_lb' => $id_lb, 'kode' => $kode);
        return $this->db->get_where('cashflow_a', $query);
    }

    // Fungsi ini tidak perlu diubah, sudah benar hanya menampilkan satu sisi transaksi
    function cashsetpend_list($id_lb)
    {
        $hasil = $this->db->query("SELECT * FROM cashflow_a WHERE id_lb=$id_lb AND jenis='pendapatan' AND kode_jenis='K'");
        return $hasil->result();
    }

    function get_cashsetpend_by_kode($id_cf)
{
    // Menggunakan array untuk select agar lebih aman dan mudah dibaca
    $this->db->select([
        'kredit.id_cf', 
        'kredit.id_lb', 
        'kredit.kode', 
        'kredit.keterangan', 
        'kredit.saldo', 
        'kredit.sektor', 
        'kredit.sub_sektor',
        'kredit.kode_perkiraan',
        'kredit.nama_perkiraan', // <-- TAMBAHKAN INI
        'debit.kode_perkiraan AS kode_perkiraan2',
        'debit.nama_perkiraan AS nama_perkiraan2' // <-- TAMBAHKAN INI
    ]);

    $this->db->from('cashflow_a AS kredit');
    $this->db->join(
        'cashflow_a AS debit',
        'kredit.id_lb = debit.id_lb AND kredit.kode = debit.kode AND debit.kode_jenis = "D"',
        'left'
    );
    $this->db->where('kredit.id_cf', $id_cf);
    $this->db->where('kredit.kode_jenis', 'K');

    $query = $this->db->get();
    
    return $query->row_array(); 
}
    public function add_cashsetpend()
{
    $id_lb = $this->input->post('id_lb');
    $kode = $this->get_kode_set($id_lb);
    $pendapatan_dari = $this->input->post('kode_perkiraan_cp');
    
    // Variabel untuk menampung nilai sektor dan sub sektor
    $sektor = null;
    $sub_sektor = null;
    
    // Tentukan nilai variabel $sektor dan $sub_sektor berdasarkan jenis pendapatan
    if ($pendapatan_dari === '4.1.4') {
        // KASUS 1: Pendapatan Lain/Gaji
        $sektor = 12; // Sektor Gaji & Pendapatan Lain
        $sub_sektor = $this->input->post('asal_pendapatan');
    } else {
        // KASUS 2: Pendapatan Usaha (selain 4.1.4)
        // PERBAIKAN: Gunakan 'sektor' dan 'sub_sektor' sesuai nama input di form Anda
        $sektor = $this->input->post('sektor'); 
        $sub_sektor = $this->input->post('sub_sektor');
    } 

    // Data untuk sisi Kredit (Pendapatan)
    $data_kredit = [
        'id_lb'          => $id_lb,
        'kode_perkiraan' => $this->input->post('kode_perkiraan_cp'),
        'nama_perkiraan' => $this->input->post('nama_perkiraan_cp'),
        'keterangan'     => $this->input->post('keterangan'),
        'saldo'          => $this->input->post('saldo'), 
        'kode_jenis'     => 'K',
        'jenis'          => 'pendapatan',
        'kode'           => $kode,
        'sektor'         => $sektor,     // Gunakan variabel $sektor
        'sub_sektor'     => $sub_sektor  // Gunakan variabel $sub_sektor
    ];

    // Data untuk sisi Debit (Kas/Bank)
    $data_debit = [
        'id_lb'          => $id_lb,
        'kode_perkiraan' => $this->input->post('kode_perkiraan_cp2'),
        'nama_perkiraan' => $this->input->post('nama_perkiraan_cp2'),
        'keterangan'     => $this->input->post('keterangan'),
        'saldo'          => $this->input->post('saldo'), 
        'kode_jenis'     => 'D',
        'jenis'          => 'pendapatan',
        'kode'           => $kode,
        'sektor'         => $sektor,     // Gunakan variabel $sektor
        'sub_sektor'     => $sub_sektor  // Gunakan variabel $sub_sektor
    ];

    $this->db->insert('cashflow_a', $data_kredit);
    return $this->db->insert('cashflow_a', $data_debit);
}

    function edit_cashsetpend($data_from_controller)
{
    // Ambil semua data yang sudah disiapkan oleh controller
    $id_lb           = $data_from_controller['id_lb'];
    $kode            = $data_from_controller['kode'];
    $keterangan      = $data_from_controller['keterangan'];
    $saldo           = $data_from_controller['saldo'];
    $jenis           = $data_from_controller['jenis'];
    $sektor          = $data_from_controller['sektor'];
    $sub_sektor      = $data_from_controller['sub_sektor']; // BARU
    $kode_perkiraan  = $data_from_controller['kode_perkiraan'];
    $kode_perkiraan2 = $data_from_controller['kode_perkiraan2'];
    $nama_perkiraan  = $data_from_controller['nama_perkiraan'];
    $nama_perkiraan2 = $data_from_controller['nama_perkiraan2'];

    // Data untuk sisi Kredit
    $data_kredit = array(
        'id_lb'           => $id_lb,
        'kode_perkiraan'  => $kode_perkiraan,
        'nama_perkiraan'  => $nama_perkiraan,
        'keterangan'      => $keterangan,
        'saldo'           => $saldo,
        'kode_jenis'      => 'K',
        'jenis'           => $jenis,
        'kode'            => $kode,
        'sektor'          => $sektor,
        'sub_sektor'      => $sub_sektor // BARU
    );

    // Data untuk sisi Debit
    $data_debit = array(
        'id_lb'           => $id_lb,
        'kode_perkiraan'  => $kode_perkiraan2,
        'nama_perkiraan'  => $nama_perkiraan2,
        'keterangan'      => $keterangan,
        'saldo'           => $saldo,
        'kode_jenis'      => 'D',
        'jenis'           => $jenis,
        'kode'            => $kode,
        'sektor'          => $sektor,
        'sub_sektor'      => $sub_sektor // BARU
    );

    $this->db->insert('cashflow_a', $data_kredit);
    return $this->db->insert('cashflow_a', $data_debit);
}

    // Fungsi ini tidak perlu diubah
    function delete_cashsetpend($kode, $id_lb)
    {
        $hasil = $this->db->query("DELETE FROM cashflow_a WHERE id_lb='$id_lb' AND kode='$kode'");
        return $hasil;
    }
	//END CRUD dengan jquery Ajax
//yang perlu diganti end 

    //CRUD dengan jquery Ajax cashflow setelah pengeluaran
	// BARU: Fungsi untuk kalkulasi saldo di tabel cashflow_a
    function cashsetpeng_list($id_lb)
{
    // Query untuk mengambil semua data pengeluaran (hanya satu sisi, yaitu kredit 'K') 
    // untuk id_lb tertentu agar data tidak duplikat di tabel.
    $hasil = $this->db->query("SELECT * FROM cashflow_a WHERE id_lb=$id_lb AND jenis='pengeluaran' AND kode_jenis='K'");
    
    // Mengembalikan hasil sebagai array of objects
    return $hasil->result();
}
function get_saldo_by_perkiraan_a($id_lb, $kode_perkiraan)
{
    // Query ini menghitung (Total Saldo Debit) - (Total Saldo Kredit)
    $this->db->select("(SUM(CASE WHEN kode_jenis = 'D' THEN saldo ELSE 0 END) - SUM(CASE WHEN kode_jenis = 'K' THEN saldo ELSE 0 END)) as total_saldo");
    $this->db->from('cashflow_a'); // Target tabel cashflow_a
    $this->db->where('id_lb', $id_lb);
    $this->db->where('kode_perkiraan', $kode_perkiraan);
    $query = $this->db->get();
    
    // Mengembalikan satu baris hasil sebagai objek
    return $query->row();
}

// DIUBAH: Perbaiki fungsi get data untuk edit
function get_cashsetpeng_by_kode($id_cf)
{
    $hsl = $this->db->query("SELECT * FROM cashflow_a WHERE id_cf='$id_cf'");
    if ($hsl->num_rows() > 0) {
        $data = $hsl->row(); // Ambil satu baris data saja (row() bukan result())
        return (array)$data; // Kembalikan sebagai array
    }
    return null; // Kembalikan null jika tidak ada data
}



// DIUBAH: Pastikan fungsi add mengambil data dari POST
function add_cashsetpeng()
{
    $id_lb = $this->input->post('id_lb');
    $kode = $this->get_kode_set($id_lb);
    $kode_perkiraan = $this->input->post('kode_perkiraan_cpe');
    $kode_perkiraan2 = $this->input->post('kode_perkiraan_cpe2');
    $nama_perkiraan = $this->input->post('nama_perkiraan_cpe');
    $nama_perkiraan2 = $this->input->post('nama_perkiraan_cpe2');
    $keterangan = $this->input->post('keteranganp');
    $saldo = $this->input->post('saldop');
    $jenis = $this->input->post('jenisp');

    // Data Kredit
    $data_kredit = array(
        'id_lb'             => $id_lb,
        'kode_perkiraan'    => $kode_perkiraan,
        'nama_perkiraan'    => $nama_perkiraan,
        'keterangan'        => $keterangan,
        'saldo'             => $saldo,
        'kode_jenis'        => 'K',
        'jenis'             => $jenis,
        'kode'              => $kode,
        
    );
    // Data Debit
    $data_debit = array(
        'id_lb'             => $id_lb,
        'kode_perkiraan'    => $kode_perkiraan2,
        'nama_perkiraan'    => $nama_perkiraan2,
        'keterangan'        => $keterangan,
        'saldo'             => $saldo,
        'kode_jenis'        => 'D',
        'jenis'             => $jenis,
        'kode'              => $kode,
        
    );

    $this->db->insert('cashflow_a', $data_kredit);
    return $this->db->insert('cashflow_a', $data_debit);
}

// DIUBAH: Pastikan fungsi edit mengambil data dari POST di form edit
function edit_cashsetpeng() // Hapus parameter $data
{
    $id_lb = $this->input->post('id_lb');
    $kode = $this->input->post('kode_setpeng');
    $koper_setpeng = $this->input->post('koper_setpeng');
    $naper_setpeng = $this->input->post('naper_setpeng');
    $koper_setpeng2 = $this->input->post('koper_setpeng2');
    $naper_setpeng2 = $this->input->post('naper_setpeng2');
    $keterangan = $this->input->post('keterangan_setpeng');
    $saldo = $this->input->post('saldo_setpeng');
    $jenis = $this->input->post('jenis_setpeng');

    // Data Kredit (insert ulang)
    $data_kredit = array(
        'id_lb'          => $id_lb,
        'kode_perkiraan' => $koper_setpeng,
        'nama_perkiraan' => $naper_setpeng,
        'keterangan'     => $keterangan,
        'saldo'          => $saldo,
        'kode_jenis'     => 'K',
        'jenis'          => $jenis,
        'kode'           => $kode,
    );
    // Data Debit (insert ulang)
    $data_debit = array(
        'id_lb'          => $id_lb,
        'kode_perkiraan' => $koper_setpeng2,
        'nama_perkiraan' => $naper_setpeng2,
        'keterangan'     => $keterangan,
        'saldo'          => $saldo,
        'kode_jenis'     => 'D',
        'jenis'          => $jenis,
        'kode'           => $kode
    );
    
    $this->db->insert('cashflow_a', $data_kredit);
    return $this->db->insert('cashflow_a', $data_debit);
}

// Fungsi Hapus
function delete_cashsetpeng($kode, $id_lb)
{
    return $this->db->query("DELETE FROM cashflow_a WHERE id_lb='$id_lb' AND kode='$kode'");
}
	//END CRUD dengan jquery Ajax	

    //CRUD dengan jquery Ajax cashflow awal hutang
	function cashsethut_list($id_lb)
	{
		$hasil = $this->db->query("SELECT * FROM cashflow_a WHERE id_lb=$id_lb AND jenis='hutang' AND kode_jenis='K'");
		return $hasil->result();
	}
	
	function add_cashsethut($data)
	{
		$id_cf = $this->input->post('id_cf');
		$id_lb = $this->input->post('id_lb');
        $kode = $this->get_kode_set($id_lb);
        $kode_perkiraan = $this->input->post('kode_perkiraan_hutang');
        $kode_perkiraan2 = $this->input->post('kode_perkiraan_hutang2');
        $nama_perkiraan = $this->input->post('nama_perkiraan_hutang');
        $nama_perkiraan2 = $this->input->post('nama_perkiraan_hutang2');
        $keterangan = $this->input->post('keterangan_hutang');
        $saldo = $this->input->post('saldo_hutang');
        $kode_jenis = 'K';
        $kode_jenis2 = 'D';
        $jenis = $this->input->post('jenis_hutang');

		$data = array(
			'id_cf'         => $id_cf,
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $kode_perkiraan,
			'nama_perkiraan'    => $nama_perkiraan,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis,
			'jenis'        => $jenis,
			'kode'        => $kode
		);

		$data2 = array(
			'id_cf'         => $id_cf,
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $kode_perkiraan2,
			'nama_perkiraan'    => $nama_perkiraan2,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis2,
			'jenis'        => $jenis,
			'kode'        => $kode
		);

		$hasil = $this->db->insert('cashflow_a', $data); $this->db->insert('cashflow_a', $data2);
		return $hasil;
	}

	function edit_cashsethut($data)
	{ 
		$id_lb = $this->input->post('id_lb');
		$kode = $this->input->post('kode');
		$koper_sethut = $this->input->post('koper_sethut');
		$naper_sethut = $this->input->post('naper_sethut');
		$koper_sethut2 = $this->input->post('koper_sethut2');
		$naper_sethut2 = $this->input->post('naper_sethut2');
		$keterangan = $this->input->post('keterangan');
		$saldo = $this->input->post('saldo');
		$kode_jenis = 'K';
		$kode_jenis2 = 'D';
		$jenis = $this->input->post('jenis');

		$data = array(
			'id_lb'         	=> $id_lb,
			'kode_perkiraan'    => $koper_sethut,
			'nama_perkiraan'    => $naper_sethut,
			'keterangan'        => $keterangan,
			'saldo'        		=> $saldo,
			'kode_jenis'        => $kode_jenis,
			'jenis'        		=> $jenis,
			'kode'        		=> $kode,
		);

		$data2 = array(
			'id_lb'         	=> $id_lb,
			'kode_perkiraan'    => $koper_sethut2,
			'nama_perkiraan'    => $naper_sethut2,
			'keterangan'        => $keterangan,
			'saldo'        		=> $saldo,
			'kode_jenis'        => $kode_jenis2,
			'jenis'        		=> $jenis,
			'kode'        		=> $kode
		);
		
		$hasil = $this->db->insert('cashflow_a', $data); $this->db->insert('cashflow_a', $data2);

		return $hasil;

	}
    // models/M_cashflow.php

public function get_summary_per_usaha($id_lb)
{
    // Kunci untuk menghubungkan unit usaha (misal: Pendapatan 4.1.1 dengan Pengeluaran 5.1.x)
    $business_unit_key = "
        CASE
            WHEN kode_perkiraan LIKE '4.1.%' THEN SUBSTRING_INDEX(kode_perkiraan, '.', -1)
            WHEN kode_perkiraan LIKE '5.%' THEN SUBSTRING_INDEX(SUBSTRING_INDEX(kode_perkiraan, '.', 2), '.', -1)
            ELSE kode_perkiraan
        END
    ";

    $this->db->select("
        -- Ambil data referensi dari baris pendapatan dalam satu grup
        MAX(CASE WHEN kode_perkiraan LIKE '4.1.%' THEN kode_perkiraan ELSE NULL END) AS sumber_pendapatan,
        MAX(CASE WHEN kode_perkiraan LIKE '4.1.%' THEN sektor ELSE NULL END) AS sektor_usaha,
        MAX(CASE WHEN kode_perkiraan LIKE '4.1.%' THEN sub_sektor ELSE NULL END) AS sub_sektor_usaha, -- Ditambahkan

        -- Akumulasi saldo berdasarkan jenis transaksi
        SUM(CASE WHEN jenis = 'pendapatan' THEN saldo ELSE 0 END) as total_omset,
        SUM(CASE WHEN jenis = 'pengeluaran' THEN saldo ELSE 0 END) as total_pengeluaran
    ");
    $this->db->from('cashflow_a'); // <-- Diubah ke tabel cashflow_a
    $this->db->where('id_lb', $id_lb);

    // Filter hanya untuk transaksi pendapatan dan pengeluaran usaha yang relevan
    $this->db->group_start();
        $this->db->like('kode_perkiraan', '4.1.', 'after');      // Semua pendapatan usaha
        $this->db->or_like('kode_perkiraan', '5.1.', 'after');   // Semua pengeluaran Usaha 1
        $this->db->or_like('kode_perkiraan', '5.2.', 'after');   // Semua pengeluaran Usaha 2
        $this->db->or_like('kode_perkiraan', '5.3.', 'after');   // Semua pengeluaran Usaha 3
    $this->db->group_end();
    
    // Kelompokkan data berdasarkan kunci unit usaha
    $this->db->group_by($business_unit_key);
    
    // Hanya tampilkan grup yang memiliki omset/pendapatan
    $this->db->having('total_omset > 0');
    $query = $this->db->get();
    
    return $query->result_array();
}
	//END CRUD dengan jquery Ajax 

    //CRUD dengan jquery Ajax cashflow lain pendapatan
	function get_kode_lain($id_lb)
    {
        $cd = $this->db->query("SELECT MAX(kode) AS kd_max FROM cashflow_lain WHERE id_lb='$id_lb' ");
        if ($cd->num_rows() > 0) {
            $data = $cd->row();
            $tmp = ((int)$data->kd_max) + 1;
            
        } else {
            $tmp = "1";
        }
        return $tmp;
    }
	
	function cek_id_lain($id_lb,$kode)
    {
		$query = array('id_lb' => $id_lb,'kode' => $kode);
        return $this->db->get_where('cashflow_lain', $query);
    }

	function cashpendlain_list($id_lb)
	{
		$hasil = $this->db->query("SELECT * FROM cashflow_lain WHERE id_lb=$id_lb AND jenis='pendapatan' AND kode_jenis='K'");
		return $hasil->result();
	}

	function get_cashpendlain_by_kode($id_cf)
	{
		$hsl = $this->db->query("SELECT * FROM cashflow_lain WHERE id_cf='$id_cf'");
		if ($hsl->num_rows() > 0) {
			foreach ($hsl->result() as $data) {
				$hasil = array(
					'id_cf' => $data->id_cf,
					'id_lb' => $data->id_lb,
					'kode' => $data->kode,
					'kode_perkiraan' => $data->kode_perkiraan,
					'nama_perkiraan' => $data->nama_perkiraan,
					'keterangan' => $data->keterangan,
					'saldo' => $data->saldo,
				);
			}
		}
		return $hasil;
	}
	
	function add_cashpendlain($data)
	{
		$id_cf = $this->input->post('id_cf');
		$id_lb = $this->input->post('id_lb');
        $kode = $this->get_kode_lain($id_lb);
		$kode_perkiraan = $this->input->post('kode_perkiraan_pendlain');
		$kode_perkiraan2 = $this->input->post('kode_perkiraan_pendlain2');
		$nama_perkiraan = $this->input->post('nama_perkiraan_pendlain');
		$nama_perkiraan2 = $this->input->post('nama_perkiraan_pendlain2');
		$keterangan = $this->input->post('keterangan_pendapatanlain');
		$saldo = $this->input->post('saldo_pendapatanlain');
		$kode_jenis = 'K';
		$kode_jenis2 = 'D';
		$jenis = $this->input->post('jenis_pendapatanlain');

		$data = array(
			'id_cf'         => $id_cf,
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $kode_perkiraan,
			'nama_perkiraan'    => $nama_perkiraan,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis,
			'jenis'        => $jenis,
			'kode'        => $kode
		);

		$data2 = array(
			'id_cf'         => $id_cf,
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $kode_perkiraan2,
			'nama_perkiraan'    => $nama_perkiraan2,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis2,
			'jenis'        => $jenis,
			'kode'        => $kode
		);

		$hasil = $this->db->insert('cashflow_lain', $data); $this->db->insert('cashflow_lain', $data2);
		
		return $hasil;
	}

	function edit_cashpendlain($data)
	{ 
		$id_lb = $this->input->post('id_lb');
		$kode = $this->input->post('kode');
		$koper_pendlain = $this->input->post('koper_pendlain');
		$naper_pendlain = $this->input->post('naper_pendlain');
		$koper_pendlain2 = $this->input->post('koper_pendlain2');
		$naper_pendlain2 = $this->input->post('naper_pendlain2');
		$keterangan = $this->input->post('keterangan');
		$saldo = $this->input->post('saldo');
		$kode_jenis = 'K';
		$kode_jenis2 = 'D';
		$jenis = $this->input->post('jenis');

		$data = array(
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $koper_pendlain,
			'nama_perkiraan'    => $naper_pendlain,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis,
			'jenis'        => $jenis,
			'kode'        => $kode,
		);

		$data2 = array(
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $koper_pendlain2,
			'nama_perkiraan'    => $naper_pendlain2,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis2,
			'jenis'        => $jenis,
			'kode'        => $kode
		);
		
		$hasil = $this->db->insert('cashflow_lain', $data); $this->db->insert('cashflow_lain', $data2);

		return $hasil;

	}

	function delete_cashpendlain($kode,$id_lb)
	{
		$hasil = $this->db->query("DELETE FROM cashflow_lain WHERE id_lb='$id_lb' AND kode='$kode'");
		return $hasil;
	}
	//END CRUD dengan jquery Ajax
	
    //CRUD dengan jquery Ajax cashflow lain pengeluaran
	function cashpenglain_list($id_lb)
	{
		$hasil = $this->db->query("SELECT * FROM cashflow_lain WHERE id_lb=$id_lb AND jenis='pengeluaran' AND kode_jenis='K'");
		return $hasil->result();
	}
	
	function add_cashpenglain($data)
	{
		$id_cf = $this->input->post('id_cf');
		$id_lb = $this->input->post('id_lb');
        $kode = $this->get_kode_lain($id_lb);
		$kode_perkiraan = $this->input->post('kode_perkiraan_penglain');
		$kode_perkiraan2 = $this->input->post('kode_perkiraan_penglain2');
		$nama_perkiraan = $this->input->post('nama_perkiraan_penglain');
		$nama_perkiraan2 = $this->input->post('nama_perkiraan_penglain2');
		$keterangan = $this->input->post('keterangan_pengeluaranlain');
		$saldo = $this->input->post('saldo_pengeluaranlain');
		$kode_jenis = 'K';
		$kode_jenis2 = 'D';
		$jenis = $this->input->post('jenis_pengeluaranlain');

		$data = array(
			'id_cf'         => $id_cf,
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $kode_perkiraan,
			'nama_perkiraan'    => $nama_perkiraan,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis,
			'jenis'        => $jenis,
			'kode'        => $kode
		);

		$data2 = array(
			'id_cf'         => $id_cf,
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $kode_perkiraan2,
			'nama_perkiraan'    => $nama_perkiraan2,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis2,
			'jenis'        => $jenis,
			'kode'        => $kode
		);

		$hasil = $this->db->insert('cashflow_lain', $data); $this->db->insert('cashflow_lain', $data2);

		return $hasil;
	}

	function edit_cashpenglain($data)
	{ 
		$id_lb = $this->input->post('id_lb');
		$kode = $this->input->post('kode');
		$koper_penglain = $this->input->post('koper_penglain');
		$naper_penglain = $this->input->post('naper_penglain');
		$koper_penglain2 = $this->input->post('koper_penglain2');
		$naper_penglain2 = $this->input->post('naper_penglain2');
		$keterangan = $this->input->post('keterangan');
		$saldo = $this->input->post('saldo');
		$kode_jenis = 'K';
		$kode_jenis2 = 'D';
		$jenis = $this->input->post('jenis');

		$data = array(
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $koper_penglain,
			'nama_perkiraan'    => $naper_penglain,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis,
			'jenis'        => $jenis,
			'kode'        => $kode,
		);

		$data2 = array(
			'id_lb'         => $id_lb,
			'kode_perkiraan'    => $koper_penglain2,
			'nama_perkiraan'    => $naper_penglain2,
			'keterangan'        => $keterangan,
			'saldo'        => $saldo,
			'kode_jenis'        => $kode_jenis2,
			'jenis'        => $jenis,
			'kode'        => $kode
		);
		
		$hasil = $this->db->insert('cashflow_lain', $data); $this->db->insert('cashflow_lain', $data2);

		return $hasil;

	}
	//END CRUD dengan jquery Ajax
	







    public function insert($data)
    {
        $insert = $this->db->insert_batch('cashflow', $data);
        if ($insert) {
            return true;
        }
    }

    function cari($id)
    {
        $query = $this->db->get_where('perkiraan', array('kode_perkiraan' => $id));
        return $query;
    }

    function get_kode2($id_lb)
    {
        $cd = $this->db->query("SELECT MAX(kode) AS kd_max FROM cashflow_a WHERE id_lb='$id_lb' ");
        if ($cd->num_rows() > 0) {
            foreach ($cd->result() as $k) {
                $tmp = ((int)$k->kd_max) + 1;
            }
        } else {
            $tmp = "1";
        }
        return $tmp;
    }

    public function add_data($data)
    {
        $id_cf = $this->input->post('id_cf');
        $id_lb = $this->input->post('id_lb');
        $kode = $this->get_kode2($id_lb);
        $kode_perkiraan = $this->input->post('kode_perkiraan_cp');
        $kode_perkiraan2 = $this->input->post('kode_perkiraan_cp2');
        $nama_perkiraan = $this->input->post('nama_perkiraan_cp');
        $nama_perkiraan2 = $this->input->post('nama_perkiraan_cp2');
        $keterangan = $this->input->post('keterangan');
        $saldo = $this->input->post('saldo');
        $kode_jenis = 'K';
        $kode_jenis2 = 'D';
        $jenis = $this->input->post('jenis');

        $data = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan,
            'nama_perkiraan'    => $nama_perkiraan,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis,
            'jenis'        => $jenis,
            'kode'        => $kode
        );

        $data2 = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan2,
            'nama_perkiraan'    => $nama_perkiraan2,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis2,
            'jenis'        => $jenis,
            'kode'        => $kode
        );

        $this->db->insert('cashflow_a', $data);
        $this->db->insert('cashflow_a', $data2);
    }
    
    public function edit_data($data)
    {
        $id_cf = $this->input->post('id_cfcp');
        $id_lb = $this->input->post('id_lbcp');
        $kode = $this->input->post('kodecp');
        $kode_perkiraan = $this->input->post('kode_perkiraan_cp');
        $kode_perkiraan2 = $this->input->post('kode_perkiraan_cp2');
        $nama_perkiraan = $this->input->post('nama_perkiraan_cp');
        $nama_perkiraan2 = $this->input->post('nama_perkiraan_cp2');
        $keterangan = $this->input->post('keterangancp');
        $saldo = $this->input->post('saldocp');
        $kode_jenis = 'K';
        $kode_jenis2 = 'D';
        $jenis = $this->input->post('jeniscp');

        $data = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan,
            'nama_perkiraan'    => $nama_perkiraan,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis,
            'jenis'        => $jenis,
            'kode'        => $kode
        );

        $data2 = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan2,
            'nama_perkiraan'    => $nama_perkiraan2,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis2,
            'jenis'        => $jenis,
            'kode'        => $kode
        );

        $this->db->insert('cashflow_a', $data);
        $this->db->insert('cashflow_a', $data2);
        redirect('test/edit?id_lb='.$id_lb);
    }
        
    function hapusCashflowsPendapatan($kode, $id_lb)
    {
        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_a');
        redirect('test/edit?id_lb=' . $id_lb);
    }

    public function add_data_hutang($data)
    {
        $id_cf = $this->input->post('id_cf');
        $id_lb = $this->input->post('id_lb');
        $kode_perkiraan = $this->input->post('kode_perkiraan');
        $kode_perkiraan2 = $this->input->post('kode_perkiraan2');
        $nama_perkiraan = $this->input->post('nama_perkiraan');
        $nama_perkiraan2 = $this->input->post('nama_perkiraan2');
        $keterangan = $this->input->post('keterangan');
        $saldo = $this->input->post('saldo');
        $kode_jenis = 'K';
        $kode_jenis2 = 'D';
        $jenis = $this->input->post('jenis');

        $data = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan,
            'nama_perkiraan'    => $nama_perkiraan,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis,
            'jenis'        => $jenis,
        );

        $data2 = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan2,
            'nama_perkiraan'    => $nama_perkiraan2,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis2,
            'jenis'        => $jenis,
        );

        $this->db->insert('cashflow_a', $data);
        $this->db->insert('cashflow_a', $data2);
    }

    public function add_data2($data)
    {
        $id_cf = $this->input->post('id_cf');
        $id_lb = $this->input->post('id_lb');
        $kode = $this->get_kode2($id_lb);
        $kode_perkiraan = $this->input->post('kode_perkiraan_cpe');
        $kode_perkiraan2 = $this->input->post('kode_perkiraan_cpe2');
        $nama_perkiraan = $this->input->post('nama_perkiraan_cpe');
        $nama_perkiraan2 = $this->input->post('nama_perkiraan_cpe2');
        $keterangan = $this->input->post('keteranganp');
        $saldo = $this->input->post('saldop');
        $kode_jenis = 'K';
        $kode_jenis2 = 'D';
        $jenis = $this->input->post('jenisp');

        $data = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan,
            'nama_perkiraan'    => $nama_perkiraan,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis,
            'jenis'        => $jenis,
            'kode'        => $kode
        );

        $data2 = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan2,
            'nama_perkiraan'    => $nama_perkiraan2,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis2,
            'jenis'        => $jenis,
            'kode'        => $kode
        );

        $this->db->insert('cashflow_a', $data);
        $this->db->insert('cashflow_a', $data2);
    }
        
    public function edit_datap($data)
    {
        $id_cf = $this->input->post('id_cfcpe');
        $id_lb = $this->input->post('id_lbcpe');
        $kode = $this->input->post('kodecpe');
        $kode_perkiraan = $this->input->post('kode_perkiraan_cpe');
        $kode_perkiraan2 = $this->input->post('kode_perkiraan_cpe2');
        $nama_perkiraan = $this->input->post('nama_perkiraan_cpe');
        $nama_perkiraan2 = $this->input->post('nama_perkiraan_cpe2');
        $keterangan = $this->input->post('keterangancpe');
        $saldo = $this->input->post('saldocpe');
        $kode_jenis = 'K';
        $kode_jenis2 = 'D';
        $jenis = $this->input->post('jeniscpe');

        $data = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan,
            'nama_perkiraan'    => $nama_perkiraan,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis,
            'jenis'        => $jenis,
            'kode'        => $kode
        );

        $data2 = array(
            'id_cf'         => $id_cf,
            'id_lb'         => $id_lb,
            'kode_perkiraan'    => $kode_perkiraan2,
            'nama_perkiraan'    => $nama_perkiraan2,
            'keterangan'        => $keterangan,
            'saldo'        => $saldo,
            'kode_jenis'        => $kode_jenis2,
            'jenis'        => $jenis,
            'kode'        => $kode
        );

        $this->db->insert('cashflow_a', $data);
        $this->db->insert('cashflow_a', $data2);
        redirect('test/edit?id_lb='.$id_lb);
    }
            
    function hapusCashflowsPengeluaran($kode, $id_lb)
    {
        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('kode' => $kode));
        $this->db->delete('cashflow_a');
        redirect('test/edit?id_lb=' . $id_lb);
    }

	
/*
    public function add_data($data)
    {
        $id_lb            = $_POST['id_lb'];
        $no            = $_POST['no'];
        $keterangan        = $_POST['keterangan'];
        $pemasukan     = $_POST['pemasukan'];
        $pengeluaran              = $_POST['pengeluaran'];
        $saldo          = $_POST['saldo'];

        $total = count($keterangan);

        for ($i = 0; $i < $total; $i++) {
            $data[] = array(

                'id_lb'            => $id_lb[$i],
                'no'            => $no[$i],
                'keterangan'        => $keterangan[$i],
                'pemasukan'    => $pemasukan[$i],
                'pengeluaran'            => $pengeluaran[$i],
                'saldo'        => $saldo[$i]
            );
            $this->db->insert('cashflow_b', $data[$i]);
        }
        redirect('cashflow/templateword?id_lb=' . $id_lb[0]);
    }
*/
	
}