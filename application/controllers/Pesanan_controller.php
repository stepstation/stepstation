<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('pelanggan_login');
        is_pelanggan_logged_in();

        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
    }

    public function index()
    {
        $list_pesanan = $this->pesanan_model->get_by_pelanggan($this->session->userdata('pelanggan_id'));

        foreach ($list_pesanan as $i => $pesanan) {
            $list_pesanan[$i]['list_item'] = $this->pesanan_produk_model->get_by_pesanan($pesanan['id_pesanan']);
        }

        $data['title'] = 'Pesanan Saya - Step Station';
        $data['list_pesanan'] = $list_pesanan;

        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }
}
