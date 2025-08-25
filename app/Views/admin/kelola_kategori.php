<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/a65e9443e2.js" crossorigin="anonymous"></script>
    <title>Kelola Kategori Event</title>
</head>

<body>
    <div class="wrapper-1">
        <?= view('templates/admin/sidebar'); ?>
        <div class="wrapper-2">
            <?= view('templates/admin/header'); ?>
            <div class="wrapper-3">
                <!-- Tabel Kategori Event -->
                <div class="table-container">
                    <h3>Kelola Kategori Event</h3>

                    <button id="btn-showFormKategori">
                        <i class="fa-solid fa-plus"></i> Kategori
                    </button>

                    <?php if (session()->getFlashdata('error')) : ?>
                        <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
                    <?php endif; ?>

                    <div id="formKategori">
                        <form action="<?= base_url('simpan_kategori') ?>" method="post">
                            <input type="text" name="nama_kategori" placeholder="Nama Kategori" required><br><br>

                            <button type="submit">Simpan</button>
                        </form>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($kategori_event as $k) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($k['nama_kategori']) ?></td>
                                    <td>
                                        <!-- tombol edit -->
                                        <i href="#" class="fa-solid fa-pen-to-square" data-id="<?= $k['id_kategori'] ?>"></i>
                                        <!-- tombol hapus -->
                                        <i href="<?= base_url('hapus_kategori/' . $k['id_kategori']) ?>" class="fa-solid fa-trash-can" onclick="return confirm('Yakin hapus kategori ini?')"></i>
                                    </td>
                                </tr>

                                <!-- Form edit -->
                                <tr id="form-edit-<?= $k['id_kategori'] ?>" class="form-edit-row" style="display:none">
                                    <td colspan="3">
                                        <form action="<?= base_url('update_kategori/' . $k['id_kategori']) ?>" method="post">
                                            <input type="text" name="nama_kategori" value="<?= esc($k['nama_kategori']) ?>" required>
                                            <button type="submit">Simpan Perubahan</button>
                                            <button type="button" class="btn-cancel" data-id="<?= $k['id_kategori'] ?>">Batal</button>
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