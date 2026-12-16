<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Duatan Guest House</title><link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="publik">
<?php
$foto = function (string $file, string $label): string {
    return is_file('images/' . $file)
        ? '<img class="foto" src="images/' . e($file) . '" alt="' . e($label) . '">'
        : '<div class="foto">' . e($label) . '</div>';
};
$cari = trim((string) ($_GET['q'] ?? ''));
$hasil = array_filter($daftarTipe, fn($t) => $cari === ''
    || stripos($t['nama_tipe'] . ' ' . $t['fasilitas_kamar'], $cari) !== false);
?>
<nav class="navbar">
    <div class="logo"><span>DUATAN</span> GUEST HOUSE</div>
    <ul class="nav-links">
        <li><a href="index.php">Beranda</a></li><li><a href="#kamar">Fasilitas</a></li>
        <li><a href="#harga">Harga</a></li><li><a href="login.php" class="btn-login">Login Admin</a></li>
    </ul>
</nav>
<header class="hero">
    <h1>Kost Nyaman di Sakai, Balikpapan</h1>
    <p>33 kamar, 3 tipe, lengkap dengan gym, dapur bersama, parkir luas, dan CCTV.</p>
    <form class="cari" action="index.php#kamar">
        <input name="q" value="<?= e($cari) ?>" placeholder="Cari tipe kamar / fasilitas">
        <button>Cari</button>
    </form>
</header>
<section class="blok" id="kamar">
    <h2>Fasilitas &amp; Kamar</h2>
    <?php if ($pesanError !== ''): ?><div class="alert alert-error"><?= e($pesanError) ?></div><?php endif; ?>
    <?php if (!$hasil): ?><p>Tidak ada tipe yang cocok. <a href="index.php#kamar">Tampilkan semua</a></p><?php endif; ?>
    <div class="grid">
        <?php foreach ($hasil as $t): ?>
            <div class="kartu"><?= $foto((string) $t['gambar'], 'Foto ' . $t['nama_tipe']) ?>
                <h3>Kamar <?= e($t['nama_tipe']) ?></h3><p><?= e($t['fasilitas_kamar']) ?></p></div>
        <?php endforeach; ?>
        <div class="kartu">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 10px;">
                <img src="images/Gym.jpeg"
                    alt="Gym"
                    class="foto"
                    style="height: 110px; margin-bottom: 0;">
                
                <img src="images/Dapur%20bersama.png"
                    alt="Dapur Bersama"
                    class="foto"
                    style="height: 110px; margin-bottom: 0;">
            </div>
            
            <h3>Gym &amp; Dapur Bersama</h3>
            <p>Fasilitas bersama penghuni</p>
        </div>
    </div>
</section>
<section class="blok tentang">
    <?php if (is_file('images/tur.mp4')): ?><video class="foto" src="images/tur.mp4" controls></video>
    <?php else: ?><div class="foto video">Video tur kost</div><?php endif; ?>
    <div>
        <h2>Tentang Duatan Guest House</h2>
        <p>Jl. Duatan B, Sakai, Balikpapan. Maksimal 2 orang per kamar, listrik tidak termasuk, tanpa deposit. Booking paling lambat 5 hari sebelum menempati kamar.</p>
        <p><strong>Gym, dapur bersama, parkir luas, CCTV</strong></p>
    </div>
</section>
<section class="blok" id="harga">
    <h2>Harga per Bulan</h2>
    <div class="grid tiga">
        <?php foreach ($daftarTipe as $t): ?>
            <div class="kartu harga"><h3><?= e($t['nama_tipe']) ?></h3>
                <strong><?= e(Tampilan::rupiah($t['harga_standar'])) ?></strong>
                <p><?= e($t['fasilitas_kamar']) ?></p></div>
        <?php endforeach; ?>
    </div>
</section>
</body>
</html>
