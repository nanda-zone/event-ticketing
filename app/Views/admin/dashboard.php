<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
</head>

<body>
    <div class="wrapper-1">
        <?= view('templates/admin/sidebar'); ?>
        <div class="wrapper-2">
            <?= view('templates/admin/header'); ?>
            <div class="wrapper-3">
                <!-- Statistik Ringkas -->
                <div class="stats-container">
                    <div class="stat-box">
                        <h3>Jumlah Event</h3>
                        <p><?= $jumlah_event ?></p>
                    </div>
                    <div class="stat-box">
                        <h3>Total Pemesanan</h3>
                        <p><?= $total_pemesanan ?></p>
                    </div>
                    <div class="stat-box">
                        <h3>Jumlah User</h3>
                        <p><?= $jumlah_user ?></p>
                    </div>
                    <div class="stat-box">
                        <h3>Kategori Event</h3>
                        <p><?= $jumlah_kategori ?></p>
                    </div>
                </div>

                <!-- Tabel Pemesanan Terbaru -->
                <div class="table-container">
                    <h3>Pemesanan Terbaru</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pembeli</th>
                                <th>Event</th>
                                <th>Jumlah Tiket</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($pemesanan_terbaru as $pesanan) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $pesanan['nama_pembeli'] ?></td>
                                    <td><?= $pesanan['nama_event'] ?></td>
                                    <td><?= $pesanan['jumlah_tiket'] ?></td>
                                    <td>Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></td>
                                    <td><?= $pesanan['status_pembayaran'] ?></td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?= view('templates/admin/footer'); ?>
</body>

</html>