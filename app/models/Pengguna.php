<?php
// Class induk semua pengguna. Data dibuat private (encapsulation) dan dibaca lewat getter.
abstract class Pengguna
{
    private $id;
    private $nama;
    private $username;

    public function __construct(string $id, string $nama, string $username)
    {
        $this->id = $id;
        $this->nama = $nama;
        $this->username = $username;
    }

    // Factory: membuat object pengguna dari data session.
    public static function buat(array $data): Pengguna
    {
        return new Admin($data['id_admin'], $data['nama_lengkap'], $data['username']);
    }

    public function getId(): string { return $this->id; }
    public function getNama(): string { return $this->nama; }
    public function getUsername(): string { return $this->username; }

    // Ditentukan oleh class turunan.
    abstract public function getRole(): string;
}
