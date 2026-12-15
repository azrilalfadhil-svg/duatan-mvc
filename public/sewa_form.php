<?php
// Form tambah sewa.
require_once __DIR__ . '/../app/bootstrap.php';
(new SewaController($aplikasi))->form();
