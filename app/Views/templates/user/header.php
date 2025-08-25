<?php $uri = service('uri'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Beranda User</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style-beranda-user.css') ?>">
</head>

<body>
    <nav>
        <h3>YesTwoday</h3>
        <ul>
            <li><a href="<?= base_url('/beranda') ?>" class="<?= ($uri->getSegment(1) == 'beranda') ? 'active' : '' ?>">Beranda</a></li>
            <li><a href="<?= base_url('/event') ?>" class="<?= ($uri->getSegment(1) == 'event') ? 'active' : '' ?>">Event</a></li>
            <li><a href="<?= base_url('/riwayat') ?>" class="<?= ($uri->getSegment(1) == 'riwayat') ? 'active' : '' ?>">Riwayat Pemesanan</a></li>
        </ul>
        <a id="btn-profil" href="<?= base_url('/profil') ?>">
            <p>Halo, <?= session()->get('username') ?></p>
        </a>
    </nav>
</body>