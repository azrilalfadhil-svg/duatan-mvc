<?php
// Menyimpan satu koneksi database dan membuat object Model untuk Controller.
class Aplikasi
{
    private $koneksi;
    private $autentikasi;

    public function __construct(array $config)
    {
        $this->koneksi = (new Database($config))->ambilKoneksi();
        $this->autentikasi = new Autentikasi(new PenggunaModel($this->koneksi));
    }

    public function autentikasi(): Autentikasi { return $this->autentikasi; }

    public function modelTipeKamar(): TipeKamarModel { return new TipeKamarModel($this->koneksi); }
    public function modelKamar(): KamarModel { return new KamarModel($this->koneksi); }
    public function modelPenyewa(): PenyewaModel { return new PenyewaModel($this->koneksi); }
    public function modelSewa(): SewaModel { return new SewaModel($this->koneksi); }
    public function modelPembayaran(): PembayaranModel { return new PembayaranModel($this->koneksi); }
    public function modelLaporan(): LaporanModel { return new LaporanModel($this->koneksi); }
}
