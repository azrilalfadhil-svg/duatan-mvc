<?php
class SewaModel extends Model
{
    protected string $tabel = 'sewa';
    protected string $kunci = 'id_sewa';

    public function semuaDenganDetail(): array
    {
        return $this->qb()
            ->pilih('sewa.*', 'penyewa.nama_penyewa', 'kamar.nomor_kamar')
            ->gabung('penyewa', 'sewa.id_penyewa', 'penyewa.id_penyewa')
            ->gabung('kamar', 'sewa.id_kamar', 'kamar.id_kamar')
            ->urutkan('sewa.tgl_masuk', 'DESC')
            ->ambil();
    }

    // Sewa yang masih punya sisa tagihan (harga kamar dikurangi pembayaran yang belum ditolak).
    public function untukPembayaran(): array
    {
        return $this->ambilSemua(
            'SELECT * FROM (
                SELECT s.id_sewa, p.nama_penyewa, k.nomor_kamar,
                       k.harga_sewa - COALESCE((
                           SELECT SUM(b.jumlah_bayar) FROM pembayaran b
                           WHERE b.id_sewa = s.id_sewa AND b.status <> \'Ditolak\'
                       ), 0) AS sisa
                FROM sewa s
                JOIN penyewa p ON s.id_penyewa = p.id_penyewa
                JOIN kamar k ON s.id_kamar = k.id_kamar
             ) t
             WHERE t.sisa > 0
             ORDER BY t.nama_penyewa'
        );
    }

    public function jumlahAktif(): int
    {
        return $this->qb()->dimanaNull('tgl_keluar')->hitung();
    }

    // Menambah sewa baru. Pengecekan dan penyimpanan dibungkus satu transaksi database.
    public function tambah(array $data): string
    {
        $this->koneksi->beginTransaction();
        try {
            if ((new PenyewaModel($this->koneksi))->cariById($data['id_penyewa']) === null) {
                throw new DataException('Penyewa tidak ditemukan.');
            }
            if ($this->ambilSatu('SELECT id_kamar FROM kamar WHERE id_kamar = ? FOR UPDATE', [$data['id_kamar']]) === null) {
                throw new DataException('Kamar tidak ditemukan.');
            }
            $dipakai = $this->ambilSatu(
                'SELECT id_sewa FROM sewa WHERE id_kamar = ? AND tgl_keluar IS NULL',
                [$data['id_kamar']]
            );
            if ($dipakai !== null) {
                throw new DataException('Kamar tersebut sedang disewa.');
            }

            $id = $this->sisipkanDenganId('SW', [
                'id_kamar'   => $data['id_kamar'],
                'id_penyewa' => $data['id_penyewa'],
                'tgl_masuk'  => $data['tgl_masuk'],
                'tgl_keluar' => null,
            ]);

            $this->koneksi->commit();
            return $id;
        } catch (Throwable $e) {
            $this->koneksi->rollBack();
            throw $e;
        }
    }

    // Mengakhiri sewa. Tanggal keluar tidak boleh lebih awal dari tanggal masuk.
    public function selesai(string $id, string $tanggal): void
    {
        $diubah = $this->jalankan(
            'UPDATE sewa SET tgl_keluar = GREATEST(tgl_masuk, ?) WHERE id_sewa = ? AND tgl_keluar IS NULL',
            [$tanggal, $id]
        );
        if ($diubah === 0) {
            throw new DataException('Sewa tidak ditemukan atau sudah selesai.');
        }
    }
}
