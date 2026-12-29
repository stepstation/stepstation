<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('pelanggan_login');
        $this->load->model('pelanggan_model');
    }

    public function login()
    {
        if ($this->session->userdata('pelanggan_id')) {
            redirect('profil');
        }

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Login - Step Station';
            $this->load->view('ecom/template/header', $data);
            $this->load->view('ecom/pelanggan_login');
            $this->load->view('ecom/template/footer');
            return;
        }

        $this->_login();
    }

    private function _login()
    {
        $pelanggan = $this->pelanggan_model->check_login(
            $this->input->post('email'),
            $this->input->post('password')
        );

        if (!$pelanggan) {
            $this->session->set_flashdata('gagal', 'Email atau password salah.');
            redirect('login');
        }

        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata([
            'pelanggan_id' => $pelanggan['id_pelanggan'],
            'pelanggan_nama' => $pelanggan['nama_pelanggan']
        ]);
        redirect('katalog');
    }

    public function register()
    {
        if ($this->session->userdata('pelanggan_id')) {
            redirect('profil');
        }

        $this->_aturan_data_diri();
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[100]|is_unique[pelanggan.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|max_length[72]');
        $this->form_validation->set_rules('konfirmasi_password', 'Ulangi password', 'required|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Daftar - Step Station';
            $this->load->view('ecom/template/header', $data);
            $this->load->view('ecom/pelanggan_register');
            $this->load->view('ecom/template/footer');
            return;
        }

        $data = $this->_ambil_data_diri();
        $data['email'] = $this->input->post('email');
        $data['password'] = $this->input->post('password');
        $this->pelanggan_model->tambah($data);

        $this->session->set_flashdata('sukses', 'Akun berhasil dibuat. Silakan login.');
        redirect('login');
    }

    public function logout()
    {
        $this->session->unset_userdata(['pelanggan_id', 'pelanggan_nama']);
        redirect(base_url());
    }

    public function profil()
    {
        is_pelanggan_logged_in();

        $id = $this->session->userdata('pelanggan_id');
        $this->_aturan_data_diri();

        if ($this->form_validation->run() === FALSE) {
            $data['title'] = 'Profil - Step Station';
            $data['pelanggan'] = $this->pelanggan_model->get_by_id($id);
            $this->load->view('ecom/template/header', $data);
            $this->load->view('ecom/pelanggan_profil', $data);
            $this->load->view('ecom/template/footer');
            return;
        }

        $data = $this->_ambil_data_diri();
        $this->pelanggan_model->ubah($data, $id);
        $this->session->set_userdata('pelanggan_nama', $data['nama_pelanggan']);
        $this->session->set_flashdata('sukses', 'Profil berhasil diubah.');
        redirect('profil');
    }

    private function _aturan_data_diri()
    {
        $this->form_validation->set_rules('nama', 'Nama lengkap', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('telp', 'No. telepon', 'trim|required|is_natural|min_length[9]|max_length[15]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('kota', 'Kota', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('provinsi', 'Provinsi', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('kode_pos', 'Kode pos', 'trim|required|is_natural|exact_length[5]');
    }

    private function _ambil_data_diri()
    {
        return [
            'nama_pelanggan' => $this->input->post('nama'),
            'telp_pelanggan' => $this->input->post('telp'),
            'alamat' => $this->input->post('alamat'),
            'kota' => $this->input->post('kota'),
            'provinsi' => $this->input->post('provinsi'),
            'kode_pos' => $this->input->post('kode_pos')
        ];
    }
}
