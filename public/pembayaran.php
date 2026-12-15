<?php
// Daftar pembayaran.
require_once __DIR__ . '/../app/bootstrap.php';
(new PembayaranController($aplikasi))->daftar();
