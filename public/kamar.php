<?php
// Daftar kamar.
require_once __DIR__ . '/../app/bootstrap.php';
(new KamarController($aplikasi))->daftar();
