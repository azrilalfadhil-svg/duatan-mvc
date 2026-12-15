<?php
// Class induk semua Model. Model hanya mengurus data dan query; tidak ada HTML di sini.
abstract class Model
{
    protected PDO $koneksi;
    protected string $tabel = '';
    protected string $kunci = '';   // nama kolom primary key

    public function __construct(PDO $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    protected function qb(): QueryBuilder
    {
        return new QueryBuilder($this->koneksi, $this->tabel);
    }

    // Untuk query yang terlalu rumit bagi QueryBuilder (subquery, FOR UPDATE, dll).
    protected function ambilSemua(string $sql, array $param = []): array
    {
        $stmt = $this->koneksi->prepare($sql);
        $stmt->execute($param);
        return $stmt->fetchAll();
    }

    protected function ambilSatu(string $sql, array $param = []): ?array
    {
        $stmt = $this->koneksi->prepare($sql);
        $stmt->execute($param);
        $hasil = $stmt->fetch();
        return $hasil === false ? null : $hasil;
    }

    protected function jalankan(string $sql, array $param = []): int
    {
        $stmt = $this->koneksi->prepare($sql);
        $stmt->execute($param);
        return $stmt->rowCount();
    }

    // ID berupa teks (K001, SW002, ...). ID baru = awalan + nomor urut berikutnya.
    // Dipanggil di dalam transaksi dengan FOR UPDATE supaya dua request tidak mendapat ID yang sama.
    protected function idBerikutnya(string $awalan): string
    {
        $mulai = strlen($awalan) + 1;   // posisi angka pertama (bilangan bulat, aman disisipkan ke SQL)
        $baris = $this->ambilSatu(
            'SELECT ' . $this->kunci . ' AS id FROM ' . $this->tabel
            . ' WHERE ' . $this->kunci . ' LIKE ?'
            . ' ORDER BY CAST(SUBSTRING(' . $this->kunci . ', ' . $mulai . ') AS UNSIGNED) DESC LIMIT 1 FOR UPDATE',
            [$awalan . '%']
        );
        $terakhir = $baris === null ? 0 : (int) substr($baris['id'], strlen($awalan));
        return $awalan . str_pad((string) ($terakhir + 1), 3, '0', STR_PAD_LEFT);
    }

    // Menyisipkan baris baru dengan ID otomatis. Mengembalikan ID yang dibuat.
    protected function sisipkanDenganId(string $awalan, array $data): string
    {
        $transaksiSendiri = !$this->koneksi->inTransaction();
        if ($transaksiSendiri) {
            $this->koneksi->beginTransaction();
        }
        try {
            $id = $this->idBerikutnya($awalan);
            $this->qb()->sisipkan([$this->kunci => $id] + $data);
            if ($transaksiSendiri) {
                $this->koneksi->commit();
            }
            return $id;
        } catch (Throwable $e) {
            if ($transaksiSendiri) {
                $this->koneksi->rollBack();
            }
            throw $e;
        }
    }

    public function semua(): array
    {
        return $this->qb()->urutkan($this->kunci)->ambil();
    }

    public function cariById(string $id): ?array
    {
        return $this->qb()->dimana($this->kunci, '=', $id)->pertama();
    }

    public function hitung(): int
    {
        return $this->qb()->hitung();
    }

    public function hapus(string $id): bool
    {
        try {
            return $this->qb()->dimana($this->kunci, '=', $id)->hapus() > 0;
        } catch (PDOException $e) {
            // Kode 1451: baris ini masih dirujuk tabel lain (foreign key).
            if (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1451) {
                throw new DataException('Data masih dipakai oleh data lain sehingga tidak dapat dihapus.');
            }
            throw $e;
        }
    }
}
