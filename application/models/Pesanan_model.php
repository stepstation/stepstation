<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
    private $_table = 'pesanan';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('keranjang_produk_model');
    }

    private function _pilih_lengkap()
    {
        $this->db->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.email');
        $this->db->select('pembayaran.status AS status_bayar, pembayaran.tanggal_bayar, pembayaran.bukti_bayar');
        $this->db->select('pengiriman.id_pengiriman, pengiriman.tanggal_kirim, pengiriman.ekspedisi, pengiriman.no_resi');
        $this->db->from($this->_table);
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan = pesanan.pelanggan_id');
        $this->db->join('pembayaran', 'pembayaran.pesanan_id = pesanan.id_pesanan');
        $this->db->join('pengiriman', 'pengiriman.pesanan_id = pesanan.id_pesanan', 'left');
    }

    public function get_all()
    {
        $this->_pilih_lengkap();
        $this->db->order_by('pesanan.id_pesanan', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        $this->_pilih_lengkap();
        $this->db->where('pesanan.id_pesanan', $id);
        return $this->db->get()->row_array();
    }

    public function get_by_pelanggan($pelanggan_id)
    {
        $this->_pilih_lengkap();
        $this->db->where('pesanan.pelanggan_id', $pelanggan_id);
        $this->db->order_by('pesanan.id_pesanan', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_milik_pelanggan($id, $pelanggan_id)
    {
        $this->_pilih_lengkap();
        $this->db->where('pesanan.id_pesanan', $id);
        $this->db->where('pesanan.pelanggan_id', $pelanggan_id);
        return $this->db->get()->row_array();
    }

    public function jumlah()
    {
        return $this->db->count_all($this->_table);
    }

    public function buat_dari_keranjang($pelanggan_id, $penerima)
    {
        $this->db->trans_begin();

        $list_item = $this->keranjang_produk_model->get_by_pelanggan($pelanggan_id);

        $pesanan = $penerima;
        $pesanan['pelanggan_id'] = $pelanggan_id;
        $pesanan['tanggal_pesanan'] = date('Y-m-d H:i:s');
        $pesanan['total_pesanan'] = array_sum(array_column($list_item, 'subtotal'));
        $this->db->insert($this->_table, $pesanan);
        $id_pesanan = $this->db->insert_id();

        foreach ($list_item as $item) {
            if (!$this->produk_model->kurangi_stok($item['produk_id'], $item['jumlah'])) {
                $this->db->trans_rollback();
                return FALSE;
            }
            $this->pesanan_produk_model->tambah([
                'pesanan_id' => $id_pesanan,
                'produk_id' => $item['produk_id'],
                'nama_produk' => $item['nama'],
                'harga' => $item['harga'],
                'jumlah' => $item['jumlah']
            ]);
        }

        $this->db->insert('pembayaran', ['pesanan_id' => $id_pesanan]);

        if ($list_item) {
            $this->keranjang_produk_model->hapus_by_keranjang($list_item[0]['keranjang_id']);
        }

        if (!$list_item || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->trans_commit();
        return $id_pesanan;
    }
}
