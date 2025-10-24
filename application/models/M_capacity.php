<?php

class M_capacity extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('session'));
    }

    public function insert($data)
    {
        $insert = $this->db->insert_batch('capacity', $data);
        if ($insert) {
            return true;
        }
    }
    
    //CRUD dengan jquery Ajax
    function capa_list($id_lb)
    {
        $hasil = $this->db->query("SELECT * FROM capacity WHERE id_lb=$id_lb");
        return $hasil->result();
    }

    // GANTI FUNGSI LAMA ANDA DENGAN YANG INI
function get_capa_by_kode($id_cap)
{
    // 1. Ambil data utama dari tabel 'capacity'
    $hsl = $this->db->query("SELECT * FROM capacity WHERE id_cap='$id_cap'");
    
    // Inisialisasi variabel hasil
    $hasil = null; 

    if ($hsl->num_rows() > 0) {
        // Karena hanya ada satu baris, kita tidak perlu foreach, cukup ambil baris pertama
        $data = $hsl->row(); 

        // 2. Membangun array hasil seperti kode asli Anda
        $hasil = array(
            'id_cap' => $data->id_cap,
            'id_lb' => $data->id_lb,
            'nama_usaha' => $data->nama_usaha,
            'sektor' => $data->sektor,
            'bidang' => $data->bidang,
            'alamat_usaha' => $data->alamat_usaha,
            'status_usaha' => $data->status_usaha,
            'tlp_usaha' => $data->tlp_usaha,
            'tgl_mulai' => $data->tgl_mulai,
            'tgl_nasabah' => $data->tgl_nasabah,
            'akta' => $data->akta,
            'tgl_akta' => $data->tgl_akta,
            'npwp' => $data->npwp,
            'tgl_npwp' => $data->tgl_npwp,
            'usaha_skrg' => $data->usaha_skrg,
            'alokasi1' => $data->alokasi1,
            'alokasi2' => $data->alokasi2,
            'alokasi3' => $data->alokasi3,
            'dana1' => $data->dana1,
            'dana2' => $data->dana2,
            'dana3' => $data->dana3,
            'total' => $data->total,
            'usaha_realisasi' => $data->usaha_realisasi
        );

        // --- BAGIAN BARU: Mengambil dan menyisipkan data SLIK ---
        // 3. Ambil data SLIK yang terkait dari tabel 'tbl_slik'
        $id_lb = $data->id_lb; // Dapatkan id_lb dari data capacity
        $slik_hsl = $this->db->query("SELECT * FROM tbl_slik WHERE id_lb='$id_lb'");
        
        // 4. Sisipkan data slik ke dalam array hasil sebagai 'detail_slik'
        $hasil['detail_slik'] = $slik_hsl->result_array();
        // --- AKHIR BAGIAN BARU ---
    }
    
    return $hasil;
}

    public function update_capa($id_cap, $nama_usaha, $sektor, $bidang, $alamat_usaha, $status_usaha, $tlp_usaha, $tgl_mulai, $tgl_nasabah, $akta, $tgl_akta, $npwp, $tgl_npwp, $usaha_skrg, $alokasi1, $alokasi2, $alokasi3, $dana1, $dana2, $dana3, $total, $usaha_realisasi)
    {
        $hasil = $this->db->query("UPDATE capacity SET nama_usaha='$nama_usaha',sektor='$sektor',bidang='$bidang',
                                                    alamat_usaha='$alamat_usaha',status_usaha='$status_usaha',tlp_usaha='$tlp_usaha',
                                                    tgl_mulai='$tgl_mulai',tgl_nasabah='$tgl_nasabah',akta='$akta',
                                                    tgl_akta='$tgl_akta',npwp='$npwp',tgl_npwp='$tgl_npwp',
                                                    usaha_skrg='$usaha_skrg',alokasi1='$alokasi1',alokasi2='$alokasi2', 
                                                    alokasi3='$alokasi3',dana1='$dana1',dana2='$dana2', 
                                                    dana3='$dana3',total='$total',usaha_realisasi='$usaha_realisasi' 
                                                    WHERE id_cap='$id_cap'");
        return $hasil;
    }

    // GANTI FUNGSI delete_capa() LAMA ANDA DENGAN YANG INI
function delete_capa($id_cap)
{
    // Memulai transaction agar proses aman
    $this->db->trans_start();

    // Langkah 1: Ambil id_lb dari tabel capacity sebelum datanya dihapus
    $query_get_id_lb = $this->db->query("SELECT id_lb FROM capacity WHERE id_cap='$id_cap'");
    $row = $query_get_id_lb->row();

    // Cek apakah data ditemukan dan id_lb ada
    if (isset($row)) {
        $id_lb = $row->id_lb;

        // Langkah 2: Hapus data di tbl_slik yang berelasi dengan id_lb tersebut
        $this->db->query("DELETE FROM tbl_slik WHERE id_lb='$id_lb'");
    }

    // Langkah 3: Hapus data di tabel capacity (ini adalah kode asli Anda)
    $hasil = $this->db->query("DELETE FROM capacity WHERE id_cap='$id_cap'");

    // Selesaikan transaction
    $this->db->trans_complete();

    // Cek apakah transaksi berhasil atau gagal
    if ($this->db->trans_status() === FALSE) {
        return false; // Mengindikasikan proses gagal
    } else {
        return $hasil; // Mengembalikan hasil query delete terakhir jika sukses
    }
}
    //END CRUD dengan jquery Ajax

    function cek_id($id_cap)
	{
		$query = array('id_cap' => $id_cap);
		return $this->db->get_where('capacity', $query);
	}

    public function tampil_data()
    {
        return $this->db->query("SELECT * FROM capacity ORDER BY id_cap DESC LIMIT 1");
    }

    // GANTI FUNGSI add_data() ANDA DENGAN YANG INI
public function add_data($data)
{
    // --- BARIS BARU: Memulai transaction untuk keamanan data ---
    $this->db->trans_start();

    // --- KODE ASLI ANDA ---
    $id_lb           = $this->input->post('id_lb');
    $nama_usaha      = $this->input->post('nama_usaha');
    $sektor          = $this->input->post('sektor');
    $bidang          = $this->input->post('bidang');
    $status_usaha    = $this->input->post('status_usaha');
    $alamat_usaha    = $this->input->post('alamat_usaha');
    $tlp_usaha       = $this->input->post('tlp_usaha');
    $tgl_mulai       = $this->input->post('tgl_mulai');
    $tgl_nasabah     = $this->input->post('tgl_nasabah');
    $akta            = $this->input->post('akta');
    $tgl_akta        = $this->input->post('tgl_akta');
    $npwp            = $this->input->post('npwp');
    $tgl_npwp        = $this->input->post('tgl_npwp');
    $usaha_skrg      = $this->input->post('usaha_skrg');
    $alokasi1        = $this->input->post('alokasi1');
    $alokasi2        = $this->input->post('alokasi2');
    $alokasi3        = $this->input->post('alokasi3');
    $dana1           = $this->input->post('dana1') ? preg_replace("/[^0-9]/", "", $this->input->post('dana1')) : 0;
    $dana2           = $this->input->post('dana2') ? preg_replace("/[^0-9]/", "", $this->input->post('dana2')) : 0;
    $dana3           = $this->input->post('dana3') ? preg_replace("/[^0-9]/", "", $this->input->post('dana3')) : 0;
    $total           = $dana1 + $dana2 + $dana3;
    $usaha_realisasi = $this->input->post('usaha_realisasi');

    $data = array(
        'id_lb'           => $id_lb,
        'nama_usaha'      => $nama_usaha,
        'sektor'          => $sektor,
        'bidang'          => $bidang,
        'status_usaha'    => $status_usaha,
        'alamat_usaha'    => $alamat_usaha,
        'tlp_usaha'       => $tlp_usaha,
        'tgl_mulai'       => $tgl_mulai,
        'tgl_nasabah'     => $tgl_nasabah,
        'akta'            => $akta,
        'tgl_akta'        => $tgl_akta,
        'npwp'            => $npwp,
        'tgl_npwp'        => $tgl_npwp,
        'usaha_skrg'      => $usaha_skrg,
        'alokasi1'        => $alokasi1,
        'alokasi2'        => $alokasi2,
        'alokasi3'        => $alokasi3,
        'dana1'           => $dana1,
        'dana2'           => $dana2,
        'dana3'           => $dana3,
        'total'           => $total,
        'usaha_realisasi' => $usaha_realisasi,
    );
    $this->db->insert('capacity', $data);
    // --- AKHIR KODE ASLI ANDA ---

    // --- BAGIAN BARU: Logika untuk menyimpan data SLIK ---
    $slik_post = $this->input->post('slik');
    $data_slik_batch = array();
    
    if (!empty($slik_post['bank'])) {
        for ($i = 0; $i < count($slik_post['bank']); $i++) {
            if (!empty($slik_post['bank'][$i])) {
                $data_slik_batch[] = array(
                    'id_lb'      => $id_lb, // Menggunakan $id_lb dari atas
                    'bank'       => $slik_post['bank'][$i],
                    'plafond'    => $slik_post['plafond'][$i] ? preg_replace("/[^0-9]/", "", $slik_post['plafond'][$i]) : 0,
                    'saldo'      => $slik_post['saldo'][$i] ? preg_replace("/[^0-9]/", "", $slik_post['saldo'][$i]) : 0,
                    'bunga'      => $slik_post['bunga'][$i],
                    'angsuran'   => $slik_post['angsuran'][$i] ? preg_replace("/[^0-9]/", "", $slik_post['angsuran'][$i]) : 0,
                    'keterangan' => $slik_post['keterangan'][$i]
                );
            }
        }
    }
    
    if (!empty($data_slik_batch)) {
        $this->db->insert_batch('tbl_slik', $data_slik_batch);
    }
    // --- AKHIR BAGIAN BARU ---

    // --- BARIS BARU: Menyelesaikan transaction ---
    $this->db->trans_complete();

    /*redirect('capacity?id_lb=' . $id_lb);
    redirect('capacity/templateword?id_lb=' . $id_lb);*/
}
    // GANTI FUNGSI edit_data() LAMA ANDA DENGAN YANG INI
// GANTI KESELURUHAN FUNGSI edit_data() DI MODEL ANDA DENGAN INI
public function edit_data($data) // Parameter $data dari controller tetap ada
{
    // --- Memulai transaction ---
    $this->db->trans_start();

    // --- Mengambil semua data dari form (pola asli Anda) ---
    $id_cap          = $this->input->post('id_cap');
    $id_lb           = $this->input->post('id_lb');
    $nama_usaha      = $this->input->post('nama_usaha');
    $sektor          = $this->input->post('sektor');
    $bidang          = $this->input->post('bidang');
    $status_usaha    = $this->input->post('status_usaha');
    $alamat_usaha    = $this->input->post('alamat_usaha');
    $tlp_usaha       = $this->input->post('tlp_usaha');
    $tgl_mulai       = $this->input->post('tgl_mulai');
    $tgl_nasabah     = $this->input->post('tgl_nasabah');
    $akta            = $this->input->post('akta');
    $tgl_akta        = $this->input->post('tgl_akta');
    $npwp            = $this->input->post('npwp');
    $tgl_npwp        = $this->input->post('tgl_npwp');
    $usaha_skrg      = $this->input->post('usaha_skrg');
    $alokasi1        = $this->input->post('alokasi1');
    $alokasi2        = $this->input->post('alokasi2');
    $alokasi3        = $this->input->post('alokasi3');
    $dana1           = $this->input->post('dana1') ? preg_replace("/[^0-9]/", "", $this->input->post('dana1')) : 0;
    $dana2           = $this->input->post('dana2') ? preg_replace("/[^0-9]/", "", $this->input->post('dana2')) : 0;
    $dana3           = $this->input->post('dana3') ? preg_replace("/[^0-9]/", "", $this->input->post('dana3')) : 0;
    $total           = $dana1 + $dana2 + $dana3;
    $usaha_realisasi = $this->input->post('usaha_realisasi');
    
    // --- Mempersiapkan data untuk update (pola asli Anda) ---
    $kondisi = array('id_cap' => $id_cap );
    $data_update = array(
        'id_lb'           => $id_lb,
        'nama_usaha'      => $nama_usaha,
        'sektor'          => $sektor,
        'bidang'          => $bidang,
        'status_usaha'    => $status_usaha,
        'alamat_usaha'    => $alamat_usaha,
        'tlp_usaha'       => $tlp_usaha,
        'tgl_mulai'       => $tgl_mulai,
        'tgl_nasabah'     => $tgl_nasabah,
        'akta'            => $akta,
        'tgl_akta'        => $tgl_akta,
        'npwp'            => $npwp,
        'tgl_npwp'        => $tgl_npwp,
        'usaha_skrg'      => $usaha_skrg,
        'alokasi1'        => $alokasi1,
        'alokasi2'        => $alokasi2,
        'alokasi3'        => $alokasi3,
        'dana1'           => $dana1,
        'dana2'           => $dana2,
        'dana3'           => $dana3,
        'total'           => $total,
        'usaha_realisasi' => $usaha_realisasi,
    );
    // --- Melakukan update ke tabel capacity (pola asli Anda) ---
    $this->db->update('capacity', $data_update, $kondisi);

    // --- Logika untuk memperbarui data SLIK (Delete-Insert) ---
    $this->db->where('id_lb', $id_lb);
    $this->db->delete('tbl_slik');

    $slik_post = $this->input->post('slik');
    $data_slik_batch = array();
    
    if (!empty($slik_post['bank'])) {
        for ($i = 0; $i < count($slik_post['bank']); $i++) {
            if (!empty($slik_post['bank'][$i])) {
                $data_slik_batch[] = array(
                    'id_lb'      => $id_lb,
                    'bank'       => $slik_post['bank'][$i],
                    'plafond'    => $slik_post['plafond'][$i] ? preg_replace("/[^0-9]/", "", $slik_post['plafond'][$i]) : 0,
                    'saldo'      => $slik_post['saldo'][$i] ? preg_replace("/[^0-9]/", "", $slik_post['saldo'][$i]) : 0,
                    'bunga'      => $slik_post['bunga'][$i],
                    'angsuran'   => $slik_post['angsuran'][$i] ? preg_replace("/[^0-9]/", "", $slik_post['angsuran'][$i]) : 0,
                    'keterangan' => $slik_post['keterangan'][$i]
                );
            }
        }
    }
    
    if (!empty($data_slik_batch)) {
        $this->db->insert_batch('tbl_slik', $data_slik_batch);
    }
    
    // --- Menyelesaikan transaction dan mengembalikan status ---
    $this->db->trans_complete();
    return $this->db->trans_status();
}
}
