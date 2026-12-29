<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_controller extends MY_Controller
{
    private $pelanggan_id;

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('pelanggan_login');
        is_pelanggan_logged_in();

        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->pelanggan_id = $this->session->userdata('pelanggan_id');
    }

    public function index()
    {
        $list_item = $this->keranjang_produk_model->get_by_pelanggan($this->pelanggan_id);

        $data['title'] = 'Keranjang - Step Station';
        $data['list_item'] = $list_item;
        $data['total'] = array_sum(array_column($list_item, 'subtotal'));

        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/keranjang', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('id_produk', 'Produk', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|is_natural_no_zero|less_than_equal_to[1000]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('gagal', 'Jumlah yang dimasukkan tidak sesuai.');
            redirect('keranjang');
        }

        $produk = $this->produk_model->get_by_id($this->input->post('id_produk'));
        if (!$produk) {
            show_404();
        }

        $keranjang = $this->keranjang_model->get_by_pelanggan($this->pelanggan_id);
        $keranjang_id = $keranjang ? $keranjang['id_keranjang'] : $this->keranjang_model->buat($this->pelanggan_id);

        $item = $this->keranjang_produk_model->get_by_produk_keranjang($keranjang_id, $produk['id_produk']);
        $jumlah = (int) $this->input->post('jumlah') + ($item ? (int) $item['jumlah'] : 0);

        if ($jumlah > $produk['stok']) {
            $this->session->set_flashdata('gagal', 'Stok ' . $produk['nama'] . ' tidak cukup. Tersedia ' . $produk['stok'] . ' pasang.');
            redirect('produk/' . $produk['id_produk']);
        }

        if ($item) {
            $this->keranjang_produk_model->ubah(['jumlah' => $jumlah], $item['id_keranjang_produk']);
        } else {
            $this->keranjang_produk_model->tambah([
                'keranjang_id' => $keranjang_id,
                'produk_id' => $produk['id_produk'],
                'jumlah' => $jumlah
            ]);
        }

        $this->session->set_flashdata('sukses', $produk['nama'] . ' masuk ke keranjang.');
        redirect('keranjang');
    }

    public function ubah()
    {
        $this->form_validation->set_rules('id_keranjang_produk', 'Item', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|is_natural_no_zero|less_than_equal_to[1000]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('gagal', 'Jumlah yang dimasukkan tidak sesuai.');
            redirect('keranjang');
        }

        $item = $this->_item_milik_pelanggan();
        $jumlah = (int) $this->input->post('jumlah');

        if ($jumlah > $item['stok']) {
            $this->session->set_flashdata('gagal', 'Stok ' . $item['nama'] . ' tidak cukup. Tersedia ' . $item['stok'] . ' pasang.');
            redirect('keranjang');
        }

        $this->keranjang_produk_model->ubah(['jumlah' => $jumlah], $item['id_keranjang_produk']);
        $this->session->set_flashdata('sukses', 'Jumlah ' . $item['nama'] . ' diubah.');
        redirect('keranjang');
    }

    public function hapus()
    {
        $this->form_validation->set_rules('id_keranjang_produk', 'Item', 'required|is_natural_no_zero');

        if ($this->form_validation->run() === FALSE) {
            redirect('keranjang');
        }

        $item = $this->_item_milik_pelanggan();
        $this->keranjang_produk_model->hapus($item['id_keranjang_produk']);
        $this->session->set_flashdata('sukses', $item['nama'] . ' dihapus dari keranjang.');
        redirect('keranjang');
    }

    private function _item_milik_pelanggan()
    {
        $item = $this->keranjang_produk_model->get_milik_pelanggan(
            $this->input->post('id_keranjang_produk'),
            $this->pelanggan_id
        );
        if (!$item) {
            show_404();
        }
        return $item;
    }
}
