<h2>Data Penyewa</h2>

<?php if ($pesanError !== ''): ?>
    <div class="alert alert-error">
        <?= e($pesanError) ?>
    </div>
<?php endif; ?>

<a href="penyewa_form.php" class="btn-tambah">
    + Tambah Penyewa
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Penyewa</th>
            <th>Jenis</th>
            <th>Jenis Kelamin</th>
            <th>No. HP</th>
            <th>No. Identitas</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($daftar as $row): ?>
            <tr>
                <td><?= e($row['id_penyewa']) ?></td>

                <td><?= e($row['nama_penyewa']) ?></td>

                <td><?= e($row['jenis_penyewa']) ?></td>

                <td>
                    <?= e(
                        ($row['jenis_kelamin'] ?? '') === 'L'
                        ? 'Laki-laki'
                        : (($row['jenis_kelamin'] ?? '') === 'P'
                            ? 'Perempuan'
                            : '-')
                    ) ?>
                </td>

                <td><?= e($row['no_hp']) ?></td>

                <td><?= e($row['no_identitas']) ?></td>

                <td>
                    <form method="POST"
                          action="penyewa_hapus.php"
                          onsubmit="return confirm('Yakin ingin menghapus penyewa ini?')">

                        <input type="hidden"
                               name="id_penyewa"
                               value="<?= e($row['id_penyewa']) ?>">

                        <input type="hidden"
                               name="csrf"
                               value="<?= e($csrf) ?>">

                        <button type="submit" class="btn-hapus">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (!$daftar): ?>
            <tr>
                <td colspan="7">Belum ada data.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
