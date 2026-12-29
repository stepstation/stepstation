<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_model extends CI_Model
{
    private $_table = 'keranjang';

    public function get_by_pelanggan($pelanggan_id)
    {
        $this->db->where('pelanggan_id', $pelanggan_id);
        return $this->db->get($this->_table)->row_array();
    }

    public function buat($pelanggan_id)
    {
        $this->db->insert($this->_table, ['pelanggan_id' => $pelanggan_id]);
        return $this->db->insert_id();
    }
}
