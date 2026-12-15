<?php
class SewaValidator extends Validator
{
    protected function aturan(array $input): void
    {
        $this->kode($input, 'id_penyewa', 'Penyewa');
        $this->kode($input, 'id_kamar', 'Kamar');
        $this->tanggal($input, 'tgl_masuk', 'Tanggal masuk');
    }
}
