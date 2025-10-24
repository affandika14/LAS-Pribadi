<?php

class M_collateral extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('session'));
    }
    
	//CRUD dengan jquery Ajax colta
	function colta_list($id_lb)
	{
		$hasil = $this->db->query("SELECT * FROM collateral_tanah WHERE id_lb=$id_lb");
		return $hasil->result();
	}

	function get_colta_by_kode($id_col2)
	{
		$hsl = $this->db->query("SELECT * FROM collateral_tanah WHERE id_col2='$id_col2'");
		if ($hsl->num_rows() > 0) {
			foreach ($hsl->result() as $data) {
				$hasil = array(
					'id_col2' => $data->id_col2,
					'id_lb' => $data->id_lb,
					'jenis' => $data->jenis,
					'nama' => $data->nama,
					'alamat' => $data->alamat,
					'no_shm' => $data->no_shm,
					'lokasi' => $data->lokasi,
					'tgl_ukur' => $data->tgl_ukur,
					'no_ukur' => $data->no_ukur,
					'milik' => $data->milik,
					'fisik_jaminan' => $data->fisik_jaminan,
					'luas_t' => $data->luas_t,
					'luas_b' => $data->luas_b,
					'harga_t' => $data->harga_t,
					'harga_b' => $data->harga_b,
					'harga_t2' => $data->harga_t2,
					'harga_b2' => $data->harga_b2,
					'ht' => $data->ht,
					'taksasi' => $data->taksasi,
					'usulan' => $data->usulan,
					//verifikasi
					'nm11' => $data->nm11,
                    'nm22' => $data->nm22,
                    'nm33' => $data->nm33,
                    'al11' => $data->al11,
                    'al22' => $data->al22,
                    'al33' => $data->al33,
                    'hp11' => $data->hp11,
                    'hp22' => $data->hp22,
                    'hp33' => $data->hp33,
					'keterangan00' => $data->keterangan00,
					'keterangan11' => $data->keterangan11,
					'keterangan22' => $data->keterangan22,
					//KJJP
						'nm_kjjp1'=> $data->nm_kjjp1,
						'nm_kjjp2'=> $data->nm_kjjp2,
						'nm_kjjp3'=> $data-> nm_kjjp3,
						'nm_agunan1'=> $data-> nm_agunan1,
						'nm_agunan2'=> $data-> nm_agunan2,
						'nm_agunan3'=> $data-> nm_agunan3,
						'nm_npasar1'=> $data-> nm_npasar1,
						'nm_npasar2'=> $data-> nm_npasar2,
						'nm_npasar3'=> $data-> nm_npasar3,
						'nm_nliquid1'=> $data-> nm_nliquid1,
						'nm_nliquid2'=> $data-> nm_nliquid2,
						'nm_nliquid3'=> $data-> nm_nliquid3
				);
			}
		}
		return $hasil;
	}

	public function update_colta($id_col2, $jenis, $nama, $alamat, $no_shm, $lokasi, $tgl_ukur, $no_ukur, $milik, $fisik_jaminan, $luas_t, $luas_b, $harga_t, $harga_b, $harga_t2, $harga_b2, $ht, $taksasi, $usulan, $nm11, $nm22, $nm33, $al11, $al22, $al33, $hp11, $hp22, $hp33, $keterangan00, $keterangan11, $keterangan22, $nm_kjjp1, $nm_kjjp2, $nm_kjjp3, $nm_agunan1, $nm_agunan2, $nm_agunan3, $nm_npasar1, $nm_npasar2, $nm_npasar3, $nm_nliquid1, $nm_nliquid2, $nm_nliquid3)
	{
		$hasil = $this->db->query("UPDATE collateral_tanah SET jenis='$jenis',nama='$nama',alamat='$alamat',
                                                    no_shm='$no_shm',lokasi='$lokasi',tgl_ukur='$tgl_ukur',
                                                    no_ukur='$no_ukur',milik='$milik',fisik_jaminan='$fisik_jaminan',
                                                    luas_t='$luas_t',luas_b='$luas_b',harga_t='$harga_t',
                                                    harga_b='$harga_b',harga_t2='$harga_t2',harga_b2='$harga_b2', 
                                                    ht='$ht',taksasi='$taksasi',usulan='$usulan', 
													nm11='$nm11',nm22='$nm22',nm33='$nm33',
                                                        al11='$al11',al22='$al22',al33='$al33',
                                                        hp11='$hp11',hp22='$hp22',hp33='$hp33', 
														keterangan00='$keterangan00' ,keterangan11='$keterangan11' ,keterangan22='$keterangan22',
														nm_kjjp1='$nm_kjjp1', 
														nm_kjjp2='$nm_kjjp2', 
														nm_kjjp3='$nm_kjjp3',
														nm_agunan1='$nm_agunan1', 
														nm_agunan2='$nm_agunan2', 
														nm_agunan3='$nm_agunan3',
														nm_npasar1='$nm_npasar1', 
														nm_npasar2='$nm_npasar2', 
														nm_npasar3='$nm_npasar3',
														nm_nliquid1='$nm_nliquid1', 
														nm_nliquid2='$nm_nliquid2', 
														nm_nliquid3='$nm_nliquid3'

                                                    WHERE id_col2='$id_col2'");
		return $hasil;
	}

	function delete_colta($id_col2)
	{
		$hasil = $this->db->query("DELETE FROM collateral_tanah WHERE id_col2='$id_col2'");
		return $hasil;
	}
	//END CRUD dengan jquery Ajax
	
	//CRUD dengan jquery Ajax colken
	function colken_list($id_lb)
	{
		$hasil = $this->db->query("SELECT * FROM collateral WHERE id_lb=$id_lb");
		return $hasil->result();
	}

	function get_colken_by_kode($id_col)
	{
		$hsl = $this->db->query("SELECT * FROM collateral WHERE id_col='$id_col'");
		if ($hsl->num_rows() > 0) {
			foreach ($hsl->result() as $data) {
				$hasil = array(
					'id_col' => $data->id_col,
					'id_lb' => $data->id_lb,
					'roda' => $data->roda,
					'nopol' => $data->nopol,
					'nama_stnk' => $data->nama_stnk,
					'alamat' => $data->alamat,
					'type' => $data->type,
					'jenis' => $data->jenis,
					'tahun' => $data->tahun,
					'milik' => $data->milik,
					'warna' => $data->warna,
					'silinder' => $data->silinder,
					'no_rangka' => $data->no_rangka,
					'no_mesin' => $data->no_mesin,
					'no_bpkb' => $data->no_bpkb,
					'taksiran' => $data->taksiran,
					'persentase' => $data->persentase,
					'nl' => $data->nl,
					'usulan' => $data->usulan
				);
			}
		}
		return $hasil;
	}

	public function update_colken($id_col, $roda, $nopol, $nama_stnk, $alamat, $type, $jenis, $tahun, $warna, $silinder, $no_rangka, $no_mesin, $no_bpkb, $milik,$persentase, $taksiran, $nl, $usulan)
	{
		$hasil = $this->db->query("UPDATE collateral SET roda='$roda', nopol='$nopol',
                                                    nama_stnk='$nama_stnk', alamat='$alamat', `type`='$type', jenis='$jenis',
                                                    tahun='$tahun', warna='$warna',
                                                    silinder='$silinder', no_rangka='$no_rangka', no_mesin='$no_mesin',
                                                    no_bpkb='$no_bpkb', milik='$milik', persentase='$persentase', taksiran='$taksiran', nl='$nl', usulan='$usulan'
                                                    WHERE id_col='$id_col'");
		return $hasil;
	}

	function delete_colken($id_col)
	{
		$hasil = $this->db->query("DELETE FROM collateral WHERE id_col='$id_col'");
		return $hasil;
	}
	//END CRUD dengan jquery Ajax

    public function insert($data)
    {
        $insert = $this->db->insert_batch('collateral', $data);
        if ($insert) {
            return true;
        }
    }

    public function tampil_data($id_lb)
    {
        return $this->db->query("SELECT * FROM collateral WHERE id_lb='$id_lb'");
    }

    public function tampil_data2($id_lb)
    {
        return $this->db->query("SELECT * FROM collateral_tanah WHERE id_lb='$id_lb'");
    }

    function cek_id($id_col)
    {
        $query = array('id_col' => $id_col);
        return $this->db->get_where('collateral', $query);
    }

    function cek_id2($id_col2)
    {
        $query = array('id_col2' => $id_col2);
        return $this->db->get_where('collateral_tanah', $query);
    }

    public function add_data($data)
    {
        $id_lb          = $this->input->post('id_lb');
        $roda          = $this->input->post('roda');
        $nopol     = $this->input->post('nopol');
        $nama_stnk         = $this->input->post('nama_stnk');
        $alamat         = $this->input->post('alamat');
        $type   = $this->input->post('type');
        $jenis   = $this->input->post('jenis');
        $tahun      = $this->input->post('tahun');
        $warna      = $this->input->post('warna');
        $silinder    = $this->input->post('silinder');
        $no_rangka           = $this->input->post('no_rangka');
        $no_mesin       = $this->input->post('no_mesin');
        $no_bpkb           = $this->input->post('no_bpkb');
        $milik       = $this->input->post('milik');
        $taksiran     = $this->input->post('taksiran');
        $nl     = $this->input->post('nl');
        $usulan     = $this->input->post('usulan');
		

        $data = array(
            'id_lb'         => $id_lb,
            'roda'         => $roda,
            'nopol'    => $nopol,
            'nama_stnk'        => $nama_stnk,
            'alamat'        => $alamat,
            'type'  => $type,
            'jenis'  => $jenis,
            'tahun'     => $tahun,
            'warna'     => $warna,
            'silinder'   => $silinder,
            'no_rangka'          => $no_rangka,
            'no_mesin'      => $no_mesin,
            'no_bpkb'          => $no_bpkb,
            'milik'      => $milik,
            'taksiran'    => $taksiran,
            'nl'    => $nl,
            'usulan'    => $usulan,
			
        );
        $this->db->insert('collateral', $data);
    }

    public function edit_data($data)
    {
        $id_col          = $this->input->post('id_col');
        $id_lb          = $this->input->post('id_lb');
        $roda          = $this->input->post('roda');
        $nopol     = $this->input->post('nopol');
        $nama_stnk         = $this->input->post('nama_stnk');
        $alamat         = $this->input->post('alamat');
        $type   = $this->input->post('type');
        $jenis   = $this->input->post('jenis_collk');
        $tahun      = $this->input->post('tahun');
        $warna      = $this->input->post('warna');
        $silinder    = $this->input->post('silinder');
        $no_rangka           = $this->input->post('no_rangka');
        $no_mesin       = $this->input->post('no_mesin');
        $no_bpkb           = $this->input->post('no_bpkb');
        $milik       = $this->input->post('milik_collk');
        $taksiran     = $this->input->post('taksiran');
        $nl     = $this->input->post('nl');
        $usulan     = $this->input->post('usulan');
		

        $kondisi = array('id_col' => $id_col);

        $data = array(
            'roda'         => $roda,
            'nopol'    => $nopol,
            'nama_stnk'        => $nama_stnk,
            'alamat'        => $alamat,
            'type'  => $type,
            'jenis'  => $jenis,
            'tahun'     => $tahun,
            'warna'     => $warna,
            'silinder'   => $silinder,
            'no_rangka'          => $no_rangka,
            'no_mesin'      => $no_mesin,
            'no_bpkb'          => $no_bpkb,
            'milik'      => $milik,
            'taksiran'    => $taksiran,
            'nl'    => $nl,
            'usulan'    => $usulan,
        );
        $this->db->update('collateral', $data, $kondisi);
        redirect('test/edit?id_lb=' . $id_lb);
    }
                
    function hapus($idt, $id_lb)
    {
        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('id_col' => $idt));
        $this->db->delete('collateral');
        redirect('test/edit?id_lb=' . $id_lb);
    }

    public function add_data2($data)
    {
        $id_lb          = $this->input->post('id_lb');
        $jenis     = $this->input->post('jenis');
        $nama         = $this->input->post('nama');
        $alamat         = $this->input->post('alamat');
        $no_shm   = $this->input->post('no_shm');
        $lokasi      = $this->input->post('lokasi');
        $tgl_ukur      = $this->input->post('tgl_ukur');
        $no_ukur    = $this->input->post('no_ukur');
        $milik       = $this->input->post('milik');
        $fisik_jaminan           = $this->input->post('fisik_jaminan');
        $luas_t           = $this->input->post('luas_t');
        $luas_b           = $this->input->post('luas_b');
        $harga_t           = $this->input->post('harga_t');
        $harga_b           = $this->input->post('harga_b');
        $harga_t2           = $this->input->post('harga_t2');
        $harga_b2           = $this->input->post('harga_b2');
        $ht           = $this->input->post('ht');
        $taksasi           = $this->input->post('taksasi');
        $usulan     = $this->input->post('usulan');
		//verifikasi
		$nm11           = $this->input->post('nm11');
        $nm22           = $this->input->post('nm22');
        $nm33           = $this->input->post('nm33');
        $al11        = $this->input->post('al11');
        $al22        = $this->input->post('al22');
        $al33        = $this->input->post('al33');
        $hp11        = $this->input->post('hp11');
        $hp22        = $this->input->post('hp22');
        $hp33        = $this->input->post('hp33');
		$keterangan00        = $this->input->post('keterangan00');
		$keterangan11        = $this->input->post('keterangan11');
		$keterangan22       = $this->input->post('keterangan22');
		//KJJP
		$nm_kjjp1 = $this->input->post('nm_kjjp1');
		$nm_kjjp2 = $this->input->post('nm_kjjp2');
		$nm_kjjp3 = $this->input->post('nm_kjjp3');
		$nm_agunan1 = $this->input->post('nm_agunan1');
		$nm_agunan2 = $this->input->post('nm_agunan2');
		$nm_agunan3 = $this->input->post('nm_agunan3');
		$nm_npasar1 = $this->input->post('nm_npasar1');
		$nm_npasar2 = $this->input->post('nm_npasar2');
		$nm_npasar3 = $this->input->post('nm_npasar3');
		$nm_nliquid1 = $this->input->post('nm_nliquid1');
		$nm_nliquid2 = $this->input->post('nm_nliquid2');
		$nm_nliquid3 = $this->input->post('nm_nliquid3');

        $data = array(
            'id_lb'         => $id_lb,
            'jenis'    => $jenis,
            'nama'        => $nama,
            'alamat'        => $alamat,
            'no_shm'  => $no_shm,
            'lokasi'     => $lokasi,
            'tgl_ukur'     => $tgl_ukur,
            'no_ukur'   => $no_ukur,
            'milik'      => $milik,
            'fisik_jaminan'          => $fisik_jaminan,
            'luas_t'          => $luas_t,
            'luas_b'          => $luas_b,
            'harga_t'          => $harga_t,
            'harga_b'          => $harga_b,
            'harga_t2'          => $harga_t2,
            'harga_b2'          => $harga_b2,
            'ht'          => $ht,
            'taksasi'    => $taksasi,
            'usulan'    => $usulan,
			//verifikasi
			'nm11'                => ucwords($nm11),
            'nm22'                => ucwords($nm22),
            'nm33'                => ucwords($nm33),
            'al11'                => $al11,
            'al22'                => $al22,
            'al33'                => $al33,
            'hp11'                => $hp11,
            'hp22'                => $hp22,
            'hp33'                => $hp33,
			'keterangan00'         => $keterangan00,
			'keterangan11'         => $keterangan11,
			'keterangan22'         => $keterangan22,
			//KJJP
			'nm_kjjp1' => $nm_kjjp1,
			'nm_kjjp2' => $nm_kjjp2,
			'nm_kjjp3' => $nm_kjjp3,
			'nm_agunan1' => $nm_agunan1,
			'nm_agunan2' => $nm_agunan2,
			'nm_agunan3' => $nm_agunan3,
			'nm_npasar1' => $nm_npasar1,
			'nm_npasar2' => $nm_npasar2,
			'nm_npasar3' => $nm_npasar3,
			'nm_nliquid1' => $nm_nliquid1,
			'nm_nliquid2' => $nm_nliquid2,
			'nm_nliquid3' => $nm_nliquid3


        );
        $this->db->insert('collateral_tanah', $data);
    }

    public function edit_data2($data)
    {
        $id_col2          = $this->input->post('id_col2');
        $id_lb          = $this->input->post('id_lb');
        $jenis     = $this->input->post('jenis_collt');
        $nama         = $this->input->post('nama');
        $alamat         = $this->input->post('alamat_collt');
        $no_shm   = $this->input->post('no_shm');
        $lokasi      = $this->input->post('lokasi');
        $tgl_ukur      = $this->input->post('tgl_ukur');
        $no_ukur    = $this->input->post('no_ukur');
        $milik       = $this->input->post('milik_collt');
        $fisik_jaminan           = $this->input->post('fisik_jaminan');
        $luas_t           = $this->input->post('luas_t');
        $luas_b           = $this->input->post('luas_b');
        $harga_t           = $this->input->post('harga_t');
        $harga_b           = $this->input->post('harga_b');
        $harga_t2           = $this->input->post('harga_t2');
        $harga_b2           = $this->input->post('harga_b2');
        $ht           = $this->input->post('ht');
        $taksasi           = $this->input->post('taksasi');
        $usulan     = $this->input->post('usulan_collt');
		//verifikasi
		$nm11           = $this->input->post('nm11');
        $nm22           = $this->input->post('nm22');
        $nm33           = $this->input->post('nm33');
        $al11        = $this->input->post('al11');
        $al22        = $this->input->post('al22');
        $al33        = $this->input->post('al33');
        $hp11        = $this->input->post('hp11');
        $hp22        = $this->input->post('hp22');
        $hp33        = $this->input->post('hp33');
		$keterangan00        = $this->input->post('keterangan00');
		$keterangan11        = $this->input->post('keterangan11');
		$keterangan22       = $this->input->post('keterangan22');
		//KJJP
		$nm_kjjp1 = $this->input->post('nm_kjjp1');
		$nm_kjjp2 = $this->input->post('nm_kjjp2');
		$nm_kjjp3 = $this->input->post('nm_kjjp3');
		$nm_agunan1 = $this->input->post('nm_agunan1');
		$nm_agunan2 = $this->input->post('nm_agunan2');
		$nm_agunan3 = $this->input->post('nm_agunan3');
		$nm_npasar1 = $this->input->post('nm_npasar1');
		$nm_npasar2 = $this->input->post('nm_npasar2');
		$nm_npasar3 = $this->input->post('nm_npasar3');
		$nm_nliquid1 = $this->input->post('nm_nliquid1');
		$nm_nliquid2 = $this->input->post('nm_nliquid2');
		$nm_nliquid3 = $this->input->post('nm_nliquid3');


        $kondisi = array('id_col2' => $id_col2);

        $data = array(
            'jenis'    => $jenis,
            'nama'        => $nama,
            'alamat'        => $alamat,
            'no_shm'  => $no_shm,
            'lokasi'     => $lokasi,
            'tgl_ukur'     => $tgl_ukur,
            'no_ukur'   => $no_ukur,
            'milik'      => $milik,
            'fisik_jaminan'          => $fisik_jaminan,
            'luas_t'          => $luas_t,
            'luas_b'          => $luas_b,
            'harga_t'          => $harga_t,
            'harga_b'          => $harga_b,
            'harga_t2'          => $harga_t2,
            'harga_b2'          => $harga_b2,
            'ht'          => $ht,
            'taksasi'    => $taksasi,
            'usulan'    => $usulan,
			//verifikasi
			'nm11'                => ucwords($nm11),
            'nm22'                => ucwords($nm22),
            'nm33'                => ucwords($nm33),
            'al11'                => $al11,
            'al22'                => $al22,
            'al33'                => $al33,
            'hp11'                => $hp11,
            'hp22'                => $hp22,
            'hp33'                => $hp33,
			'keterangan00'         => $keterangan00,
			'keterangan11'         => $keterangan11,
			'keterangan22'         => $keterangan22,
			//KJJP
			'nm_kjjp1' => $nm_kjjp1,
			'nm_kjjp2' => $nm_kjjp2,
			'nm_kjjp3' => $nm_kjjp3,
			'nm_agunan1' => $nm_agunan1,
			'nm_agunan2' => $nm_agunan2,
			'nm_agunan3' => $nm_agunan3,
			'nm_npasar1' => $nm_npasar1,
			'nm_npasar2' => $nm_npasar2,
			'nm_npasar3' => $nm_npasar3,
			'nm_nliquid1' => $nm_nliquid1,
			'nm_nliquid2' => $nm_nliquid2,
			'nm_nliquid3' => $nm_nliquid3	
        );
        $this->db->update('collateral_tanah', $data, $kondisi);
        redirect('test/edit?id_lb=' . $id_lb);
    }
            
    function hapus2($idt, $id_lb)
    {
        $this->db->where(array('id_lb' => $id_lb));
        $this->db->where(array('id_col2' => $idt));
        $this->db->delete('collateral_tanah');
        redirect('test/edit?id_lb=' . $id_lb);
    }

    public function add_data_real($data)
    {
        $id_lb          = $this->input->post('id_lb');
        $roda          = $this->input->post('roda');
        $nopol     = $this->input->post('nopol');
        $nama_stnk         = $this->input->post('nama_stnk');
        $alamat         = $this->input->post('alamat');
        $type   = $this->input->post('type');
        $jenis   = $this->input->post('jenis');
        $tahun      = $this->input->post('tahun');
        $warna      = $this->input->post('warna');
        $silinder    = $this->input->post('silinder');
        $no_rangka           = $this->input->post('no_rangka');
        $no_mesin       = $this->input->post('no_mesin');
        $no_bpkb           = $this->input->post('no_bpkb');
        $milik       = $this->input->post('milik');
        $taksiran     = $this->input->post('taksiran');
        $nl     = $this->input->post('nl');
        $kondisi     = $this->input->post('kondisi');

        $data = array(
            'id_lb'         => $id_lb,
            'roda'         => $roda,
            'nopol'    => $nopol,
            'nama_stnk'        => $nama_stnk,
            'alamat'        => $alamat,
            'type'  => $type,
            'jenis'  => $jenis,
            'tahun'     => $tahun,
            'warna'     => $warna,
            'silinder'   => $silinder,
            'no_rangka'          => $no_rangka,
            'no_mesin'      => $no_mesin,
            'no_bpkb'          => $no_bpkb,
            'milik'      => $milik,
            'taksiran'    => $taksiran,
            'nl'    => $nl,
            'kondisi'    => $kondisi
        );
        $this->db->insert('collateral', $data);
        redirect('collateral/templateword?id_lb=' . $id_lb);
    }
}
