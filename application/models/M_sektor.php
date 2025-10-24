<?php
// BUAT FILE BARU: application/models/M_sektor.php

defined('BASEPATH') OR exit('No direct script access allowed');

class M_sektor extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all_sektor() {
    $this->db->select('*');
    $this->db->from('sektor_usaha');
    $this->db->order_by('nama_sektor', 'ASC');
    $query = $this->db->get();
    return $query->result();
}

    // Fungsi untuk mengambil sub sektor berdasarkan sektor_id
    public function get_sub_sektor_by_sektor($sektor_id) {
        $this->db->select('*');
        $this->db->from('sub_sektor_usaha');
        $this->db->where('sektor_id', $sektor_id);
        $this->db->order_by('nama_sub_sektor', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    // Fungsi untuk mengambil margin range berdasarkan sub sektor ID
    public function get_margin_range($sub_sektor_id) {
        $this->db->select('margin_min, margin_max, range_omzet, risiko');
        $this->db->from('sub_sektor_usaha');
        $this->db->where('id', $sub_sektor_id);
        $query = $this->db->get();
        return $query->row();
    }
}
?>