<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($event['nama_event']) ?> - Detail Event</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style-beranda-user.css') ?>">
</head>

<body>
    <div class="header-detail-page">
        <h3>Detail Event</h3>
    </div>
    <div class="event-detail">
        <div class="top-detail-container">
            <h1><?= esc($event['nama_event']) ?></h1>
            <a href="<?= base_url('/event') ?>">Kembali ke Menu Event</a>
        </div>
        <div class="event-detail-container">
            <div class="event-img">
                <img src="<?= base_url('uploads/event/' . $event['gambar']) ?>" width="400" alt="Gambar Event">
            </div>
            <div class="event-detail-info">
                <p><strong>Tanggal:</strong> <?= date('d M Y', strtotime($event['tanggal'])) ?></p>
                <p><strong>Waktu:</strong> <?= substr($event['waktu'], 0, 5) ?></p>
                <p><strong>Lokasi:</strong> <?= $event['lokasi'] ?></p>
                <p><strong>Kapasitas:</strong> <?= $event['kapasitas'] ?> orang</p>
                <p><strong>Harga:</strong> Rp <?= number_format($event['harga']) ?></p>
                <p><strong>Kategori:</strong> <?= $event['nama_kategori'] ?></p>
                <p class="terjual"><strong>Terjual:</strong> <?= $event['terjual'] ?> tiket</p>

                <?php if ($event['terjual'] >= $event['kapasitas']) : ?>
                    <p class="sold-out-indicator">❌ Tiket Sold Out</p>
                <?php endif; ?>

                <?php if ($event['terjual'] < $event['kapasitas']) : ?>
                    <button id="btnPesanTiket" class="btn-pesan">Pesan Tiket</button>
                <?php else: ?>
                    <button class="btn-pesan" disabled style="background-color: grey; cursor: not-allowed;">Tiket Sold Out</button>
                <?php endif; ?>

                <div id="formPemesanan" class="form-pesan">
                    <form action="<?= base_url('simpan_pemesanan') ?>" method="post">
                        <input type="hidden" name="id_event" value="<?= $event['id_event']; ?>">

                        <input type="number" name="jumlah_tiket" required placeholder="Jumlah Tiket" min="1" max="<?= $event['kapasitas'] - $event['terjual'] ?>">

                        <button class="btn-submit" type="submit">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= base_url('assets/js/script-beranda-user.js') ?>"></script>
</body>

</html>