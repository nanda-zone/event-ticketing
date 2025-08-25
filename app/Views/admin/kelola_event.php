<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/a65e9443e2.js" crossorigin="anonymous"></script>
    <title>Kelola Event</title>
</head>

<body>
    <div class="wrapper-1">
        <?= view('templates/admin/sidebar'); ?>
        <div class="wrapper-2">
            <?= view('templates/admin/header'); ?>
            <div class="wrapper-3">
                <!-- Tabel Event -->
                <div class="table-container">
                    <h3>Kelola Event</h3>

                    <button id="btn-showFormEvent">
                        <i class="fa-solid fa-plus"></i> Event
                    </button>

                    <?php if (session()->getFlashdata('error')) : ?>
                        <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
                    <?php endif; ?>

                    <div id="formEvent">
                        <form action="<?= base_url('simpan_event') ?>" method="post" enctype="multipart/form-data">
                            <input type="text" name="nama_event" placeholder="Nama Event" required><br>
                            <input type="file" name="gambar" accept="image/*" required><br>
                            <select name="id_kategori" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($kategori_event as $k) : ?>
                                    <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                                <?php endforeach ?>
                            </select><br>
                            <input type="number" name="kapasitas" placeholder="kapasitas" required><br>
                            <input type="date" name="tanggal" required><br>
                            <input type="time" name="waktu" required><br>
                            <input type="text" name="lokasi" placeholder="Lokasi" required><br>
                            <input type="number" name="harga" placeholder="Harga" required><br>

                            <button type="submit">Simpan</button>
                        </form>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Event</th>
                                <th>Poster</th>
                                <th>Kategori</th>
                                <th>Kapasitas</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Lokasi</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($event as $e) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($e['nama_event']) ?></td>
                                    <td>
                                        <?php if ($e['gambar']): ?>
                                            <img src="<?= base_url('uploads/event/' . $e['gambar']) ?>" alt="gambar event" width="100">
                                        <?php else: ?>
                                            Tidak ada gambar
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($e['nama_kategori']) ?></td>
                                    <td><?= esc($e['kapasitas']) ?> orang</td>
                                    <td><?= esc($e['tanggal']) ?></td>
                                    <td><?= esc($e['waktu']) ?></td>
                                    <td><?= esc($e['lokasi']) ?></td>
                                    <td>Rp <?= number_format($e['harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <!-- tombol edit -->
                                        <i href="#" class="fa-solid fa-pen-to-square" data-id="<?= $e['id_event'] ?>"></i>
                                        <!-- tombol hapus -->
                                        <i href="<?= base_url('hapus_event/' . $e['id_event']) ?>" class="fa-solid fa-trash-can" onclick="return confirm('Yakin hapus event ini?')"></i>
                                    </td>
                                </tr>

                                <!-- Form edit -->
                                <tr id="form-edit-event-<?= $e['id_event'] ?>" class="form-edit-event" style="display:none">
                                    <td colspan="8">
                                        <form action="<?= base_url('update_event/' . $e['id_event']) ?>" method="post" enctype="multipart/form-data">
                                            <input type="text" name="nama_event" value="<?= esc($e['nama_event']) ?>" required>
                                            <input type="file" name="gambar" accept="image/*">
                                            <!-- dan simpan nama lama di hidden input -->
                                            <input type="hidden" name="gambar_lama" value="<?= esc($e['gambar']) ?>">
                                            <select name="id_kategori" required>
                                                <?php foreach ($kategori_event as $k) : ?>
                                                    <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] == $e['id_kategori'] ? 'selected' : '' ?><?= esc($k['nama_kategori']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <input type="number" name="kapasitas" value="<?= esc($e['kapasitas']) ?>" required>
                                            <input type="date" name="tanggal" value="<?= esc($e['tanggal']) ?>" required>
                                            <input type="time" name="waktu" value="<?= esc($e['waktu']) ?>" required>
                                            <input type="text" name="lokasi" value="<?= esc($e['lokasi']) ?>" required>
                                            <input type="number" name="harga" value="<?= esc($e['harga']) ?>" required>
                                            <button type="submit">Simpan Perubahan</button>
                                            <button type="button" class="btn-cancel-event" data-id="<?= $e['id_event'] ?>">Batal</button>
                                        </form>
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
    <script src="<?= base_url('assets/js/script.js') ?>"></script>
</body>

</html>