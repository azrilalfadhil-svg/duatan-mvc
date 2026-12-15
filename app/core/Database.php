<?php
// Membuat satu koneksi PDO ke MySQL. Error database dilempar sebagai PDOException.
class Database
{
    private PDO $koneksi;

    public function __construct(array $config)
    {
        $dsn = 'mysql:host=' . $config['host'] . ';port=' . $config['port']
             . ';dbname=' . $config['nama_db'] . ';charset=utf8mb4';

        $this->koneksi = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    public function ambilKoneksi(): PDO
    {
        return $this->koneksi;
    }
}
