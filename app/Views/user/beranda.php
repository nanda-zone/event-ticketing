<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
</head>

<body>
    <div class="container-2">
        <?= view('templates/user/header'); ?>
        <div class="container-3">
            <div class="bg-blur">
                <div class="header-text">
                    <p>Your Gateway to Unforgettable Events</p>
                    <h1>Book Now! Be There.</h1>
                </div>
            </div>
        </div>

        <div class="kategori-container">
            <?php foreach ($kategori_event as $k) : ?>
                <button class="kategori"><?= esc($k['nama_kategori']) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="event-container">
            <?php foreach ($event as $e) : ?>
                <div class="event-card">
                    <img src="<?= base_url('uploads/event/' . $e['gambar']) ?>" alt="<?= esc($e['nama_event']) ?>" width="200">
                    <div class="event-info">
                        <h4><?= esc($e['nama_event']) ?></h4>
                        <p><?= date('d M Y', strtotime($e['tanggal'])) ?></p>
                        <p><?= esc($e['lokasi']) ?></p>
                        <a href="<?= base_url('event/detail/' . $e['id_event']) ?>" class="btn">Lihat Detail</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>


    </div>
    <?= view('templates/user/footer'); ?>
</body>

</html>