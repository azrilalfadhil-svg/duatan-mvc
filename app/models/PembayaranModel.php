
<?php
class PembayaranModel extends Model
{
    protected string $tabel = 'pembayaran';
    protected string $kunci = 'id_pembayaran';

    public function semuaDenganDetail(): array
    {
        return (new QueryBuilder($this->koneksi, 'pembayaran p'))
            ->pilih(
                'p.id_pembayaran',
                'p.tgl_bayar',
                'p.jumlah_bayar',
                'p.jenis_pembayaran',
                'p.bukti_transfer',
                'p.status',
                'py.nama_penyewa',
                'k.nomor_kamar',
                'a.nama_lengkap AS nama_admin'
            )
            ->gabung('sewa s', 'p.id_sewa', 's.id_sewa')
            ->gabung('penyewa py', 's.id_penyewa', 'py.id_penyewa')
            ->gabung('kamar k', 's.id_kamar', 'k.id_kamar')
            ->gabung('admin a', 'p.id_admin', 'a.id_admin', 'LEFT')
            ->urutkan('p.tgl_bayar', 'DESC')
            ->ambil();
    }

    // Memilih aturan sesuai jenis pembayaran.
    public function aturanUntuk(string $jenis): AturanPembayaran
    {
        if ($jenis === 'DP') {
            return new PembayaranDP();
        }

        if ($jenis === 'Pelunasan') {
            return new PembayaranPelunasan();
        }

        throw new DataException('Jenis pembayaran tidak dikenal.');
    }

    // Mencatat pembayaran baru dengan status Pending.
    public function tambah(array $data): string
    {
        $this->koneksi->beginTransaction();

        try {
            $info = $this->ambilSatu(
                'SELECT k.harga_sewa AS tagihan,
                        COALESCE((SELECT SUM(b.jumlah_bayar) FROM pembayaran b
                                  WHERE b.id_sewa = s.id_sewa AND b.status <> \'Ditolak\'), 0) AS dibayar
                 FROM sewa s JOIN kamar k ON s.id_kamar = k.id_kamar
                 WHERE s.id_sewa = ? FOR UPDATE',
                [$data['id_sewa']]
            );

            if ($info === null) {
                throw new DataException('Data sewa tidak ditemukan.');
            }

            $sisa = (float) $info['tagihan'] - (float) $info['dibayar'];

            if ($sisa <= 0) {
                throw new DataException('Tagihan sewa ini sudah lunas.');
            }

            $this->aturanUntuk($data['jenis_pembayaran'])->periksa(
                (float) $data['jumlah_bayar'],
                $sisa
            );

            $id = $this->sisipkanDenganId('PB', [
                'id_sewa'          => $data['id_sewa'],
                'jumlah_bayar'     => $data['jumlah_bayar'],
                'jenis_pembayaran' => $data['jenis_pembayaran'],
                'bukti_transfer'   => $data['bukti_transfer'],
                'status'           => 'Pending',
            ]);

            $this->koneksi->commit();

            return $id;

        } catch (Throwable $e) {
            if ($this->koneksi->inTransaction()) {
                $this->koneksi->rollBack();
            }

            throw $e;
        }
    }

    // Admin memutuskan pembayaran Pending.
    public function putuskan(string $id, string $keputusan, string $idAdmin): void
    {
        if (!in_array($keputusan, ['Terverifikasi', 'Ditolak'], true)) {
            throw new DataException('Keputusan tidak valid.');
        }

        $diubah = $this->qb()
            ->dimana('id_pembayaran', '=', $id)
            ->dimana('status', '=', 'Pending')
            ->ubah([
                'status' => $keputusan,
                'id_admin' => $idAdmin
            ]);

        if ($diubah === 0) {
            throw new DataException('Pembayaran tidak ditemukan atau sudah diproses.');
        }
    }

    public function totalTerverifikasi(): float
    {
        return $this->qb()
            ->dimana('status', '=', 'Terverifikasi')
            ->jumlahkan('jumlah_bayar');
    }

    public function jumlahPending(): int
    {
        return $this->qb()
            ->dimana('status', '=', 'Pending')
            ->hitung();
    }
}
