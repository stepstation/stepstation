    </main>

    <footer class="toko-footer">
        <div class="container">
            <div>
                <strong>Step Station</strong>
                <p>Toko sepatu multi-brand.</p>
            </div>
            <nav aria-label="Kategori di bawah halaman">
                <strong>Kategori</strong>
                <?php foreach ($menu_kategori as $kategori) : ?>
                    <a href="<?= base_url('kategori/' . $kategori['id_kategori']) ?>"><?= html_escape($kategori['nama']) ?></a>
                <?php endforeach ?>
            </nav>
            <nav aria-label="Akun di bawah halaman">
                <strong>Akun</strong>
                <a href="<?= base_url('profil') ?>">Profil</a>
                <a href="<?= base_url('keranjang') ?>">Keranjang</a>
                <a href="<?= base_url('pesanan') ?>">Pesanan</a>
            </nav>
        </div>
    </footer>

    <script src="<?= base_url('assets/js/stepstation.js') ?>"></script>
</body>

</html>
