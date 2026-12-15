<?php
// Halaman login admin.
require_once __DIR__ . '/../app/bootstrap.php';
(new AuthController($aplikasi))->login();
