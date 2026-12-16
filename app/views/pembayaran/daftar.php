
<h2>Data Pembayaran Masuk</h2>
<?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>

<a href="pembayaran_form.php" class="btn-tambah">+ Catat Pembayaran</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tgl Bayar</th>
            <th>Penyewa</th>
            <th>Kamar</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Bukti Transfer</th>
            <th>Status</th>
            <th>Diproses Oleh</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($daftar as $row): ?>
        <tr>
            <td><?= e($row['id_pembayaran']) ?></td>
            <td><?= e(Tampilan::tanggalWaktu($row['tgl_bayar'])) ?></td>
            <td><?= e($row['nama_penyewa']) ?></td>
            <td>Kamar <?= e($row['nomor_kamar']) ?></td>
            <td><?= e($row['jenis_pembayaran']) ?></td>
            <td><?= e(Tampilan::rupiah($row['jumlah_bayar'])) ?></td>
            <td>
                <?php if (!empty($row['bukti_transfer'])): ?>
                    <a href="pembayaran_bukti.php?id=<?= urlencode($row['id_pembayaran']) ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        Lihat Bukti
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td>
                <?php if ($row['status'] === 'Pending'): ?>
                    <span class="status-pending">Pending</span>
                <?php elseif ($row['status'] === 'Terverifikasi'): ?>
                    <span class="status-verif">Terverifikasi</span>
                <?php else: ?>
                    <span class="status-tolak">Ditolak</span>
                <?php endif; ?>
            </td>
            <td><?= e($row['nama_admin'] ?? '-') ?></td>
            <td class="aksi">
                <?php if ($row['status'] === 'Pending'): ?>
                    <form method="POST" action="pembayaran_verifikasi.php">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <input type="hidden" name="id" value="<?= e($row['id_pembayaran']) ?>">
                        <button type="submit" name="keputusan" value="Terverifikasi" class="btn-verif">Verifikasi</button>
                        <button type="submit" name="keputusan" value="Ditolak" class="btn-tolak" onclick="return confirm('Tolak pembayaran ini?');">Tolak</button>
                    </form>
                <?php else: ?>
                    Selesai
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>

        <?php if (!$daftar): ?>
            <tr><td colspan="10">Belum ada data.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
