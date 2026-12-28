<?php if ($this->session->flashdata('sukses')) : ?>
    <div class="alert alert-toko" role="status"><?= html_escape($this->session->flashdata('sukses')) ?></div>
<?php endif ?>
<?php if ($this->session->flashdata('gagal')) : ?>
    <div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('gagal')) ?></div>
<?php endif ?>
