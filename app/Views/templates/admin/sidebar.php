<?php $uri = service('uri'); ?>

<!-- side bar -->
<div class="wrapper-1">
    <div class="sidebar">
        <h3>YesTwoday</h3>
        <ul>
            <li><a href="<?= base_url('/dashboard') ?>" class="<?= ($uri->getSegment(1) == 'dashboard') ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="<?= base_url('/kelola_user') ?>" class="<?= ($uri->getSegment(1) == 'kelola_user') ? 'active' : '' ?>">Kelola User</a></li>
            <li><a href="<?= base_url('/kelola_kategori') ?>" class="<?= ($uri->getSegment(1) == 'kelola_kategori') ? 'active' : '' ?>">Kelola Kategori Event</a></li>
            <li><a href="<?= base_url('/kelola_event') ?>" class="<?= ($uri->getSegment(1) == 'kelola_event') ? 'active' : '' ?>">Kelola Event</a></li>
            <li><a href="<?= base_url('/kelola_pemesanan') ?>" class="<?= ($uri->getSegment(1) == 'kelola_pemesanan') ? 'active' : '' ?>">Kelola Pemesanan</a></li>
        </ul>
        <a href="<?= base_url('/logout') ?>" class="btn-logout">Logout</a>
    </div>
</div>