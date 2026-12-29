<div class="kotak-form">
    <h1>Login</h1>
    <?= form_open('login') ?>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= set_value('email') ?>" required>
            <?= form_error('email', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
            <?= form_error('password', '<div class="pesan-isian">', '</div>') ?>
        </div>
        <button type="submit" class="btn btn-toko w-100">Login</button>
    <?= form_close() ?>
    <p class="mt-3 mb-0">Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
</div>
