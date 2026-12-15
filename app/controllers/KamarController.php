<?php
// Controller data kamar: daftar, tambah, ubah, dan hapus.
class KamarController extends Controller
{
    public function daftar(): void
    {
        $this->autentikasi->wajibLogin();

        $daftar = [];
        $pesanError = '';
        try {
            $daftar = $this->aplikasi->modelKamar()->semuaDenganTipe();
        } catch (PDOException $e) {
            error_log('[kamar] ' . $e->getMessage());
            $pesanError = 'Data kamar tidak dapat ditampilkan saat ini.';
        }

        $judul = 'Data Kamar & Tipe';
        $menuAktif = 'kamar';
        $this->tampil('kamar/daftar', compact('judul', 'menuAktif', 'daftar', 'pesanError'));
    }

    // kamar_form.php (tambah) atau kamar_form.php?id=3 (ubah)
    public function form(): void
    {
        $this->autentikasi->wajibLogin();

        $ubah = isset($_GET['id']);
        $id = $ubah ? Tampilan::ambilId($_GET['id']) : null;
        $nilai = ['nomor_kamar' => '', 'id_tipe' => '', 'harga_sewa' => ''];
        $error = [];
        $pesanError = '';
        $tampilForm = true;
        $daftarTipe = [];

        try {
            $model = $this->aplikasi->modelKamar();
            $daftarTipe = $this->aplikasi->modelTipeKamar()->semua();

            if ($ubah) {
                $baris = $id !== null ? $model->cariById($id) : null;
                if ($baris === null) {
                    $pesanError = 'Data kamar tidak ditemukan.';
                    $tampilForm = false;
                } else {
                    $nilai = [
                        'nomor_kamar' => $baris['nomor_kamar'],
                        'id_tipe'     => $baris['id_tipe'],
                        'harga_sewa'  => (string) (int) $baris['harga_sewa'],
                    ];
                }
            }

            if ($tampilForm && $this->adalahPost()) {
                $this->periksaCsrf();
                try {
                    $data = (new KamarValidator())->validasi($_POST);
                    $nilai = $data;
                    if ($ubah) {
                        $model->ubah($id, $data);
                    } else {
                        $model->tambah($data);
                    }
                    $this->pesan('sukses', $ubah ? 'Data kamar berhasil diubah.' : 'Kamar berhasil ditambahkan.');
                    $this->alihkan('kamar.php');
                } catch (ValidasiException $e) {
                    $error = $e->getErrors();
                    $nilai = $e->getData();
                } catch (DataException $e) {
                    $pesanError = $e->getMessage();
                }
            }
        } catch (PDOException $e) {
            error_log('[kamar_form] ' . $e->getMessage());
            $pesanError = 'Data tidak dapat diproses saat ini. Silakan coba lagi.';
        }

        $judul = $ubah ? 'Ubah Kamar' : 'Tambah Kamar';
        $menuAktif = 'kamar';
        $urlAksi = 'kamar_form.php' . ($ubah && $id !== null ? '?id=' . $id : '');
        $this->tampil('kamar/form', compact('judul', 'menuAktif', 'ubah', 'nilai', 'error', 'pesanError', 'tampilForm', 'daftarTipe', 'urlAksi'));
    }

    // Hanya menerima POST (dari tombol Hapus di daftar kamar).
    public function hapus(): void
    {
        $this->autentikasi->wajibLogin();
        $this->wajibPost('kamar.php');

        $id = Tampilan::ambilId($_POST['id'] ?? null);
        try {
            if ($id !== null && $this->aplikasi->modelKamar()->hapus($id)) {
                $this->pesan('sukses', 'Kamar berhasil dihapus.');
            } else {
                $this->pesan('error', 'Kamar tidak ditemukan.');
            }
        } catch (DataException $e) {
            $this->pesan('error', $e->getMessage());
        } catch (PDOException $e) {
            error_log('[kamar_hapus] ' . $e->getMessage());
            $this->pesan('error', 'Kamar tidak dapat dihapus saat ini.');
        }
        $this->alihkan('kamar.php');
    }
}
