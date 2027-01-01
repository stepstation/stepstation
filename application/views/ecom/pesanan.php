<div class="judul-halaman">
    <h1>Pesanan Saya</h1>
</div>

<?php if (!$list_pesanan) : ?>
    <p class="kosong">Belum ada pesanan. <a href="<?= base_url('katalog') ?>">Lihat sepatu</a></p>
<?php endif ?>

<?php foreach ($list_pesanan as $pesanan) : ?>
    <article class="kotak pesanan">
        <div class="pesanan-kepala">
            <div>
                <h2>Pesanan No. <?= (int) $pesanan['id_pesanan'] ?></h2>
                <span class="teks-sekunder"><?= tanggal($pesanan['tanggal_pesanan'], TRUE) ?></span>
            </div>
            <span class="label-status <?= $pesanan['status_bayar'] === 'Bayar' ? 'lunas' : '' ?>"><?= html_escape($pesanan['status_bayar']) ?></span>
        </div>

        <?php foreach ($pesanan['list_item'] as $item) : ?>
            <div class="baris-ringkasan">
                <div class="item-produk">
                    <?php if ($item['nama_gambar']) : ?>
                        <img src="<?= html_escape(foto_produk($item['nama_gambar'])) ?>" alt="">
                    <?php endif ?>
                    <span><?= html_escape($item['nama_produk']) ?> x <?= (int) $item['jumlah'] ?></span>
                </div>
                <span><?= rupiah($item['subtotal']) ?></span>
            </div>
        <?php endforeach ?>

        <div class="baris-ringkasan total">
            <span>Total</span>
            <span><?= rupiah($pesanan['total_pesanan']) ?></span>
        </div>

        <?php if ($pesanan['status_bayar'] === 'Bayar') : ?>
            <?php if ($pesanan['id_pengiriman']) : ?>
                <dl class="info-kirim">
                    <div>
                        <dt>Ekspedisi</dt>
                        <dd><?= html_escape($pesanan['ekspedisi']) ?></dd>
                    </div>
                    <div>
                        <dt>No. resi</dt>
                        <dd><?= html_escape($pesanan['no_resi']) ?></dd>
                    </div>
                    <div>
                        <dt>Tanggal kirim</dt>
                        <dd><?= tanggal($pesanan['tanggal_kirim']) ?></dd>
                    </div>
                </dl>
            <?php else : ?>
                <p class="teks-sekunder mb-0">Pesanan sudah dibayar dan menunggu pengiriman.</p>
            <?php endif ?>
        <?php else : ?>
            <a href="<?= base_url('pembayaran/' . $pesanan['id_pesanan']) ?>" class="btn btn-toko">Bayar pesanan</a>
        <?php endif ?>
    </article>
<?php endforeach ?>
