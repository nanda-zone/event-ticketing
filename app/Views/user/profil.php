<!DOCTYPE html>
<html>

<head>
    <title>Profil Saya</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style-beranda-user.css') ?>">
</head>

<body>
    <div class="header-detail-page">
        <h3>Profil Saya</h3>
    </div>
    <div class="profil-container">
        <div class="top-detail-container">
            <div class="box-profil">
                <h2><?= session()->get('username') ?></h2>
                <a href="<?= base_url('/logout') ?>" class="btn-logout">Logout</a>
            </div>
            <a href="<?= base_url('/beranda') ?>">Kembali ke Beranda</a>
        </div>
        <?php if (session()->getFlashdata('success')): ?>
            <p style="color:green;"><?= session()->getFlashdata('success'); ?></p>
        <?php endif; ?>

        <form action="<?= base_url('/updateProfil') ?>" method="post">
            <label>Nama:</label><br>
            <input type="text" name="nama_lengkap" value="<?= $users['nama_lengkap']; ?>"><br><br>

            <label>Email:</label><br>
            <input type="email" name="email" value="<?= $users['email']; ?>"><br><br>

            <button type="submit" id="btn-update-profil">Update Profil</button>
        </form>

        <br><br>
    </div>
</body>

</html>