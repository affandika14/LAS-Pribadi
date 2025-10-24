<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_restrukturisasi extends CI_Model
{
    public function simpan_data($data)
    {
        $this->db->insert('tbl_restrukturisasi', $data);
    }
}