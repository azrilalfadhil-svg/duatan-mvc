<?php
// Halaman depan untuk pengunjung (tanpa login).
class BerandaController extends Controller
{
    public function index(): void
    {
        $daftarTipe = [];
        $pesanError = '';

        try {
            $daftarTipe = $this->aplikasi->modelTipeKamar()->semua();
        } catch (PDOException $e) {
            error_log('[beranda] ' . $e->getMessage());
            $pesanError = 'Daftar kamar tidak dapat ditampilkan saat ini.';
        }

        $this->tampilPolos('beranda/index', compact('daftarTipe', 'pesanError'));
    }
}
