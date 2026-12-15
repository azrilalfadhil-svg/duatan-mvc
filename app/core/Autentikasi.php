<?php
// Mengatur login, logout, session, token CSRF, dan pemeriksaan hak akses.
class Autentikasi
{
    private $penggunaModel;

    public function __construct(PenggunaModel $penggunaModel)
    {
        $this->penggunaModel = $penggunaModel;

        if (session_status() !== PHP_SESSION_ACTIVE) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.cookie_httponly', '1');
            session_start();
        }
    }

    public function login(string $username, string $password): bool
    {
        $data = $this->penggunaModel->cariByUsername($username);

        if ($data === null || !password_verify($password, $data['password'])) {
            return false;
        }

        session_regenerate_id(true);
        unset($data['password']);
        $_SESSION['pengguna'] = $data;
        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public function pengguna(): ?Pengguna
    {
        if (!isset($_SESSION['pengguna']) || !is_array($_SESSION['pengguna'])) {
            return null;
        }
        return Pengguna::buat($_SESSION['pengguna']);
    }

    public function wajibLogin(): void
    {
        if ($this->pengguna() === null) {
            header('Location: login.php');
            exit;
        }
    }

    public function tolak(string $pesan): void
    {
        http_response_code(403);
        exit($pesan);
    }

    // Token CSRF: dipasang di setiap form POST agar request tidak bisa dipalsukan dari situs lain.
    public function tokenCsrf(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public function cocokCsrf($token): bool
    {
        return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
    }
}
