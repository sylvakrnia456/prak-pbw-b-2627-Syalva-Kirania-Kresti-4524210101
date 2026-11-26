
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 40px;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        h2 {
            color: #243b53;
            margin-top: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-tambah {
            background: #2563eb;
        }

        .btn-edit {
            background: #f59e0b;
        }

        .btn-hapus {
            background: #dc2626;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #eaf1ff;
            color: #243b53;
            padding: 14px 12px;
            text-align: left;
        }

        td {
            padding: 13px 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:hover {
            background: #f8faff;
        }

        .aksi {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .aksi form {
            margin: 0;
        }

        .status {
            background: #dcfce7;
            color: #166534;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .status-nonaktif {
            background: #fee2e2;
            color: #991b1b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Data Mahasiswa</h2>
        <a href="/mahasiswa/tambah" class="btn btn-tambah">
            + Tambah Mahasiswa
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="success">
            <?= esc(session()->getFlashdata('success')); ?>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Prodi</th>
                    <th>Angkatan</th>
                    <th>IPK</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($mahasiswa)) : ?>
                    <?php $no = 1; ?>

                    <?php foreach ($mahasiswa as $mhs) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= esc($mhs['nim']); ?></td>
                            <td><?= esc($mhs['nama']); ?></td>
                            <td><?= esc($mhs['email']); ?></td>
                            <td><?= esc($mhs['prodi']); ?></td>
                            <td><?= esc($mhs['angkatan']); ?></td>
                            <td><?= esc($mhs['ipk']); ?></td>

                            <td>
                                <?php if ($mhs['status'] == 'Aktif') : ?>
                                    <span class="status">Aktif</span>
                                <?php else : ?>
                                    <span class="status status-nonaktif">Nonaktif</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="aksi">
                                    <a href="/mahasiswa/edit/<?= $mhs['id']; ?>"
                                       class="btn btn-edit">Edit</a>

                                    <form action="/mahasiswa/hapus/<?= $mhs['id']; ?>"
                                          method="post"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                        <?= csrf_field(); ?>

                                        <button type="submit" class="btn btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else : ?>
                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
