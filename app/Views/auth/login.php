<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>
    <div class="box">
        <h2>YesTwoday</h2>
        <p>Masuk untuk Akses Event Favorit Tanpa Batas!</p>

        <?php if (session()->getFlashdata('error')) : ?>
            <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>

        <p>Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
    </div>
</body>

</html>