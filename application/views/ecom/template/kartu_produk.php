<a class="kartu-produk" href="<?= base_url('produk/' . $produk['id_produk']) ?>">
    <?php if ($produk['nama_gambar']) : ?>
        <img src="<?= html_escape(foto_produk($produk['nama_gambar'])) ?>" alt="<?= html_escape($produk['nama']) ?>" loading="lazy">
    <?php else : ?>
        <span class="tanpa-foto">Belum ada foto</span>
    <?php endif ?>
    <span class="kartu-kategori"><?= html_escape($produk['nama_kategori']) ?></span>
    <span class="kartu-nama"><?= html_escape($produk['nama']) ?></span>
    <span class="kartu-harga"><?= rupiah($produk['harga']) ?></span>
</a>
