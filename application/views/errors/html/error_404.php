<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman tidak ditemukan - Step Station</title>
    <style>
        body {
            color: #18222F;
            font: 16px/1.55 "Segoe UI", Roboto, Arial, sans-serif;
            margin: 0;
            padding: 80px 24px;
        }

        main {
            margin: 0 auto;
            max-width: 480px;
        }

        h1 {
            font-size: 1.75rem;
            margin: 0 0 8px;
        }

        a {
            color: #2F6FA6;
        }
    </style>
</head>

<body>
    <main>
        <h1>Halaman tidak ditemukan</h1>
        <p>Alamat yang dibuka salah atau datanya sudah tidak ada.</p>
        <a href="<?= htmlspecialchars(config_item('base_url')) ?>">Kembali ke Step Station</a>
    </main>
</body>

</html>
