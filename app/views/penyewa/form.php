<h2><?= e($judul) ?></h2>
<?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>

<form method="POST" action="penyewa_form.php" class="form-box">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

    <label for="nama_penyewa">Nama Penyewa</label>
    <input type="text" id="nama_penyewa" name="nama_penyewa" maxlength="100" value="<?= e($nilai['nama_penyewa']) ?>">
    <?php if (isset($error['nama_penyewa'])): ?><div class="pesan-field"><?= e($error['nama_penyewa']) ?></div><?php endif; ?>

    <label for="jenis_penyewa">Jenis Penyewa</label>
    <select id="jenis_penyewa" name="jenis_penyewa">
        <option value="">-- Pilih jenis --</option>
        <?php foreach ($daftarJenis as $j): ?>
            <option value="<?= e($j) ?>" <?= $nilai['jenis_penyewa'] === $j ? 'selected' : '' ?>><?= e($j) ?></option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($error['jenis_penyewa'])): ?><div class="pesan-field"><?= e($error['jenis_penyewa']) ?></div><?php endif; ?>

    <label for="jenis_kelamin">Jenis Kelamin</label>
    <select id="jenis_kelamin" name="jenis_kelamin">
        <option value="">-- Pilih jenis kelamin --</option>
        <option value="L" <?= ($nilai['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>
            Laki-laki
        </option>
        <option value="P" <?= ($nilai['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>
            Perempuan
        </option>
    </select>
    <?php if (isset($error['jenis_kelamin'])): ?>
        <div class="pesan-field"><?= e($error['jenis_kelamin']) ?></div>
    <?php endif; ?>    

    <label for="no_hp">Nomor HP</label>
    <input type="text" id="no_hp" name="no_hp" maxlength="20" value="<?= e($nilai['no_hp']) ?>">
    <?php if (isset($error['no_hp'])): ?><div class="pesan-field"><?= e($error['no_hp']) ?></div><?php endif; ?>

    <label for="no_identitas">Nomor Identitas (KTP/NIM)</label>
    <input type="text" id="no_identitas" name="no_identitas" maxlength="30" value="<?= e($nilai['no_identitas']) ?>">
    <?php if (isset($error['no_identitas'])): ?><div class="pesan-field"><?= e($error['no_identitas']) ?></div><?php endif; ?>

    <button type="submit" class="btn-simpan">Simpan</button>
    <a href="penyewa.php" class="btn-batal">Batal</a>
</form>
