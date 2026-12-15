<?php
// Form tambah/ubah kamar.
require_once __DIR__ . '/../app/bootstrap.php';
(new KamarController($aplikasi))->form();
