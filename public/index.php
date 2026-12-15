<?php
// Halaman depan untuk pengunjung.
require_once __DIR__ . '/../app/bootstrap.php';
(new BerandaController($aplikasi))->index();
