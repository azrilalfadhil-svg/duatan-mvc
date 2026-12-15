<?php
// Salin file ini menjadi config.php lalu sesuaikan dengan MySQL di komputermu.
// Laragon : user 'root', password kosong, port 3306
// MAMP    : user 'root', password 'root', port 8889
return [
    'host'    => '127.0.0.1',
    'port'    => 3306,
    'nama_db' => 'db_duatan_guest_house',
    'user'    => 'root',
    'pass'    => '',
    'debug'   => true,   // true = tampilkan error PHP (matikan saat dikumpulkan/demo online)
];
