<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_controller extends MY_Controller
{
    private $folder_bukti = FCPATH . 'uploads/pembayaran/';
    private $nama_bukti;

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('pelanggan_login');
        is_pelanggan_logged_in();

        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('pembayaran_model');
    }

    public function index($id_pesanan = NULL)
    {
        $pesanan = $this->_pesanan_milik_pelanggan($id_pesanan);

        if ($this->input->method() === 'post' && $pesanan['status_bayar'] === 'Bayar') {
            $this->session->set_flashdata('gagal', 'Pesanan ini sudah dibayar. Bukti tidak bisa diunggah ulang.');
            redirect('pembayaran/' . $pesanan['id_pesanan']);
        }

        $this->form_validation->set_rules('bukti_bayar', 'Bukti pembayaran', 'callback__unggah_bukti');

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Pembayaran - Step Station';
            $data['pesanan'] = $pesanan;
            $data['total'] = $this->pesanan_produk_model->hitung_total($pesanan['id_pesanan']);
            $this->load->view('ecom/template/header', $data);
            $this->load->view('ecom/pembayaran', $data);
            $this->load->view('ecom/template/footer');
            return;
        }

        $this->_simpan_pembayaran($pesanan['id_pesanan']);
    }

    public function bukti($id_pesanan = NULL)
    {
        $pesanan = $this->_pesanan_milik_pelanggan($id_pesanan);
        $path = $this->folder_bukti . $pesanan['bukti_bayar'];

        if (!$pesanan['bukti_bayar'] || !is_file($path)) {
            show_404();
        }

        $this->output
            ->set_content_type(pathinfo($path, PATHINFO_EXTENSION))
            ->set_output(file_get_contents($path));
    }

    public function _unggah_bukti()
    {
        $this->load->library('upload', [
            'upload_path' => $this->folder_bukti,
            'allowed_types' => 'jpg|jpeg|png|pdf',
            'max_size' => 2048,
            'encrypt_name' => TRUE
        ]);

        if (!$this->upload->do_upload('bukti_bayar')) {
            $this->form_validation->set_message('_unggah_bukti', $this->upload->display_errors('', ''));
            return FALSE;
        }

        $this->nama_bukti = $this->upload->data('file_name');
        return TRUE;
    }

    private function _simpan_pembayaran($id_pesanan)
    {
        $total = $this->pesanan_produk_model->hitung_total($id_pesanan);

        if ($this->pembayaran_model->bayar($id_pesanan, $total, $this->nama_bukti)) {
            $this->session->set_flashdata('sukses', 'Bukti pembayaran berhasil diunggah.');
        } else {
            unlink($this->folder_bukti . $this->nama_bukti);
            $this->session->set_flashdata('gagal', 'Pesanan ini sudah dibayar. Bukti tidak bisa diunggah ulang.');
        }
        redirect('pembayaran/' . $id_pesanan);
    }

    private function _pesanan_milik_pelanggan($id_pesanan)
    {
        if (!ctype_digit((string) $id_pesanan)) {
            show_404();
        }

        $pesanan = $this->pesanan_model->get_milik_pelanggan($id_pesanan, $this->session->userdata('pelanggan_id'));
        if (!$pesanan) {
            show_404();
        }
        return $pesanan;
    }
}
