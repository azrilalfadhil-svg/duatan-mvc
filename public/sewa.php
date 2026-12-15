<?php
// Daftar sewa.
require_once __DIR__ . '/../app/bootstrap.php';
(new SewaController($aplikasi))->daftar();
