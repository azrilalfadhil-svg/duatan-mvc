<?php
// Mengakhiri sewa (hanya POST).
require_once __DIR__ . '/../app/bootstrap.php';
(new SewaController($aplikasi))->selesai();
