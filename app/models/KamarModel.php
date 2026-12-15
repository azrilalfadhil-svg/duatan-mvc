<?php
class KamarModel extends Model
{
    protected string $tabel = 'kamar';
    protected string $kunci = 'id_kamar';

    public function semuaDenganTipe(): array
    {
        return $this->qb()
            ->pilih('kamar.*', 'tipe_kamar.nama_tipe')
            ->gabung('tipe_kamar', 'kamar.id_tipe', 'tipe_kamar.id_tipe')
            ->urutkan('kamar.nomor_kamar')
            ->ambil();
    }

    // Kamar yang tidak sedang disewa (dipakai pada form sewa).
    public function tersedia(): array
    {
        return $this->ambilSemua(
            'SELECT k.id_kamar, k.nomor_kamar, t.nama_tipe
             FROM kamar k
             JOIN tipe_kamar t ON k.id_tipe = t.id_tipe
             WHERE k.id_kamar NOT IN (SELECT id_kamar FROM sewa WHERE tgl_keluar IS NULL)
             ORDER BY k.nomor_kamar'
        );
    }

    public function tambah(array $data): string
    {
        $this->pastikanTipeAda($data['id_tipe']);
        $this->pastikanNomorBaru($data['nomor_kamar'], null);
        return $this->sisipkanDenganId('K', $data);
    }

    public function ubah(string $id, array $data): void
    {
        $this->pastikanTipeAda($data['id_tipe']);
        $this->pastikanNomorBaru($data['nomor_kamar'], $id);
        $this->qb()->dimana('id_kamar', '=', $id)->ubah($data);
    }

    private function pastikanTipeAda(string $idTipe): void
    {
        if ((new TipeKamarModel($this->koneksi))->cariById($idTipe) === null) {
            throw new DataException('Tipe kamar tidak ditemukan.');
        }
    }

    private function pastikanNomorBaru(string $nomor, ?string $kecuali): void
    {
        $q = $this->qb()->dimana('nomor_kamar', '=', $nomor);
        if ($kecuali !== null) {
            $q->dimana('id_kamar', '!=', $kecuali);
        }
        if ($q->pertama() !== null) {
            throw new DataException('Nomor kamar ' . $nomor . ' sudah dipakai.');
        }
    }
}
