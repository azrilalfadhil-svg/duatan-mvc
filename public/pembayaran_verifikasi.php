<?php
// Verifikasi pembayaran (hanya POST, hanya Pemilik).
require_once __DIR__ . '/../app/bootstrap.php';
(new PembayaranController($aplikasi))->verifikasi();
