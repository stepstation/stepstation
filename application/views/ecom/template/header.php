<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/plugins/bootstrap5/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/stepstation.css') ?>">
</head>

<body>
    <header class="toko-header">
        <div class="container toko-header-atas">
            <a class="toko-merek" href="<?= base_url() ?>">Step Station</a>

            <form class="toko-cari" method="get" action="<?= base_url('katalog') ?>" role="search">
                <label for="cari_header" class="visually-hidden">Cari nama sepatu</label>
                <input type="search" id="cari_header" name="q" class="form-control" placeholder="Cari nama sepatu" value="<?= html_escape(isset($filter) ? $filter['q'] : '') ?>">
                <button type="submit" class="btn btn-toko">Cari</button>
            </form>

            <nav class="toko-akun" aria-label="Akun">
                <?php if ($this->session->userdata('pelanggan_id')) : ?>
                    <a href="<?= base_url('keranjang') ?>">Keranjang</a>
                    <a href="<?= base_url('pesanan') ?>">Pesanan</a>
                    <a href="<?= base_url('profil') ?>">Profil</a>
                    <a href="<?= base_url('logout') ?>">Keluar</a>
                <?php else : ?>
                    <a href="<?= base_url('login') ?>">Login</a>
                    <a href="<?= base_url('register') ?>">Daftar</a>
                <?php endif ?>
            </nav>
        </div>

        <nav class="toko-menu" aria-label="Kategori">
            <div class="container">
                <a href="<?= base_url('katalog') ?>" class="<?= uri_string() === 'katalog' ? 'aktif' : '' ?>">Semua Sepatu</a>
                <?php foreach ($menu_kategori as $kategori) : ?>
                    <a href="<?= base_url('kategori/' . $kategori['id_kategori']) ?>" class="<?= uri_string() === 'kategori/' . $kategori['id_kategori'] ? 'aktif' : '' ?>"><?= html_escape($kategori['nama']) ?></a>
                <?php endforeach ?>
            </div>
        </nav>
    </header>

    <main class="container toko-isi">
        <?php $this->load->view('ecom/template/pesan') ?>
