
<h2><?= e($judul) ?></h2>
<?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>

<form method="POST" action="pembayaran_form.php" class="form-box" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <label for="id_sewa">Sewa (penyewa, kamar, sisa tagihan)</label>
    <select id="id_sewa" name="id_sewa">
        <option value="">-- Pilih sewa --</option>
        <?php foreach ($daftarSewa as $s): ?>
            <option value="<?= e($s['id_sewa']) ?>" <?= (string) $nilai['id_sewa'] === (string) $s['id_sewa'] ? 'selected' : '' ?>>
                <?= e($s['id_sewa']) ?> - <?= e($s['nama_penyewa']) ?>, Kamar <?= e($s['nomor_kamar']) ?> (sisa <?= e(Tampilan::rupiah($s['sisa'])) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['id_sewa'])): ?><div class="pesan-field"><?= e($error['id_sewa']) ?></div><?php endif; ?>

    <label for="jenis_pembayaran">Jenis Pembayaran</label>
    <select id="jenis_pembayaran" name="jenis_pembayaran">
        <option value="">-- Pilih jenis --</option>
        <?php foreach ($daftarJenis as $j): ?>
            <option value="<?= e($j) ?>" <?= $nilai['jenis_pembayaran'] === $j ? 'selected' : '' ?>><?= e($j) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['jenis_pembayaran'])): ?><div class="pesan-field"><?= e($error['jenis_pembayaran']) ?></div><?php endif; ?>

    <label for="jumlah_bayar">Jumlah Bayar (Rp)</label>
    <input type="text" id="jumlah_bayar" name="jumlah_bayar" inputmode="numeric" value="<?= e($nilai['jumlah_bayar']) ?>">
    <?php if (isset($error['jumlah_bayar'])): ?><div class="pesan-field"><?= e($error['jumlah_bayar']) ?></div><?php endif; ?>

    <label for="bukti_transfer">Bukti Transfer</label>
    <input
        type="file"
        id="bukti_transfer"
        name="bukti_transfer"
        accept=".jpg,.jpeg,.png,.pdf"
        required
    >
    <?php if (isset($error['bukti_transfer'])): ?>
        <div class="pesan-field"><?= e($error['bukti_transfer']) ?></div>
    <?php endif; ?>

    <p class="catatan">DP harus lebih kecil dari sisa tagihan. Pelunasan harus sama dengan sisa tagihan.</p>

    <button type="submit" class="btn-simpan">Simpan</button>
    <a href="pembayaran.php" class="btn-batal">Batal</a>
</form>
