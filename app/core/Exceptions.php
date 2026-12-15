<?php
// Exception khusus aplikasi, supaya tiap jenis kesalahan bisa ditangkap sendiri-sendiri.

// Input form tidak lolos validasi. Membawa pesan error per kolom dan isian yang sudah dirapikan.
class ValidasiException extends Exception
{
    private $error;
    private $data;

    public function __construct(array $error, array $data = [])
    {
        parent::__construct('Data tidak valid.');
        $this->error = $error;
        $this->data = $data;
    }

    public function getErrors(): array { return $this->error; }
    public function getData(): array { return $this->data; }
}

// Aturan bisnis dilanggar (contoh: kamar sudah disewa, nomor kamar kembar). Pesannya aman ditampilkan ke pengguna.
class DataException extends Exception
{
}
