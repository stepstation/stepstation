<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_gambar_model extends CI_Model
{
    private $_table = 'produk_gambar';

    public function get_by_produk_id($id)
    {
        $this->db->where('produk_id', $id);
        $this->db->order_by('is_utama', 'DESC');
        $this->db->order_by('id_gambar', 'ASC');
        return $this->db->get($this->_table)->result_array();
    }

    public function get_by_id($id)
    {
        $this->db->where('id_gambar', $id);
        return $this->db->get($this->_table)->row_array();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function jadikan_utama($id_gambar, $id_produk)
    {
        $this->db->set('is_utama', 'id_gambar = ' . (int) $id_gambar, FALSE);
        $this->db->where('produk_id', $id_produk);
        return $this->db->update($this->_table);
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_gambar', $id);
        return $this->db->update($this->_table, $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_gambar', $id);
        return $this->db->delete($this->_table);
    }
}
