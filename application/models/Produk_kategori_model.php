<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_kategori_model extends CI_Model
{
    private $_table = 'kategori';

    public function get_all()
    {
        $this->db->order_by('id_kategori', 'ASC');
        return $this->db->get($this->_table)->result_array();
    }

    public function get_by_id($id)
    {
        $this->db->where('id_kategori', $id);
        return $this->db->get($this->_table)->row_array();
    }

    public function nama_dipakai($nama, $kecuali_id = 0)
    {
        $this->db->where('nama', $nama);
        $this->db->where('id_kategori !=', $kecuali_id);
        return $this->db->count_all_results($this->_table) > 0;
    }

    public function jumlah_produk($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->count_all_results('produk');
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_kategori', $id);
        return $this->db->update($this->_table, $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_kategori', $id);
        return $this->db->delete($this->_table);
    }
}
