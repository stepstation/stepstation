<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout_controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('pelanggan_login');
        is_pelanggan_logged_in();

        $this->load->model('pelanggan_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('pesanan_model');
    }

    public function index()
    {
        $pelanggan_id = $this->session->userdata('pelanggan_id');
        $list_item = $this->keranjang_produk_model->get_by_pelanggan($pelanggan_id);

        if (!$list_item) {
            $this->session->set_flashdata('gagal', 'Keranjang masih kosong.');
            redirect('keranjang');
        }

        foreach ($list_item as $item) {
            if ($item['jumlah'] > $item['stok']) {
                $this->session->set_flashdata('gagal', 'Stok ' . $item['nama'] . ' tidak cukup. Tersedia ' . $item['stok'] . ' pasang.');
                redirect('keranjang');
            }
        }

        $this->form_validation->set_rules('nama', 'Nama penerima', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('telp', 'No. telepon', 'trim|required|is_natural|min_length[9]|max_length[15]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('kota', 'Kota', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('provinsi', 'Provinsi', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('kode_pos', 'Kode pos', 'trim|required|is_natural|exact_length[5]');

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Checkout - Step Station';
            $data['pelanggan'] = $this->pelanggan_model->get_by_id($pelanggan_id);
            $data['list_item'] = $list_item;
            $data['total'] = array_sum(array_column($list_item, 'subtotal'));
            $this->load->view('ecom/template/header', $data);
            $this->load->view('ecom/checkout', $data);
            $this->load->view('ecom/template/footer');
            return;
        }

        $this->_simpan_pesanan($pelanggan_id);
    }

    private function _simpan_pesanan($pelanggan_id)
    {
        $id_pesanan = $this->pesanan_model->buat_dari_keranjang($pelanggan_id, [
            'nama_penerima' => $this->input->post('nama'),
            'telp_penerima' => $this->input->post('telp'),
            'alamat_kirim' => $this->input->post('alamat'),
            'kota_kirim' => $this->input->post('kota'),
            'provinsi_kirim' => $this->input->post('provinsi'),
            'kode_pos_kirim' => $this->input->post('kode_pos')
        ]);

        if (!$id_pesanan) {
            $this->session->set_flashdata('gagal', 'Pesanan tidak bisa dibuat karena stok berubah. Periksa keranjang lagi.');
            redirect('keranjang');
        }

        $this->session->set_flashdata('sukses', 'Pesanan berhasil dibuat. Unggah bukti pembayaran untuk melanjutkan.');
        redirect('pembayaran/' . $id_pesanan);
    }
}
