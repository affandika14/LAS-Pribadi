<?php

class M_dataperorangan extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library(array('session'));
	}
	
	function show_data_perorangan($user){
		
		$hasil = $this->db->query("SELECT * FROM data_perorangan WHERE data_perorangan.user='$user'");
		return $hasil;
	}

	function edit_data_perorangan($id_daper){
		
		$hasil = $this->db->query("SELECT * FROM data_perorangan WHERE data_perorangan.id_daper='$id_daper'");
		
		if($hasil->num_rows()>0){
			foreach ($hasil->result() as $data) {
				$hasil=array(
					'id_daper' => $data->id_daper,
					'nama' => $data->nama,
					'alamat' => $data->alamat,
					'no_hp' => $data->no_hp,
					'keterangan' => $data->keterangan,
					'kantor_kas' => $data->kantor_kas,		
					);
			}
		}
		return $hasil;
	}
	public function add_data($data)
	{
		$cif_bank			= $this->input->post('cif_bank');
		$tgl_analisa		= $this->input->post('tgl_analisa');
		$tgl_permohonan     = $this->input->post('tgl_permohonan');
		$plafon      		= $this->input->post('plafon');
		$jangka_waktu      	= $this->input->post('jangka_waktu');
		$sifat_kredit      	= $this->input->post('sifat_kredit');
		$suku_bunga      	= $this->input->post('suku_bunga');

		$data = array(

			'cif_bank'	    	=> $cif_bank,
			'tgl_analisa'	    => $tgl_analisa,
			'tgl_permohonan'	=> $tgl_permohonan,
			'plafon'	    	=> $plafon,
			'jangka_waktu'	    => $jangka_waktu,
			'sifat_kredit'	    => $sifat_kredit,
			'suku_bunga'	    => $suku_bunga,
		);
		$this->db->insert('data_perorangan', $data);
		redirect('dataperorangan');
	}

}
