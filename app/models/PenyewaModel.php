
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

    public function hapus(string $id): bool
    {
        // Pastikan penyewa tidak memiliki transaksi sewa.
        $sewa = (new SewaModel())
            ->qb()
            ->dimana('id_penyewa', '=', $id)
            ->pertama();

        if ($sewa !== null) {
            throw new DataException(
                'Penyewa tidak dapat dihapus karena sudah memiliki transaksi sewa.'
            );
        }

        return $this->qb()
            ->dimana('id_penyewa', '=', $id)
            ->hapus();
    }
}
