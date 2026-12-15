<h2>Data Kamar &amp; Tipe</h2>
<?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>

<a href="kamar_form.php" class="btn-tambah">+ Tambah Kamar</a>

<table>
    <thead>
        <tr><th>No</th><th>Nomor Kamar</th><th>Tipe Kamar</th><th>Harga Sewa</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($daftar as $no => $row): ?>
        <tr>
            <td><?= $no + 1 ?></td>
            <td><?= e($row['nomor_kamar']) ?></td>
            <td><?= e($row['nama_tipe']) ?></td>
            <td><?= e(Tampilan::rupiah($row['harga_sewa'])) ?></td>
            <td class="aksi">
                <a href="kamar_form.php?id=<?= e($row['id_kamar']) ?>">Ubah</a>
                <form method="POST" action="kamar_hapus.php" onsubmit="return confirm('Hapus kamar ini?');">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <input type="hidden" name="id" value="<?= e($row['id_kamar']) ?>">
                    <button type="submit" class="btn-link">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?><tr><td colspan="5">Belum ada data.</td></tr><?php endif; ?>
    </tbody>
</table>
