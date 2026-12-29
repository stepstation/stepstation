<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_produk_model extends CI_Model
{
    private $_table = 'pesanan_produk';

    public function get_by_pesanan($pesanan_id)
    {
        $this->db->select('pesanan_produk.*, produk_gambar.nama_gambar');
        $this->db->select('pesanan_produk.harga * pesanan_produk.jumlah AS subtotal', FALSE);
        $this->db->from($this->_table);
        $this->db->join('produk_gambar', 'produk_gambar.produk_id = pesanan_produk.produk_id AND produk_gambar.is_utama = 1', 'left');
        $this->db->where('pesanan_produk.pesanan_id', $pesanan_id);
        $this->db->order_by('pesanan_produk.id_pesanan_produk', 'ASC');
        return $this->db->get()->result_array();
    }

    public function hitung_total($pesanan_id)
    {
        return array_sum(array_column($this->get_by_pesanan($pesanan_id), 'subtotal'));
    }

    public function tambah($data)
    {
        return $this->db->insert($this->_table, $data);
    }
}
