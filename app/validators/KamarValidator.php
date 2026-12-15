<?php
class KamarValidator extends Validator
{
    protected function aturan(array $input): void
    {
        $this->teks($input, 'nomor_kamar', 'Nomor kamar', 10, '/^[A-Za-z0-9\-]+$/', 'Nomor kamar hanya boleh huruf, angka, dan tanda minus.');
        $this->kode($input, 'id_tipe', 'Tipe kamar');
        $this->bilangan($input, 'harga_sewa', 'Harga sewa', 50000, 50000000);
    }
}
