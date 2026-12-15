<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> - Admin Duatan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="admin">
    <div class="sidebar">
        <h2>Admin Duatan</h2>
        <?php
        $menu = [
            'dashboard'  => ['dashboard.php', 'Dashboard'],
            'kamar'      => ['kamar.php', 'Kamar & Tipe'],
            'penyewa'    => ['penyewa.php', 'Penyewa'],
            'sewa'       => ['sewa.php', 'Sewa'],
            'pembayaran' => ['pembayaran.php', 'Pembayaran'],
        ];
        foreach ($menu as $kunci => $m): ?>
            <a href="<?= e($m[0]) ?>" class="<?= $menuAktif === $kunci ? 'active' : '' ?>"><?= e($m[1]) ?></a>
        <?php endforeach; ?>

        <div class="sidebar-user">
            <?= e($namaPengguna) ?><br><small><?= e($rolePengguna) ?></small>
            <form method="POST" action="logout.php">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <?php if ($pesanFlash): ?>
            <div class="alert alert-<?= e($pesanFlash['jenis']) ?>"><?= e($pesanFlash['teks']) ?></div>
        <?php endif; ?>
