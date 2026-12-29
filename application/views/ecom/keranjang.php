<div class="judul-halaman">
    <h1>Keranjang</h1>
</div>

<?php if (!$list_item) : ?>
    <p class="kosong">Keranjang masih kosong. <a href="<?= base_url('katalog') ?>">Lihat sepatu</a></p>
<?php else : ?>
    <div class="table-responsive">
        <table class="table tabel-toko">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($list_item as $item) : ?>
                    <tr>
                        <td>
                            <div class="item-produk">
                                <?php if ($item['nama_gambar']) : ?>
                                    <img src="<?= html_escape(foto_produk($item['nama_gambar'])) ?>" alt="">
                                <?php endif ?>
                                <a href="<?= base_url('produk/' . $item['produk_id']) ?>"><?= html_escape($item['nama']) ?></a>
                            </div>
                        </td>
                        <td><?= rupiah($item['harga']) ?></td>
                        <td>
                            <?= form_open('keranjang/ubah', ['class' => 'form-jumlah']) ?>
                                <input type="hidden" name="id_keranjang_produk" value="<?= (int) $item['id_keranjang_produk'] ?>">
                                <input type="number" name="jumlah" class="form-control" value="<?= (int) $item['jumlah'] ?>" min="1" max="<?= (int) $item['stok'] ?>" aria-label="Jumlah <?= html_escape($item['nama']) ?>" required>
                                <button type="submit" class="btn btn-ubah">Ubah</button>
                            <?= form_close() ?>
                            <?php if ($item['jumlah'] > $item['stok']) : ?>
                                <div class="pesan-isian">Stok tersedia <?= (int) $item['stok'] ?> pasang.</div>
                            <?php endif ?>
                        </td>
                        <td><?= rupiah($item['subtotal']) ?></td>
                        <td>
                            <?= form_open('keranjang/hapus', ['onsubmit' => "return confirm('Hapus produk ini dari keranjang?')"]) ?>
                                <input type="hidden" name="id_keranjang_produk" value="<?= (int) $item['id_keranjang_produk'] ?>">
                                <button type="submit" class="btn btn-hapus">Hapus</button>
                            <?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

    <div class="kaki-keranjang">
        <a href="<?= base_url('katalog') ?>">Tambah sepatu lain</a>
        <div>
            <span>Total</span>
            <strong><?= rupiah($total) ?></strong>
            <a href="<?= base_url('checkout') ?>" class="btn btn-toko">Checkout</a>
        </div>
    </div>
<?php endif ?>
