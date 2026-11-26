
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
</head>
<body>

    <h2>Edit Data Mahasiswa</h2>

    <?php if (session()->getFlashdata('errors')) : ?>
        <ul style="color: red;">
            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="/mahasiswa/update/<?= $mahasiswa['id']; ?>" method="post">
        <?= csrf_field(); ?>

        <label>NIM</label><br>
        <input type="text" name="nim"
            value="<?= esc(old('nim', $mahasiswa['nim'])); ?>" required>
        <br><br>

        <label>Nama</label><br>
        <input type="text" name="nama"
            value="<?= esc(old('nama', $mahasiswa['nama'])); ?>" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email"
            value="<?= esc(old('email', $mahasiswa['email'])); ?>" required>
        <br><br>

        <label>Program Studi</label><br>
        <input type="text" name="prodi"
            value="<?= esc(old('prodi', $mahasiswa['prodi'])); ?>" required>
        <br><br>

        <label>Angkatan</label><br>
        <input type="number" name="angkatan"
            value="<?= esc(old('angkatan', $mahasiswa['angkatan'])); ?>" required>
        <br><br>

        <label>IPK</label><br>
        <input type="number" name="ipk" step="0.01" min="0" max="4"
            value="<?= esc(old('ipk', $mahasiswa['ipk'])); ?>" required>
        <br><br>

        <label>Status</label><br>
        <select name="status" required>
            <option value="Aktif"
                <?= old('status', $mahasiswa['status']) == 'Aktif' ? 'selected' : ''; ?>>
                Aktif
            </option>
            <option value="Nonaktif"
                <?= old('status', $mahasiswa['status']) == 'Nonaktif' ? 'selected' : ''; ?>>
                Nonaktif
            </option>
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="/mahasiswa">Kembali</a>
    </form>

</body>
</html>
