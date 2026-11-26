
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        form {
            max-width: 500px;
        }
        label {
            display: block;
            margin-top: 12px;
        }
        input, select {
            width: 100%;
            padding: 9px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            padding: 10px 16px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

    <h2>Tambah Data Mahasiswa</h2>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="error">
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <p><?= esc($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="/mahasiswa/simpan" method="post">
        <?= csrf_field(); ?>

        <label>NIM</label>
        <input type="text" name="nim" value="<?= old('nim'); ?>" required>

        <label>Nama</label>
        <input type="text" name="nama" value="<?= old('nama'); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= old('email'); ?>" required>

        <label>Program Studi</label>
        <input type="text" name="prodi" value="<?= old('prodi'); ?>" required>

        <label>Angkatan</label>
        <input type="number" name="angkatan" value="<?= old('angkatan'); ?>" required>

        <label>IPK</label>
        <input type="number" name="ipk" min="0" max="4" step="0.01" value="<?= old('ipk'); ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>

        <button type="submit">Simpan</button>
    </form>

    <p><a href="/mahasiswa">Kembali ke daftar mahasiswa</a></p>

</body>
</html>
