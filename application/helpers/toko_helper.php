<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function rupiah($nilai)
{
    return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
}

function tanggal($nilai, $dengan_jam = FALSE)
{
    return date($dengan_jam ? 'd-m-Y H:i' : 'd-m-Y', strtotime($nilai));
}

function foto_produk($nama_gambar)
{
    return base_url('uploads/produk/' . rawurlencode($nama_gambar));
}
