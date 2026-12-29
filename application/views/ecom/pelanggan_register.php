<div class="kotak-form lebar">
    <h1>Daftar akun</h1>
    <?= form_open('register') ?>
        <div class="mb-3">
            <label for="nama" class="form-label">Nama lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= set_value('nama') ?>" maxlength="100" required>
            <?= form_error('nama', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="mb-3">
            <label for="telp" class="form-label">No. telepon</label>
            <input type="tel" id="telp" name="telp" class="form-control" value="<?= set_value('telp') ?>" inputmode="numeric" maxlength="15" required>
            <?= form_error('telp', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" id="alamat" name="alamat" class="form-control" value="<?= set_value('alamat') ?>" maxlength="255" required>
            <?= form_error('alamat', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="dua-kolom">
            <div class="mb-3">
                <label for="kota" class="form-label">Kota</label>
                <input type="text" id="kota" name="kota" class="form-control" value="<?= set_value('kota') ?>" maxlength="100" required>
                <?= form_error('kota', '<div class="pesan-isian">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label for="kode_pos" class="form-label">Kode pos</label>
                <input type="text" id="kode_pos" name="kode_pos" class="form-control" value="<?= set_value('kode_pos') ?>" inputmode="numeric" maxlength="5" required>
                <?= form_error('kode_pos', '<div class="pesan-isian">', '</div>') ?>
            </div>
        </div>
        <div class="mb-3">
            <label for="provinsi" class="form-label">Provinsi</label>
            <input type="text" id="provinsi" name="provinsi" class="form-control" value="<?= set_value('provinsi') ?>" maxlength="100" required>
            <?= form_error('provinsi', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= set_value('email') ?>" maxlength="100" required>
            <?= form_error('email', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="dua-kolom">
            <div class="mb-3">
                <label for="password" class="form-label">Password (minimal 8 karakter)</label>
                <input type="password" id="password" name="password" class="form-control" minlength="8" maxlength="72" required>
                <?= form_error('password', '<div class="pesan-isian">', '</div>') ?>
            </div>
            <div class="mb-3">
                <label for="konfirmasi_password" class="form-label">Ulangi password</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" required>
                <?= form_error('konfirmasi_password', '<div class="pesan-isian">', '</div>') ?>
            </div>
        </div>
        <button type="submit" class="btn btn-toko w-100">Daftar</button>
    <?= form_close() ?>
    <p class="mt-3 mb-0">Sudah punya akun? <a href="<?= base_url('login') ?>">Login</a></p>
</div>
