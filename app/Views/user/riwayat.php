<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/a65e9443e2.js" crossorigin="anonymous"></script>
    <title>Riwayat</title>
</head>

<body>
    <div class="container-2">
        <?= view('templates/user/header'); ?>
        <div class="container-color">
            <?php if (empty($riwayat)): ?>
                <p>Tidak ada riwayat pemesanan tiket.</p>
            <?php else: ?>
                <?php foreach ($riwayat as $r): ?>
                    <div class="tiket-box">
                        <div class="tiket-box-col-1">
                            <h3><?= esc($r['nama_event']) ?></h3>
                            <p>Tanggal: <?= esc($r['tanggal']) ?></p>
                            <p>Jumlah Tiket: <?= esc($r['jumlah_tiket']) ?></p>
                            <p>Total: Rp<?= number_format($r['total_harga'], 0, ',', '.') ?></p>
                            <p>Status: <span class="badge badge-success"><?= esc($r['status_pembayaran']) ?></span></p>
                        </div>
                        <div class="tiket-box-col-2">
                            <?php if (strtolower($r['status_pembayaran']) == 'success') : ?>
                                <a href="<?= base_url('user/tiket_pdf/' . $r['id_pemesanan']) ?>" class="fa-solid fa-download"></a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?= view('templates/user/footer'); ?>
    <script src="assets/js/script.js"></script>
</body>

</html>