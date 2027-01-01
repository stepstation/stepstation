<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model
{
    private $_table = 'pembayaran';

    public function get_by_pesanan($pesanan_id)
    {
        $this->db->where('pesanan_id', $pesanan_id);
        return $this->db->get($this->_table)->row_array();
    }

    public function bayar($pesanan_id, $total_bayar, $bukti_bayar)
    {
        $this->db->where('pesanan_id', $pesanan_id);
        $this->db->where('status', 'Menunggu Pembayaran');
        $this->db->update($this->_table, [
            'tanggal_bayar' => date('Y-m-d H:i:s'),
            'total_bayar' => $total_bayar,
            'bukti_bayar' => $bukti_bayar,
            'status' => 'Bayar'
        ]);
        return $this->db->affected_rows() === 1;
    }
}
