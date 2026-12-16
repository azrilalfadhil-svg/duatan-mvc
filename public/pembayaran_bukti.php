
<?php
// Menampilkan bukti transfer hanya untuk admin yang sudah login.
require_once __DIR__ . '/../app/bootstrap.php';

$autentikasi = $aplikasi->autentikasi();
$autentikasi->wajibLogin();

$pengguna = $autentikasi->pengguna();

if ($pengguna === null || $pengguna->getRole() !== 'Admin') {
    http_response_code(403);
    exit('Akses ditolak.');
}

// Periksa ID pembayaran.
$id = Tampilan::ambilId($_GET['id'] ?? null);

if ($id === null) {
    http_response_code(400);
    exit('ID pembayaran tidak valid.');
}

// Ambil data pembayaran.
try {
    $pembayaran = $aplikasi->modelPembayaran()->cariById($id);
} catch (PDOException $e) {
    error_log('[pembayaran_bukti] ' . $e->getMessage());
    http_response_code(500);
    exit('Bukti transfer tidak dapat ditampilkan.');
}

if (!$pembayaran || empty($pembayaran['bukti_transfer'])) {
    http_response_code(404);
    exit('Bukti transfer tidak ditemukan.');
}

// Pastikan nama file sesuai pola yang dibuat oleh sistem.
$namaFile = basename($pembayaran['bukti_transfer']);

if (!preg_match('/\A[a-f0-9]{32}\.(jpg|png|pdf)\z/', $namaFile)) {
    http_response_code(404);
    exit('File tidak valid.');
}

// Ambil file dari folder storage di luar public.
$direktori = dirname(__DIR__) . '/storage/bukti_transfer';
$direktoriAsli = realpath($direktori);
$lokasiFile = realpath($direktori . '/' . $namaFile);

if (
    $direktoriAsli === false ||
    $lokasiFile === false ||
    !is_file($lokasiFile) ||
    !str_starts_with($lokasiFile, $direktoriAsli . DIRECTORY_SEPARATOR)
) {
    http_response_code(404);
    exit('File bukti transfer tidak ditemukan.');
}

// Periksa tipe file menggunakan MIME.
$finfo = finfo_open(FILEINFO_MIME_TYPE);

if ($finfo === false) {
    http_response_code(500);
    exit('File tidak dapat diperiksa.');
}

$mime = finfo_file($finfo, $lokasiFile);
finfo_close($finfo);

if ($mime === false) {
    http_response_code(415);
    exit('Tipe file tidak dapat dikenali.');
}

// Batasi format file yang boleh ditampilkan.
$tipeDiizinkan = [
    'image/jpeg',
    'image/png',
    'application/pdf'
];

if (!in_array($mime, $tipeDiizinkan, true)) {
    http_response_code(415);
    exit('Format file tidak didukung.');
}

// Tampilkan file di browser.
header('Content-Type: ' . $mime);
header('Content-Disposition: inline; filename="bukti-transfer.' . $namaFile . '"');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');

readfile($lokasiFile);
exit;
