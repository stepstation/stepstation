<?php if ($produk_sorotan) : ?>
    <section class="sorotan">
        <div class="sorotan-teks">
            <h1>Sepatu untuk harian dan lari</h1>
            <p>Nike, Adidas, New Balance, ASICS, Puma, dan Converse.</p>
            <a href="<?= base_url('katalog') ?>" class="btn btn-toko">Lihat semua sepatu</a>
        </div>
        <?php if ($produk_sorotan['nama_gambar']) : ?>
            <a class="sorotan-foto" href="<?= base_url('produk/' . $produk_sorotan['id_produk']) ?>">
                <img src="<?= html_escape(foto_produk($produk_sorotan['nama_gambar'])) ?>" alt="<?= html_escape($produk_sorotan['nama']) ?>">
            </a>
        <?php endif ?>
    </section>
<?php endif ?>

<?php foreach ($menu_kategori as $kategori) : ?>
    <?php if (!empty($produk_per_kategori[$kategori['id_kategori']])) : ?>
        <section class="seksi-kategori">
            <div class="judul-seksi">
                <h2><?= html_escape($kategori['nama']) ?></h2>
                <a href="<?= base_url('kategori/' . $kategori['id_kategori']) ?>">Lihat kategori</a>
            </div>
            <div class="grid-produk">
                <?php foreach (array_slice($produk_per_kategori[$kategori['id_kategori']], 0, 3) as $produk) : ?>
                    <?php $this->load->view('ecom/template/kartu_produk', ['produk' => $produk]) ?>
                <?php endforeach ?>
            </div>
        </section>
    <?php endif ?>
<?php endforeach ?>
