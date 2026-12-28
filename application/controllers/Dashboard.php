<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
    }

    public function index()
    {
        $list_produk = $this->produk_model->get_all();

        $produk_per_kategori = [];
        foreach ($list_produk as $produk) {
            $produk_per_kategori[$produk['kategori_id']][] = $produk;
        }

        $data['title'] = 'Step Station';
        $data['produk_sorotan'] = $list_produk ? $list_produk[0] : NULL;
        $data['produk_per_kategori'] = $produk_per_kategori;

        $this->load->view('ecom/template/header', $data);
        $this->load->view('ecom/home', $data);
        $this->load->view('ecom/template/footer');
    }
}
