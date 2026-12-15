<?php
// Query builder sederhana. Nilai dari pengguna SELALU dikirim lewat prepared statement (tanda ?).
// Nama tabel/kolom hanya ditulis oleh programmer di Model, tidak pernah berasal dari input pengguna.
class QueryBuilder
{
    private const OPERATOR = ['=', '!=', '<', '>', '<=', '>=', 'LIKE'];

    private PDO $koneksi;
    private string $tabel;
    private string $kolom = '*';
    private array $join = [];
    private array $syarat = [];
    private array $nilai = [];
    private ?string $urutan = null;
    private ?int $batas = null;

    public function __construct(PDO $koneksi, string $tabel)
    {
        $this->koneksi = $koneksi;
        $this->tabel = $tabel;
    }

    public function pilih(string ...$kolom): self
    {
        $this->kolom = implode(', ', $kolom);
        return $this;
    }

    public function gabung(string $tabel, string $kiri, string $kanan, string $jenis = 'INNER'): self
    {
        $this->join[] = $jenis . ' JOIN ' . $tabel . ' ON ' . $kiri . ' = ' . $kanan;
        return $this;
    }

    public function dimana(string $kolom, string $operator, $nilai): self
    {
        if (!in_array($operator, self::OPERATOR, true)) {
            throw new InvalidArgumentException('Operator tidak dikenal: ' . $operator);
        }
        $this->syarat[] = $kolom . ' ' . $operator . ' ?';
        $this->nilai[] = $nilai;
        return $this;
    }

    public function dimanaNull(string $kolom): self
    {
        $this->syarat[] = $kolom . ' IS NULL';
        return $this;
    }

    public function urutkan(string $kolom, string $arah = 'ASC'): self
    {
        $this->urutan = $kolom . ' ' . (strtoupper($arah) === 'DESC' ? 'DESC' : 'ASC');
        return $this;
    }

    public function batasi(int $jumlah): self
    {
        $this->batas = $jumlah;
        return $this;
    }

    // ----- membaca data -----

    public function ambil(): array
    {
        $stmt = $this->koneksi->prepare($this->sqlSelect());
        $stmt->execute($this->nilai);
        return $stmt->fetchAll();
    }

    public function pertama(): ?array
    {
        $this->batas = 1;
        $hasil = $this->ambil();
        return $hasil[0] ?? null;
    }

    public function hitung(): int
    {
        $this->kolom = 'COUNT(*) AS total';
        return (int) $this->pertama()['total'];
    }

    public function jumlahkan(string $kolom): float
    {
        $this->kolom = 'COALESCE(SUM(' . $kolom . '), 0) AS total';
        return (float) $this->pertama()['total'];
    }

    // ----- mengubah data -----

    public function sisipkan(array $data): int
    {
        $sql = 'INSERT INTO ' . $this->tabel . ' (' . implode(', ', array_keys($data)) . ')'
             . ' VALUES (' . implode(', ', array_fill(0, count($data), '?')) . ')';
        $this->koneksi->prepare($sql)->execute(array_values($data));
        return (int) $this->koneksi->lastInsertId();
    }

    public function ubah(array $data): int
    {
        $this->wajibAdaSyarat('UPDATE');
        $set = implode(', ', array_map(function ($kolom) { return $kolom . ' = ?'; }, array_keys($data)));
        $stmt = $this->koneksi->prepare('UPDATE ' . $this->tabel . ' SET ' . $set . $this->sqlWhere());
        $stmt->execute(array_merge(array_values($data), $this->nilai));
        return $stmt->rowCount();
    }

    public function hapus(): int
    {
        $this->wajibAdaSyarat('DELETE');
        $stmt = $this->koneksi->prepare('DELETE FROM ' . $this->tabel . $this->sqlWhere());
        $stmt->execute($this->nilai);
        return $stmt->rowCount();
    }

    // ----- penyusun SQL -----

    private function wajibAdaSyarat(string $jenis): void
    {
        if (count($this->syarat) === 0) {
            throw new LogicException($jenis . ' tanpa WHERE tidak diizinkan.');
        }
    }

    private function sqlWhere(): string
    {
        return count($this->syarat) ? ' WHERE ' . implode(' AND ', $this->syarat) : '';
    }

    private function sqlSelect(): string
    {
        $sql = 'SELECT ' . $this->kolom . ' FROM ' . $this->tabel;
        if ($this->join) {
            $sql .= ' ' . implode(' ', $this->join);
        }
        $sql .= $this->sqlWhere();
        if ($this->urutan !== null) {
            $sql .= ' ORDER BY ' . $this->urutan;
        }
        if ($this->batas !== null) {
            $sql .= ' LIMIT ' . $this->batas;
        }
        return $sql;
    }
}
