<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_kategori_model');
        $this->load->vars(['menu_kategori' => $this->produk_kategori_model->get_all()]);
    }
}
