<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
    <div class="box">
        <h2>YesTwoday</h2>
        <p>Biar Gak Ketinggalan Event, Daftar Dulu Yuk!</p>

        <?php if (session()->getFlashdata('errors')) : ?>
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>

        <form action="<?= base_url('save-register') ?>" method="post">
            <input type="text" name="username" placeholder="Username" value="<?= old('username') ?>"><br>
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="<?= old('nama_lengkap') ?>"><br>
            <input type="email" name="email" placeholder="Email" value="<?= old('email') ?>"><br>
            <input type="password" name="password" placeholder="Password"><br>
            <button type="submit">Daftar</button>
        </form>

        <p>Sudah punya akun? <a href="<?= base_url('login') ?>">Login di sini</a></p>
    </div>
</body>

</html>