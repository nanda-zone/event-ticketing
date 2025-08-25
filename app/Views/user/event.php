<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event</title>
</head>

<body>
    <div class="container-2">
        <?= view('templates/user/header'); ?>
        <div class="container-color">
            <?php foreach ($event as $e): ?>
                <div class="event-catalog">
                    <img src="<?= base_url('uploads/event/' . $e['gambar']) ?>" width="200" alt="Gambar Event">
                    <div class="event-catalog-info">
                        <h2><?= esc($e['nama_event']) ?></h2>
                        <p><strong>Tanggal:</strong> <?= $e['tanggal'] ?></p>
                        <p><strong>Lokasi:</strong> <?= $e['lokasi'] ?></p>
                        <p><strong>Kategori:</strong> <?= $e['nama_kategori'] ?></p>
                        <a href="<?= base_url('event/detail/' . $e['id_event']) ?>" class="btn">Lihat Detail</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?= view('templates/user/footer'); ?>
    <script src="assets/js/script.js"></script>
</body>

</html>