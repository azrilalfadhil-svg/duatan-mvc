<?php
class TipeKamarModel extends Model
{
    protected string $tabel = 'tipe_kamar';
    protected string $kunci = 'id_tipe';

    public function semua(): array
    {
        return $this->qb()->urutkan('harga_standar')->ambil();
    }
}
