<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DataPerorangan extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_dataperorangan');
		$this->load->helper('url');
		$this->load->library(array('session'));
	}

	public function index()
	{
		$data['title'] = 'Latar Belakang';
		$data['user'] = $this->db->get_where('user', ['email' =>
		$this->session->userdata('email')])->row_array();
		$user = $this->session->userdata('email');
		$data['query'] = $this->m_dataperorangan->show_data_perorangan($user);

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('templates/topbar', $data);
		$this->load->view('data_perorangan/data_perorangan', $data);
		$this->load->view('templates/footer');
	}
	        
	function edit_data_perorangan(){
		$id_daper = $this->input->get('id');
		$data = $this->m_dataperorangan->edit_data_perorangan($id_daper);
		echo json_encode($data);
	}

	public function add_data_perorangan()
	{
		$id_daper = $this->input->post('id_daper');
		$this->m_dataperorangan->add_data_perorangan($id_daper);
	}
}
