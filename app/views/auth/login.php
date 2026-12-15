<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Duatan Guest House</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Login Admin</h2>
            <?php if ($error !== ''): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
            <form method="POST" action="login.php">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="text" name="username" placeholder="Username" value="<?= e($username) ?>" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Masuk</button>
            </form>
            <p class="kembali"><a href="index.php">&larr; Kembali ke beranda</a></p>
        </div>
    </div>
</body>
</html>
