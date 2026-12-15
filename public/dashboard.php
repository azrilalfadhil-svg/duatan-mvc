<?php
// Dashboard admin.
require_once __DIR__ . '/../app/bootstrap.php';
(new DashboardController($aplikasi))->index();
