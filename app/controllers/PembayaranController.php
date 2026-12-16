
<?php
class PembayaranController extends Controller
{
    // Menampilkan daftar pembayaran.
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

        $csrf = $this->autentikasi->tokenCsrf();

        $judul = 'Data Pembayaran';
        $menuAktif = 'pembayaran';

        $this->tampil('pembayaran/daftar', compact(
            'judul',
            'menuAktif',
            'daftar',
            'pesanError',
            'csrf'
        ));
    }

    // Menampilkan dan memproses form pembayaran.
    public function form(): void
    {
        $this->autentikasi->wajibLogin();

        $nilai = [
            'id_sewa' => '',
            'jenis_pembayaran' => '',
            'jumlah_bayar' => ''
        ];

        $error = [];
        $pesanError = '';
        $daftarSewa = [];

        try {
            if ($this->adalahPost()) {
                $this->periksaCsrf();

                $pathBukti = null;

                try {
                    $data = (new PembayaranValidator())->validasi($_POST);
                    $nilai = $data;

                    // Simpan file bukti transfer.
                    $pathBukti = $this->simpanBuktiTransfer(
                        $_FILES['bukti_transfer'] ?? []
                    );

                    // Kirim lokasi file ke model.
                    $data['bukti_transfer'] = $pathBukti;

                    $this->aplikasi->modelPembayaran()->tambah($data);

                    // File berhasil disimpan dan dicatat di database.
                    $pathBukti = null;

                    $this->pesan(
                        'sukses',
                        'Pembayaran dicatat dengan status Pending.'
                    );

                    $this->alihkan('pembayaran.php');

                } catch (ValidasiException $e) {
                    $error = $e->getErrors();
                    $nilai = $e->getData();

                } catch (DataException $e) {
                    $this->hapusBuktiSementara($pathBukti);
                    $pesanError = $e->getMessage();

                } catch (Throwable $e) {
                    $this->hapusBuktiSementara($pathBukti);
                    throw $e;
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

        $this->tampil('pembayaran/form', compact(
            'judul',
            'menuAktif',
            'nilai',
            'error',
            'pesanError',
            'daftarSewa',
            'daftarJenis'
        ));
    }

    // Menyimpan bukti transfer ke folder storage.
    private function simpanBuktiTransfer(array $file): string
    {
        if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new DataException('Bukti transfer wajib diunggah.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new DataException('Upload bukti transfer gagal.');
        }

        if (
            !isset($file['tmp_name'], $file['size']) ||
            !is_uploaded_file($file['tmp_name'])
        ) {
            throw new DataException('File bukti transfer tidak valid.');
        }

        // Batas ukuran file 5 MB.
        $ukuranMaksimal = 5 * 1024 * 1024;

        if ($file['size'] <= 0 || $file['size'] > $ukuranMaksimal) {
            throw new DataException('Ukuran bukti transfer maksimal 5 MB.');
        }

        // Periksa tipe file berdasarkan MIME.
        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo === false) {
            throw new DataException('File tidak dapat diperiksa.');
        }

        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $tipeDiizinkan = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf'
        ];

        if ($mime === false || !isset($tipeDiizinkan[$mime])) {
            throw new DataException('Format file harus JPG, PNG, atau PDF.');
        }

        // Lokasi folder penyimpanan di luar public.
        $direktori = dirname(__DIR__, 2) . '/storage/bukti_transfer';

        if (!is_dir($direktori)) {
            if (!mkdir($direktori, 0750, true) && !is_dir($direktori)) {
                throw new DataException('Folder penyimpanan bukti transfer gagal dibuat.');
            }
        }

        if (!is_writable($direktori)) {
            throw new DataException('Folder bukti transfer tidak dapat ditulisi.');
        }

        // Nama file acak untuk menghindari nama file yang sama.
        $namaFile = bin2hex(random_bytes(16)) . '.' . $tipeDiizinkan[$mime];

        if (!move_uploaded_file(
            $file['tmp_name'],
            $direktori . '/' . $namaFile
        )) {
            throw new DataException('Bukti transfer gagal disimpan.');
        }

        return 'storage/bukti_transfer/' . $namaFile;
    }

    // Menghapus file jika proses penyimpanan pembayaran gagal.
    private function hapusBuktiSementara(?string $path): void
    {
        if ($path === null) {
            return;
        }

        $lokasi = dirname(__DIR__, 2) . '/' . $path;

        if (is_file($lokasi)) {
            unlink($lokasi);
        }
    }

    // Admin memverifikasi atau menolak pembayaran Pending.
    public function verifikasi(): void
    {
        $this->autentikasi->wajibLogin();
        $this->wajibPost('pembayaran.php');

        $id = Tampilan::ambilId($_POST['id'] ?? null);

        $keputusan = (isset($_POST['keputusan']) && is_string($_POST['keputusan']))
            ? $_POST['keputusan']
            : '';

        try {
            if ($id === null) {
                throw new DataException('ID pembayaran tidak valid.');
            }

            $idAdmin = $this->autentikasi->pengguna()->getId();

            $this->aplikasi->modelPembayaran()->putuskan(
                $id,
                $keputusan,
                $idAdmin
            );

            $this->pesan(
                'sukses',
                $keputusan === 'Ditolak'
                    ? 'Pembayaran ditolak.'
                    : 'Pembayaran berhasil diverifikasi.'
            );

        } catch (DataException $e) {
            $this->pesan('error', $e->getMessage());

        } catch (PDOException $e) {
            error_log('[verifikasi] ' . $e->getMessage());
            $this->pesan('error', 'Pembayaran tidak dapat diproses saat ini.');
        }

        $this->alihkan('pembayaran.php');
    }
}
