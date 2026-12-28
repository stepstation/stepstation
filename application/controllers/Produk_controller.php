<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
    }

    public function index()
    {
        $this->_tampilkan_katalog('Semua Sepatu', $this->_baca_filter());
    }

    public function kategori($id = NULL)
    {
        if (!ctype_digit((string) $id)) {
            show_404();
        }

        $kategori = $this->produk_kategori_model->get_by_id($id);
        if (!$kategori) {
            show_404();
        }

        $filter = $this->_baca_filter();
        $filter['kategori'] = $kategori['id_kategori'];
        $this->_tampilkan_katalog($kategori['nama'], $filter);
    }

    public function detail($id = NULL)
    {
        if (!ctype_digit((string) $id)) {
            show_404();
        }

        $produk = $this->produk_model->get_by_id($id);
        if (!$produk) {
            show_404();
        }

        $data['title'] = $produk['nama'] . ' - Step Station';
        $data['produk'] = $produk;
        $data['list_gambar'] = $this->produk_gambar_model->get_by_produk_id($id);

        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/produk_detail', $data);
        $this->load->view('ecom/template/footer');
    }

    private function _baca_filter()
    {
        $filter = [];
        foreach (['q', 'kategori', 'harga_min', 'harga_max', 'urut'] as $nama) {
            $nilai = $this->input->get($nama);
            $filter[$nama] = is_string($nilai) ? trim($nilai) : '';
        }
        return $filter;
    }

    private function _tampilkan_katalog($judul, $filter)
    {
        $this->form_validation->set_data($filter);
        $this->form_validation->set_rules('q', 'Nama sepatu', 'max_length[150]');
        $this->form_validation->set_rules('kategori', 'Kategori', 'is_natural_no_zero');
        $this->form_validation->set_rules('harga_min', 'Harga minimum', 'is_natural|max_length[10]');
        $this->form_validation->set_rules('harga_max', 'Harga maksimum', 'is_natural|max_length[10]|callback__cek_rentang_harga');
        $this->form_validation->set_rules('urut', 'Urutan', 'in_list[termurah,termahal]');

        $data['title'] = $judul . ' - Step Station';
        $data['judul'] = $judul;
        $data['filter'] = $filter;
        $data['list_produk'] = $this->form_validation->run() ? $this->produk_model->cari($filter) : [];

        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/katalog', $data);
        $this->load->view('ecom/template/footer');
    }

    public function _cek_rentang_harga($harga_max)
    {
        $harga_min = $this->_baca_filter()['harga_min'];
        if (!ctype_digit((string) $harga_max) || !ctype_digit($harga_min) || (int) $harga_max >= (int) $harga_min) {
            return TRUE;
        }
        $this->form_validation->set_message('_cek_rentang_harga', 'Harga maksimum tidak boleh lebih kecil dari harga minimum.');
        return FALSE;
    }
}
