 -<?php
// Controller login dan logout.
class AuthController extends Controller
{
    public function login(): void
    {
        if ($this->autentikasi->pengguna() !== null) {
            $this->alihkan('dashboard.php');
        }

        $error = '';
        $username = '';

        if ($this->adalahPost()) {
            $this->periksaCsrf();
            $username = (isset($_POST['username']) && is_string($_POST['username'])) ? trim($_POST['username']) : '';
            $password = (isset($_POST['password']) && is_string($_POST['password'])) ? $_POST['password'] : '';

            try {
                if ($username === '' || $password === '') {
                    $error = 'Username dan password wajib diisi.';
                } elseif ($this->autentikasi->login($username, $password)) {
                    $this->alihkan('dashboard.php');
                } else {
                    $error = 'Username atau password salah.';
                }
            } catch (PDOException $e) {
                error_log('[login] ' . $e->getMessage());
                $error = 'Terjadi masalah pada server. Silakan coba lagi nanti.';
            }
        }

        $this->tampilPolos('auth/login', compact('error', 'username'));
    }

    public function logout(): void
    {
        $this->wajibPost('dashboard.php');
        $this->autentikasi->logout();
        $this->alihkan('index.php');
    }
}
