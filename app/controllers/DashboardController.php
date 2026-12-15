<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->autentikasi->wajibLogin();

        $ringkasan = ['terisi' => 0, 'totalKamar' => 0, 'pemasukan' => 0, 'jatuhTempo' => 0, 'pending' => 0, 'daftar' => []];
        $pesanError = '';

        try {
            $ringkasan = $this->aplikasi->modelLaporan()->ringkasan();
        } catch (PDOException $e) {
            error_log('[dashboard] ' . $e->getMessage());
            $pesanError = 'Ringkasan tidak dapat ditampilkan saat ini.';
        }

        $judul = 'Dashboard';
        $menuAktif = 'dashboard';
        $this->tampil('dashboard/index', compact('judul', 'menuAktif', 'ringkasan', 'pesanError'));
    }
}
