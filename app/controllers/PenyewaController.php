<?php
class PenyewaController extends Controller
{
    public function daftar(): void
    {
        $this->autentikasi->wajibLogin();

        $daftar = [];
        $pesanError = '';
        try {
            $daftar = $this->aplikasi->modelPenyewa()->semua();
        } catch (PDOException $e) {
            error_log('[penyewa] ' . $e->getMessage());
            $pesanError = 'Data penyewa tidak dapat ditampilkan saat ini.';
        }

        $judul = 'Data Penyewa';
        $menuAktif = 'penyewa';
        $this->tampil('penyewa/daftar', compact('judul', 'menuAktif', 'daftar', 'pesanError'));
    }

    public function form(): void
    {
        $this->autentikasi->wajibLogin();

        $nilai = [
            'nama_penyewa' => '',
            'jenis_penyewa' => '',
            'jenis_kelamin' => '',
            'no_hp' => '',
            'no_identitas' => ''
        ];
        $error = [];
        $pesanError = '';

        if ($this->adalahPost()) {
            $this->periksaCsrf();
            try {
                $data = (new PenyewaValidator())->validasi($_POST);
                $nilai = $data;
                $this->aplikasi->modelPenyewa()->tambah($data);
                $this->pesan('sukses', 'Penyewa berhasil ditambahkan.');
                $this->alihkan('penyewa.php');
            } catch (ValidasiException $e) {
                $error = $e->getErrors();
                $nilai = $e->getData();
            } catch (DataException $e) {
                $pesanError = $e->getMessage();
            } catch (PDOException $e) {
                error_log('[penyewa_form] ' . $e->getMessage());
                $pesanError = 'Data tidak dapat disimpan saat ini. Silakan coba lagi.';
            }
        }

        $daftarJenis = PenyewaValidator::JENIS;
        $judul = 'Tambah Penyewa';
        $menuAktif = 'penyewa';
        $this->tampil('penyewa/form', compact('judul', 'menuAktif', 'nilai', 'error', 'pesanError', 'daftarJenis'));
    }
}
