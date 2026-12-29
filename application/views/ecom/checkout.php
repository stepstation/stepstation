<div class="judul-halaman">
    <h1>Checkout</h1>
</div>

<div class="tata-checkout">
    <?= form_open('checkout', ['class' => 'kotak']) ?>
        <h2>Alamat pengiriman</h2>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama penerima</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= set_value('nama', $pelanggan['nama_pelanggan']) ?>" maxlength="100" required>
            <?= form_error('nama', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="mb-3">
            <label for="telp" class="form-label">No. telepon</label>
            <input type="tel" id="telp" name="telp" class="form-control" value="<?= set_value('telp', $pelanggan['telp_pelanggan']) ?>" inputmode="numeric" maxlength="15" required>
            <?= form_error('telp', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" id="alamat" name="alamat" class="form-control" value="<?= set_value('alamat', $pelanggan['alamat']) ?>" maxlength="255" required>
            <?= form_error('alamat', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="dua-kolom">
            <div class="mb-3">
                <label for="kota" class="form-label">Kota</label>
                <input type="text" id="kota" name="kota" class="form-control" value="<?= set_value('kota', $pelanggan['kota']) ?>" maxlength="100" required>
                <?= form_error('kota', '<div class="pesan-isian">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label for="kode_pos" class="form-label">Kode pos</label>
                <input type="text" id="kode_pos" name="kode_pos" class="form-control" value="<?= set_value('kode_pos', $pelanggan['kode_pos']) ?>" inputmode="numeric" maxlength="5" required>
                <?= form_error('kode_pos', '<div class="pesan-isian">', '</div>') ?>
            </div>
        </div>
        <div class="mb-3">
            <label for="provinsi" class="form-label">Provinsi</label>
            <input type="text" id="provinsi" name="provinsi" class="form-control" value="<?= set_value('provinsi', $pelanggan['provinsi']) ?>" maxlength="100" required>
            <?= form_error('provinsi', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <button type="submit" class="btn btn-toko">Buat pesanan</button>
        <a href="<?= base_url('keranjang') ?>" class="btn btn-garis">Kembali ke keranjang</a>
    <?= form_close() ?>

    <section class="kotak">
        <h2>Ringkasan pesanan</h2>
        <?php foreach ($list_item as $item) : ?>
            <div class="baris-ringkasan">
                <span><?= html_escape($item['nama']) ?> x <?= (int) $item['jumlah'] ?></span>
                <span><?= rupiah($item['subtotal']) ?></span>
            </div>
        <?php endforeach ?>
        <div class="baris-ringkasan total">
            <span>Total</span>
            <span><?= rupiah($total) ?></span>
        </div>
    </section>
</div>
