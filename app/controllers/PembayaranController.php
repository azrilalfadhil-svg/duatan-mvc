<?php
class PembayaranController extends Controller
{
    public function daftar(): void
    {
        $this->autentikasi->wajibLogin();

        $daftar = [];
        $pesanError = '';
        try {
            $daftar = $this->aplikasi->modelPembayaran()->semuaDenganDetail();
        } catch (PDOException $e) {
            error_log('[pembayaran] ' . $e->getMessage());
            $pesanError = 'Data pembayaran tidak dapat ditampilkan saat ini.';
        }

        $judul = 'Data Pembayaran';
        $menuAktif = 'pembayaran';
        $this->tampil('pembayaran/daftar', compact('judul', 'menuAktif', 'daftar', 'pesanError'));
    }

    public function form(): void
    {
        $this->autentikasi->wajibLogin();

        $nilai = ['id_sewa' => '', 'jenis_pembayaran' => '', 'jumlah_bayar' => ''];
        $error = [];
        $pesanError = '';
        $daftarSewa = [];

        try {
            if ($this->adalahPost()) {
                $this->periksaCsrf();
                try {
                    $data = (new PembayaranValidator())->validasi($_POST);
                    $nilai = $data;
                    $this->aplikasi->modelPembayaran()->tambah($data);
                    $this->pesan('sukses', 'Pembayaran dicatat dengan status Pending.');
                    $this->alihkan('pembayaran.php');
                } catch (ValidasiException $e) {
                    $error = $e->getErrors();
                    $nilai = $e->getData();
                } catch (DataException $e) {
                    $pesanError = $e->getMessage();
                }
            }
            $daftarSewa = $this->aplikasi->modelSewa()->untukPembayaran();
        } catch (PDOException $e) {
            error_log('[pembayaran_form] ' . $e->getMessage());
            $pesanError = 'Data tidak dapat diproses saat ini. Pastikan isian benar, lalu coba lagi.';
        }

        $daftarJenis = PembayaranValidator::JENIS;
        $judul = 'Catat Pembayaran';
        $menuAktif = 'pembayaran';
        $this->tampil('pembayaran/form', compact('judul', 'menuAktif', 'nilai', 'error', 'pesanError', 'daftarSewa', 'daftarJenis'));
    }

    // Admin memverifikasi atau menolak pembayaran Pending. Hanya POST.
    public function verifikasi(): void
    {
        $this->autentikasi->wajibLogin();
        $this->wajibPost('pembayaran.php');

        $id = Tampilan::ambilId($_POST['id'] ?? null);
        $keputusan = (isset($_POST['keputusan']) && is_string($_POST['keputusan'])) ? $_POST['keputusan'] : '';

        try {
            if ($id === null) {
                throw new DataException('ID pembayaran tidak valid.');
            }
            $idAdmin = $this->autentikasi->pengguna()->getId();
            $this->aplikasi->modelPembayaran()->putuskan($id, $keputusan, $idAdmin);
            $this->pesan('sukses', $keputusan === 'Ditolak' ? 'Pembayaran ditolak.' : 'Pembayaran berhasil diverifikasi.');
        } catch (DataException $e) {
            $this->pesan('error', $e->getMessage());
        } catch (PDOException $e) {
            error_log('[verifikasi] ' . $e->getMessage());
            $this->pesan('error', 'Pembayaran tidak dapat diproses saat ini.');
        }
        $this->alihkan('pembayaran.php');
    }
}
