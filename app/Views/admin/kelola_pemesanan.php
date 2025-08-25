<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/a65e9443e2.js" crossorigin="anonymous"></script>
    <title>Kelola Pemesanan</title>
</head>

<body>
    <div class="wrapper-1">
        <?= view('templates/admin/sidebar'); ?>
        <div class="wrapper-2">
            <?= view('templates/admin/header'); ?>
            <div class="wrapper-3">
                <!-- Tabel Pemesanan -->
                <div class="table-container">
                    <h3>Kelola Pemesanan</h3>

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pembeli</th>
                                <th>Event</th>
                                <th>Jumlah Tiket</th>
                                <th>Total Harga</th>
                                <th>Status Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($pemesanan as $p) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($p['nama_pembeli']) ?></td>
                                    <td><?= esc($p['nama_event']) ?></td>
                                    <td><?= esc($p['jumlah_tiket']) ?> orang</td>
                                    <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <form action="<?= base_url('ubah_status_pembayaran/' . $p['id_pemesanan']) ?>" method="post" style="display: flex; gap:4px">
                                            <span class="status <?= $p['status_pembayaran'] ?>">
                                                <?= ucfirst($p['status_pembayaran']) ?>
                                            </span>
                                            <select name="status_pembayaran" class="select-status">
                                                <option value="pending" <?= $p['status_pembayaran'] == 'pending' ? 'selected' : '' ?>>pending</option>
                                                <option value="success" <?= $p['status_pembayaran'] == 'success' ? 'selected' : '' ?>>success</option>
                                                <option value="cancel" <?= $p['status_pembayaran'] == 'cancel' ? 'selected' : '' ?>>cancel</option>
                                            </select>
                                            <button id="ceklis-status" type="submit">
                                                <i class="fa-solid fa-check"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <!-- tombol hapus -->
                                        <i href="<?= base_url('hapus_pemesanan/' . $p['id_pemesanan']) ?>" class="fa-solid fa-trash-can" onclick="return confirm('Yakin hapus pemesanan ini?')"></i>
                                    </td>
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