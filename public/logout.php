<?php
// Logout (hanya POST).
require_once __DIR__ . '/../app/bootstrap.php';
(new AuthController($aplikasi))->logout();
