<?php
// Hapus kamar (hanya POST).
require_once __DIR__ . '/../app/bootstrap.php';
(new KamarController($aplikasi))->hapus();
