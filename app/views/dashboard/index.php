<h2>Dashboard</h2>
<?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>
<div class="stats-grid">
    <?php foreach ([
        'Kamar terisi' => (int) $ringkasan['terisi'] . ' / ' . (int) $ringkasan['totalKamar'],
        'Pendapatan bulan ini' => Tampilan::rupiah($ringkasan['pemasukan']),
        'Jatuh tempo ≤ 7 hari' => (int) $ringkasan['jatuhTempo'],
        'Bukti menunggu' => (int) $ringkasan['pending'],
    ] as $label => $nilai): ?>
        <div class="stat-card"><h3><?= e($label) ?></h3><div class="number"><?= e($nilai) ?></div></div>
    <?php endforeach; ?>
</div>
<h3>Verifikasi bukti pembayaran</h3>
<table>
    <tr><th>Penyewa</th><th>Kamar</th><th>Jumlah</th><th>Bukti</th><th>Status</th></tr>
    <?php foreach ($ringkasan['daftar'] as $b): ?>
        <tr><td><?= e($b['nama_penyewa']) ?></td><td><?= e($b['nomor_kamar']) ?></td>
            <td><?= e(Tampilan::rupiah($b['jumlah_bayar'])) ?></td><td><?= e($b['bukti_transfer'] ?: '-') ?></td>
            <td><span class="<?= $b['status'] === 'Pending' ? 'status-pending' : ($b['status'] === 'Ditolak' ? 'status-tolak' : 'status-verif') ?>"><?= e($b['status']) ?></span></td></tr>
    <?php endforeach; ?>
</table>
<p class="catatan"><a href="pembayaran.php">Buka menu Pembayaran untuk memverifikasi</a></p>
