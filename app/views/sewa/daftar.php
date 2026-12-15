<h2>Data Transaksi Sewa</h2>
<?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>

<a href="sewa_form.php" class="btn-tambah">+ Tambah Sewa</a>

<table>
    <thead>
        <tr><th>ID Sewa</th><th>Nama Penyewa</th><th>Kamar</th><th>Tgl Masuk</th><th>Tgl Keluar</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($daftar as $row): ?>
        <tr>
            <td><?= e($row['id_sewa']) ?></td>
            <td><?= e($row['nama_penyewa']) ?></td>
            <td>Kamar <?= e($row['nomor_kamar']) ?></td>
            <td><?= e(Tampilan::tanggal($row['tgl_masuk'])) ?></td>
            <td><?= e(Tampilan::tanggal($row['tgl_keluar'])) ?></td>
            <?php if ($row['tgl_keluar'] === null): ?>
                <td><span class="badge-aktif">Aktif / Menyewa</span></td>
                <td>
                    <form method="POST" action="sewa_selesai.php" onsubmit="return confirm('Akhiri sewa ini?');">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="id" value="<?= e($row['id_sewa']) ?>">
                        <button type="submit" class="btn-kecil">Selesaikan</button>
                    </form>
                </td>
            <?php else: ?>
                <td><span class="badge-selesai">Selesai</span></td>
                <td>-</td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?><tr><td colspan="7">Belum ada data.</td></tr><?php endif; ?>
    </tbody>
</table>
