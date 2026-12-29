<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function is_pelanggan_logged_in()
{
    $CI = &get_instance();

    if (!$CI->session->userdata('pelanggan_id')) {
        $CI->session->set_flashdata('gagal', 'Silakan login terlebih dahulu.');
        redirect('login');
    }
}
