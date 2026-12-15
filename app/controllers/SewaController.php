<?php
class SewaController extends Controller
{
    public function daftar(): void
    {
        $this->autentikasi->wajibLogin();

        $daftar = [];
        $pesanError = '';
        try {
            $daftar = $this->aplikasi->modelSewa()->semuaDenganDetail();
        } catch (PDOException $e) {
            error_log('[sewa] ' . $e->getMessage());
            $pesanError = 'Data sewa tidak dapat ditampilkan saat ini.';
        }

        $judul = 'Data Transaksi Sewa';
        $menuAktif = 'sewa';
        $this->tampil('sewa/daftar', compact('judul', 'menuAktif', 'daftar', 'pesanError'));
    }

    public function form(): void
    {
        $this->autentikasi->wajibLogin();

        $nilai = ['id_penyewa' => '', 'id_kamar' => '', 'tgl_masuk' => date('Y-m-d')];
        $error = [];
        $pesanError = '';
        $daftarPenyewa = [];
        $daftarKamar = [];

        try {
            if ($this->adalahPost()) {
                $this->periksaCsrf();
                try {
                    $data = (new SewaValidator())->validasi($_POST);
                    $nilai = $data;
                    $this->aplikasi->modelSewa()->tambah($data);
                    $this->pesan('sukses', 'Sewa berhasil dicatat.');
                    $this->alihkan('sewa.php');
                } catch (ValidasiException $e) {
                    $error = $e->getErrors();
                    $nilai = $e->getData();
                } catch (DataException $e) {
                    $pesanError = $e->getMessage();
                }
            }
            // Pilihan dropdown dimuat setelah proses simpan, supaya kamar yang baru terpakai tidak muncul lagi.
            $daftarPenyewa = $this->aplikasi->modelPenyewa()->semua();
            $daftarKamar = $this->aplikasi->modelKamar()->tersedia();
        } catch (PDOException $e) {
            error_log('[sewa_form] ' . $e->getMessage());
            $pesanError = 'Data tidak dapat diproses saat ini. Pastikan isian benar, lalu coba lagi.';
        }

        $judul = 'Tambah Sewa';
        $menuAktif = 'sewa';
        $this->tampil('sewa/form', compact('judul', 'menuAktif', 'nilai', 'error', 'pesanError', 'daftarPenyewa', 'daftarKamar'));
    }

    // Mengakhiri sewa (penyewa keluar). Hanya POST.
    public function selesai(): void
    {
        $this->autentikasi->wajibLogin();
        $this->wajibPost('sewa.php');

        $id = Tampilan::ambilId($_POST['id'] ?? null);
        try {
            if ($id === null) {
                throw new DataException('ID sewa tidak valid.');
            }
            $this->aplikasi->modelSewa()->selesai($id, date('Y-m-d'));
            $this->pesan('sukses', 'Sewa ditandai selesai.');
        } catch (DataException $e) {
            $this->pesan('error', $e->getMessage());
        } catch (PDOException $e) {
            error_log('[sewa_selesai] ' . $e->getMessage());
            $this->pesan('error', 'Sewa tidak dapat diselesaikan saat ini.');
        }
        $this->alihkan('sewa.php');
    }
}
