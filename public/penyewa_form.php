<?php
// Form tambah penyewa.
require_once __DIR__ . '/../app/bootstrap.php';
(new PenyewaController($aplikasi))->form();
