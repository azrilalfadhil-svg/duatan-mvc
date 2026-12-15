<?php
class PenyewaModel extends Model
{
    protected string $tabel = 'penyewa';
    protected string $kunci = 'id_penyewa';

    public function tambah(array $data): string
    {
        if ($this->qb()->dimana('no_identitas', '=', $data['no_identitas'])->pertama() !== null) {
            throw new DataException('Nomor identitas tersebut sudah terdaftar.');
        }
        return $this->sisipkanDenganId('P', $data);
    }
}
