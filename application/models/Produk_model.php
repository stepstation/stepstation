<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    private $_table = 'produk';

    private function _pilih_lengkap()
    {
        $this->db->select('produk.*, kategori.nama AS nama_kategori, produk_gambar.nama_gambar');
        $this->db->from($this->_table);
        $this->db->join('kategori', 'kategori.id_kategori = produk.kategori_id');
        $this->db->join('produk_gambar', 'produk_gambar.produk_id = produk.id_produk AND produk_gambar.is_utama = 1', 'left');
    }

    public function get_all()
    {
        $this->_pilih_lengkap();
        $this->db->order_by('produk.id_produk', 'ASC');
        return $this->db->get()->result_array();
    }

    public function cari($filter)
    {
        $this->_pilih_lengkap();

        if ($filter['q'] !== '') {
            $this->db->like('produk.nama', $filter['q']);
        }
        if ($filter['kategori'] !== '') {
            $this->db->where('produk.kategori_id', $filter['kategori']);
        }
        if ($filter['harga_min'] !== '') {
            $this->db->where('produk.harga >=', $filter['harga_min']);
        }
        if ($filter['harga_max'] !== '') {
            $this->db->where('produk.harga <=', $filter['harga_max']);
        }

        if ($filter['urut'] === 'termurah') {
            $this->db->order_by('produk.harga', 'ASC');
        } elseif ($filter['urut'] === 'termahal') {
            $this->db->order_by('produk.harga', 'DESC');
        }
        $this->db->order_by('produk.id_produk', 'ASC');

        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        $this->_pilih_lengkap();
        $this->db->where('produk.id_produk', $id);
        return $this->db->get()->row_array();
    }

    public function jumlah()
    {
        return $this->db->count_all($this->_table);
    }

    public function pernah_dipesan($id)
    {
        $this->db->where('produk_id', $id);
        return $this->db->count_all_results('pesanan_produk') > 0;
    }

    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        return $this->db->insert_id();
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_produk', $id);
        return $this->db->update($this->_table, $data);
    }

    public function kurangi_stok($id, $jumlah)
    {
        $jumlah = (int) $jumlah;
        $this->db->set('stok', 'stok - ' . $jumlah, FALSE);
        $this->db->where('id_produk', $id);
        $this->db->where('stok >=', $jumlah);
        $this->db->update($this->_table);
        return $this->db->affected_rows() === 1;
    }

    public function hapus($id)
    {
        $this->db->where('id_produk', $id);
        return $this->db->delete($this->_table);
    }
}
