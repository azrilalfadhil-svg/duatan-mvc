<?php
// Memuat semua class (class induk lebih dulu) dan membuat object Aplikasi.

$fileConfig = __DIR__ . '/../config/config.php';
if (!file_exists($fileConfig)) {
    exit('Berkas config/config.php belum ada. Salin dari config/config.example.php lalu isi pengaturannya.');
}
$config = require $fileConfig;

ini_set('display_errors', !empty($config['debug']) ? '1' : '0');
error_reporting(E_ALL);

// Core
require_once __DIR__ . '/core/Exceptions.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/QueryBuilder.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/helpers/Tampilan.php';

// Model
require_once __DIR__ . '/models/Pengguna.php';
require_once __DIR__ . '/models/Admin.php';
require_once __DIR__ . '/models/AturanPembayaran.php';
require_once __DIR__ . '/models/PembayaranDP.php';
require_once __DIR__ . '/models/PembayaranPelunasan.php';
require_once __DIR__ . '/models/PenggunaModel.php';
require_once __DIR__ . '/models/TipeKamarModel.php';
require_once __DIR__ . '/models/KamarModel.php';
require_once __DIR__ . '/models/PenyewaModel.php';
require_once __DIR__ . '/models/SewaModel.php';
require_once __DIR__ . '/models/PembayaranModel.php';
require_once __DIR__ . '/models/LaporanModel.php';

// Validator
require_once __DIR__ . '/validators/Validator.php';
require_once __DIR__ . '/validators/KamarValidator.php';
require_once __DIR__ . '/validators/PenyewaValidator.php';
require_once __DIR__ . '/validators/SewaValidator.php';
require_once __DIR__ . '/validators/PembayaranValidator.php';

// Autentikasi dan object aplikasi
require_once __DIR__ . '/core/Autentikasi.php';
require_once __DIR__ . '/core/Aplikasi.php';

// Controller
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/BerandaController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/KamarController.php';
require_once __DIR__ . '/controllers/PenyewaController.php';
require_once __DIR__ . '/controllers/SewaController.php';
require_once __DIR__ . '/controllers/PembayaranController.php';

try {
    $aplikasi = new Aplikasi($config);
} catch (PDOException $e) {
    error_log('[koneksi] ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config/config.php dan pastikan MySQL menyala dan database sudah di-import.'
        . (!empty($config['debug']) ? '<br><small>' . htmlspecialchars($e->getMessage()) . '</small>' : ''));
}
