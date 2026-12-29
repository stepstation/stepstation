<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_produk_model extends CI_Model
{
    private $_table = 'keranjang_produk';

    public function get_by_pelanggan($pelanggan_id)
    {
        $this->db->select('keranjang_produk.*, produk.nama, produk.harga, produk.stok, produk_gambar.nama_gambar');
        $this->db->select('produk.harga * keranjang_produk.jumlah AS subtotal', FALSE);
        $this->db->from($this->_table);
        $this->db->join('keranjang', 'keranjang.id_keranjang = keranjang_produk.keranjang_id');
        $this->db->join('produk', 'produk.id_produk = keranjang_produk.produk_id');
        $this->db->join('produk_gambar', 'produk_gambar.produk_id = produk.id_produk AND produk_gambar.is_utama = 1', 'left');
        $this->db->where('keranjang.pelanggan_id', $pelanggan_id);
        $this->db->order_by('keranjang_produk.id_keranjang_produk', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_milik_pelanggan($id_keranjang_produk, $pelanggan_id)
    {
        $this->db->select('keranjang_produk.*, produk.nama, produk.stok');
        $this->db->from($this->_table);
        $this->db->join('keranjang', 'keranjang.id_keranjang = keranjang_produk.keranjang_id');
        $this->db->join('produk', 'produk.id_produk = keranjang_produk.produk_id');
        $this->db->where('keranjang_produk.id_keranjang_produk', $id_keranjang_produk);
        $this->db->where('keranjang.pelanggan_id', $pelanggan_id);
        return $this->db->get()->row_array();
    }

    public function get_by_produk_keranjang($keranjang_id, $produk_id)
    {
        $this->db->where('keranjang_id', $keranjang_id);
        $this->db->where('produk_id', $produk_id);
        return $this->db->get($this->_table)->row_array();
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_keranjang_produk', $id);
        return $this->db->update($this->_table, $data);
    }

    public function hapus($id)
    {
        $this->db->where('id_keranjang_produk', $id);
        return $this->db->delete($this->_table);
    }

    public function hapus_by_keranjang($keranjang_id)
    {
        $this->db->where('keranjang_id', $keranjang_id);
        return $this->db->delete($this->_table);
    }
}
