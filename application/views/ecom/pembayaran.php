<div class="kotak-form">
    <h1>Pembayaran</h1>

    <div class="baris-ringkasan">
        <span>Pesanan</span>
        <span>No. <?= (int) $pesanan['id_pesanan'] ?></span>
    </div>
    <div class="baris-ringkasan">
        <span>Tanggal pesanan</span>
        <span><?= tanggal($pesanan['tanggal_pesanan'], TRUE) ?></span>
    </div>
    <div class="baris-ringkasan">
        <span>Status</span>
        <span class="label-status <?= $pesanan['status_bayar'] === 'Bayar' ? 'lunas' : '' ?>"><?= html_escape($pesanan['status_bayar']) ?></span>
    </div>
    <div class="baris-ringkasan total">
        <span>Total tagihan</span>
        <span><?= rupiah($total) ?></span>
    </div>

    <?php if ($pesanan['status_bayar'] === 'Bayar') : ?>
        <p>Bukti pembayaran diterima pada <?= tanggal($pesanan['tanggal_bayar'], TRUE) ?>.</p>
        <a href="<?= base_url('pembayaran/bukti/' . $pesanan['id_pesanan']) ?>" class="btn btn-garis" target="_blank">Lihat bukti</a>
        <a href="<?= base_url('pesanan') ?>" class="btn btn-toko">Lihat pesanan</a>
    <?php else : ?>
        <p class="info-rekening">Transfer ke Rekening BCA 1234567890 a.n. Step Station (Simulasi)</p>
        <?= form_open_multipart('pembayaran/' . $pesanan['id_pesanan']) ?>
            <div class="mb-3">
                <label for="bukti_bayar" class="form-label">Bukti pembayaran</label>
                <input type="file" id="bukti_bayar" name="bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                <div class="form-text">JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.</div>
                <?= form_error('bukti_bayar', '<div class="pesan-isian">', '</div>') ?>
            </div>
            <button type="submit" class="btn btn-toko">Unggah bukti</button>
            <a href="<?= base_url('pesanan') ?>" class="btn btn-garis">Kembali</a>
        <?= form_close() ?>
    <?php endif ?>
</div>
