<h2><?= e($judul) ?></h2>
<?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>

<form method="POST" action="sewa_form.php" class="form-box">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <label for="id_penyewa">Penyewa</label>
    <select id="id_penyewa" name="id_penyewa">
        <option value="">-- Pilih penyewa --</option>
        <?php foreach ($daftarPenyewa as $p): ?>
            <option value="<?= e($p['id_penyewa']) ?>" <?= (string) $nilai['id_penyewa'] === (string) $p['id_penyewa'] ? 'selected' : '' ?>>
                <?= e($p['nama_penyewa']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['id_penyewa'])): ?><div class="pesan-field"><?= e($error['id_penyewa']) ?></div><?php endif; ?>

    <label for="id_kamar">Kamar (yang tersedia)</label>
    <select id="id_kamar" name="id_kamar">
        <option value="">-- Pilih kamar --</option>
        <?php foreach ($daftarKamar as $k): ?>
            <option value="<?= e($k['id_kamar']) ?>" <?= (string) $nilai['id_kamar'] === (string) $k['id_kamar'] ? 'selected' : '' ?>>
                Kamar <?= e($k['nomor_kamar']) ?> (<?= e($k['nama_tipe']) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['id_kamar'])): ?><div class="pesan-field"><?= e($error['id_kamar']) ?></div><?php endif; ?>

    <label for="tgl_masuk">Tanggal Masuk</label>
    <input type="date" id="tgl_masuk" name="tgl_masuk" value="<?= e($nilai['tgl_masuk']) ?>">
    <?php if (isset($error['tgl_masuk'])): ?><div class="pesan-field"><?= e($error['tgl_masuk']) ?></div><?php endif; ?>

    <button type="submit" class="btn-simpan">Simpan</button>
    <a href="sewa.php" class="btn-batal">Batal</a>
</form>
