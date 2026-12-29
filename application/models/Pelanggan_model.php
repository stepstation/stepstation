<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_model extends CI_Model
{
    private $_table = 'pelanggan';

    public function get_all()
    {
        $this->db->order_by('id_pelanggan', 'ASC');
        return $this->db->get($this->_table)->result_array();
    }

    public function get_by_id($id)
    {
        $this->db->where('id_pelanggan', $id);
        return $this->db->get($this->_table)->row_array();
    }

    public function check_login($email, $password)
    {
        $this->db->where('email', $email);
        $pelanggan = $this->db->get($this->_table)->row_array();

        if ($pelanggan && password_verify($password, $pelanggan['password'])) {
            return $pelanggan;
        }
        return NULL;
    }

    public function jumlah()
    {
        return $this->db->count_all($this->_table);
    }

    public function tambah($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->db->insert($this->_table, $data);
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_pelanggan', $id);
        return $this->db->update($this->_table, $data);
    }
}
