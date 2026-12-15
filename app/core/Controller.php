<?php
// Class induk semua Controller: memeriksa izin, memanggil Model, lalu memilih View.
abstract class Controller
{
    protected $aplikasi;
    protected $autentikasi;

    public function __construct(Aplikasi $aplikasi)
    {
        $this->aplikasi = $aplikasi;
        $this->autentikasi = $aplikasi->autentikasi();
    }

    // Menampilkan View di dalam layout admin (menu samping).
    protected function tampil(string $namaView, array $data = []): void
    {
        $pengguna = $this->autentikasi->pengguna();

        $data['namaPengguna'] = $pengguna !== null ? $pengguna->getNama() : '';
        $data['rolePengguna'] = $pengguna !== null ? $pengguna->getRole() : '';
        $data['menuAktif'] = $data['menuAktif'] ?? '';
        $data['csrf'] = $this->autentikasi->tokenCsrf();
        $data['pesanFlash'] = $_SESSION['pesan'] ?? null;
        unset($_SESSION['pesan']);

        extract($data);
        include __DIR__ . '/../views/layout/atas.php';
        include __DIR__ . '/../views/' . $namaView . '.php';
        include __DIR__ . '/../views/layout/bawah.php';
    }

    // Menampilkan View tanpa layout (halaman login dan beranda).
    protected function tampilPolos(string $namaView, array $data = []): void
    {
        $data['csrf'] = $this->autentikasi->tokenCsrf();
        extract($data);
        include __DIR__ . '/../views/' . $namaView . '.php';
    }

    // Pesan sekali tampil (flash), ditampilkan di halaman berikutnya.
    protected function pesan(string $jenis, string $teks): void
    {
        $_SESSION['pesan'] = ['jenis' => $jenis, 'teks' => $teks];
    }

    protected function alihkan(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    // Untuk halaman aksi (hapus, verifikasi, dll): hanya menerima POST dengan token CSRF yang benar.
    protected function wajibPost(string $kembali): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->alihkan($kembali);
        }
        $this->periksaCsrf();
    }

    protected function periksaCsrf(): void
    {
        if (!$this->autentikasi->cocokCsrf($_POST['csrf'] ?? null)) {
            $this->autentikasi->tolak('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
        }
    }

    protected function adalahPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}
