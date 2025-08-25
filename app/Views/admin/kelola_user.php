<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/a65e9443e2.js" crossorigin="anonymous"></script>
    <title>Kelola User</title>
</head>

<body>
    <div class="wrapper-1">
        <?= view('templates/admin/sidebar'); ?>
        <div class="wrapper-2">
            <?= view('templates/admin/header'); ?>
            <div class="wrapper-3">
                <!-- Tabel User -->
                <div class="table-container">
                    <h3>Kelola User</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($users as $user) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($user['username']) ?></td>
                                    <td><?= esc($user['nama_lengkap']) ?></td>
                                    <td><?= esc($user['email']) ?></td>
                                    <td>
                                        <!-- tombol hapus -->
                                        <i class="fa-solid fa-trash-can" href="<?= base_url('hapus_user/' . $user['id_user']) ?>" onclick="return confirm('Yakin hapus user ini?')"></i>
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