<?php
class PembayaranValidator extends Validator
{
    public const JENIS = ['DP', 'Pelunasan'];

    protected function aturan(array $input): void
    {
        $this->kode($input, 'id_sewa', 'Sewa');
        $this->pilihan($input, 'jenis_pembayaran', 'Jenis pembayaran', self::JENIS);
        $this->bilangan($input, 'jumlah_bayar', 'Jumlah bayar', 1000, 100000000);
    }
}
