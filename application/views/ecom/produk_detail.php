<nav class="jejak" aria-label="Jejak halaman">
    <a href="<?= base_url('katalog') ?>">Semua Sepatu</a>
    <span>/</span>
    <a href="<?= base_url('kategori/' . $produk['kategori_id']) ?>"><?= html_escape($produk['nama_kategori']) ?></a>
</nav>

<div class="tata-detail">
    <div class="galeri">
        <?php if ($list_gambar) : ?>
            <div class="galeri-utama">
                <img id="foto_utama" src="<?= html_escape(foto_produk($list_gambar[0]['nama_gambar'])) ?>" alt="<?= html_escape($produk['nama']) ?>">
                <?php if (count($list_gambar) > 1) : ?>
                    <button type="button" class="geser geser-kiri" data-geser="-1" aria-label="Foto sebelumnya">&lt;</button>
                    <button type="button" class="geser geser-kanan" data-geser="1" aria-label="Foto berikutnya">&gt;</button>
                <?php endif ?>
            </div>
            <?php if (count($list_gambar) > 1) : ?>
                <div class="galeri-pilihan">
                    <?php foreach ($list_gambar as $i => $gambar) : ?>
                        <button type="button" class="<?= $i === 0 ? 'aktif' : '' ?>" data-foto="<?= html_escape(foto_produk($gambar['nama_gambar'])) ?>" aria-label="Lihat foto <?= $i + 1 ?>">
                            <img src="<?= html_escape(foto_produk($gambar['nama_gambar'])) ?>" alt="">
                        </button>
                    <?php endforeach ?>
                </div>
            <?php endif ?>
        <?php else : ?>
            <div class="galeri-utama"><span class="tanpa-foto">Belum ada foto</span></div>
        <?php endif ?>
    </div>

    <div class="info-produk">
        <span class="kartu-kategori"><?= html_escape($produk['nama_kategori']) ?></span>
        <h1><?= html_escape($produk['nama']) ?></h1>
        <p class="harga-besar"><?= rupiah($produk['harga']) ?></p>
        <p class="deskripsi"><?= nl2br(html_escape($produk['deskripsi'])) ?></p>

        <?php if ($produk['stok'] > 0) : ?>
            <p class="stok">Stok: <?= (int) $produk['stok'] ?> pasang</p>
            <?= form_open('keranjang/tambah', ['class' => 'form-beli']) ?>
                <input type="hidden" name="id_produk" value="<?= (int) $produk['id_produk'] ?>">
                <div>
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" id="jumlah" name="jumlah" class="form-control" value="1" min="1" max="<?= (int) $produk['stok'] ?>" required>
                </div>
                <button type="submit" class="btn btn-toko">Tambah ke keranjang</button>
            <?= form_close() ?>
        <?php else : ?>
            <p class="stok habis">Stok habis</p>
        <?php endif ?>
    </div>
</div>
