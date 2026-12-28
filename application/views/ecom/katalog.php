<div class="judul-halaman">
    <h1><?= html_escape($judul) ?></h1>
    <span><?= count($list_produk) ?> produk</span>
</div>

<div class="tata-katalog">
    <aside>
        <form class="form-filter" method="get" action="<?= base_url('katalog') ?>">
            <div>
                <label for="q" class="form-label">Nama sepatu</label>
                <input type="search" id="q" name="q" class="form-control" value="<?= html_escape($filter['q']) ?>">
            </div>
            <div>
                <label for="kategori" class="form-label">Kategori</label>
                <select id="kategori" name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    <?php foreach ($menu_kategori as $kategori) : ?>
                        <option value="<?= (int) $kategori['id_kategori'] ?>" <?= $filter['kategori'] === (string) $kategori['id_kategori'] ? 'selected' : '' ?>><?= html_escape($kategori['nama']) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div>
                <label for="harga_min" class="form-label">Harga minimum</label>
                <input type="number" id="harga_min" name="harga_min" class="form-control" min="0" placeholder="Rp" value="<?= html_escape($filter['harga_min']) ?>">
            </div>
            <div>
                <label for="harga_max" class="form-label">Harga maksimum</label>
                <input type="number" id="harga_max" name="harga_max" class="form-control" min="0" placeholder="Rp" value="<?= html_escape($filter['harga_max']) ?>">
            </div>
            <div>
                <label for="urut" class="form-label">Urutkan</label>
                <select id="urut" name="urut" class="form-select">
                    <option value="">Urutan awal</option>
                    <option value="termurah" <?= $filter['urut'] === 'termurah' ? 'selected' : '' ?>>Harga termurah</option>
                    <option value="termahal" <?= $filter['urut'] === 'termahal' ? 'selected' : '' ?>>Harga termahal</option>
                </select>
            </div>
            <button type="submit" class="btn btn-toko">Terapkan</button>
            <a href="<?= base_url('katalog') ?>">Hapus filter</a>
        </form>
    </aside>

    <section>
        <?= validation_errors('<div class="alert alert-danger" role="alert">', '</div>') ?>

        <?php if ($list_produk) : ?>
            <div class="grid-produk">
                <?php foreach ($list_produk as $produk) : ?>
                    <?php $this->load->view('ecom/template/kartu_produk', ['produk' => $produk]) ?>
                <?php endforeach ?>
            </div>
        <?php elseif (!validation_errors()) : ?>
            <p class="kosong">Tidak ada sepatu yang cocok dengan pencarian ini.</p>
        <?php endif ?>
    </section>
</div>
