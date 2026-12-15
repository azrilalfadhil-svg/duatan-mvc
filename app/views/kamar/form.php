<h2><?= e($judul) ?></h2>
<?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>

<?php if ($tampilForm): ?>
<form method="POST" action="<?= e($urlAksi) ?>" class="form-box">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <label for="nomor_kamar">Nomor Kamar</label>
    <input type="text" id="nomor_kamar" name="nomor_kamar" maxlength="10" value="<?= e($nilai['nomor_kamar']) ?>">
    <?php if (isset($error['nomor_kamar'])): ?><div class="pesan-field"><?= e($error['nomor_kamar']) ?></div><?php endif; ?>

    <label for="id_tipe">Tipe Kamar</label>
    <select id="id_tipe" name="id_tipe">
        <option value="">-- Pilih tipe --</option>
        <?php foreach ($daftarTipe as $t): ?>
            <option value="<?= e($t['id_tipe']) ?>" <?= (string) $nilai['id_tipe'] === (string) $t['id_tipe'] ? 'selected' : '' ?>>
                <?= e($t['nama_tipe']) ?> (<?= e(Tampilan::rupiah($t['harga_standar'])) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['id_tipe'])): ?><div class="pesan-field"><?= e($error['id_tipe']) ?></div><?php endif; ?>

    <label for="harga_sewa">Harga Sewa per Bulan (Rp)</label>
    <input type="text" id="harga_sewa" name="harga_sewa" inputmode="numeric" value="<?= e($nilai['harga_sewa']) ?>">
    <?php if (isset($error['harga_sewa'])): ?><div class="pesan-field"><?= e($error['harga_sewa']) ?></div><?php endif; ?>

    <button type="submit" class="btn-simpan"><?= $ubah ? 'Simpan Perubahan' : 'Simpan' ?></button>
    <a href="kamar.php" class="btn-batal">Batal</a>
</form>
<?php else: ?>
    <a href="kamar.php" class="btn-batal">Kembali</a>
<?php endif; ?>
