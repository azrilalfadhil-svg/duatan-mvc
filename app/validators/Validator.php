<?php
// Class induk validator (template method): validasi() memanggil aturan() milik class turunan.
// Jika ada error, dilempar ValidasiException; jika lolos, dikembalikan data yang sudah dirapikan.
abstract class Validator
{
    protected $data = [];
    protected $error = [];

    abstract protected function aturan(array $input): void;

    public function validasi(array $input): array
    {
        $this->data = [];
        $this->error = [];
        $this->aturan($input);

        if (count($this->error) > 0) {
            throw new ValidasiException($this->error, $this->data);
        }
        return $this->data;
    }

    // Hanya string yang diterima; spasi di awal/akhir dibuang.
    protected function ambil(array $input, string $nama): string
    {
        return (isset($input[$nama]) && is_string($input[$nama])) ? trim($input[$nama]) : '';
    }

    protected function teks(array $input, string $nama, string $label, int $maks, ?string $pola = null, string $pesanPola = ''): void
    {
        $v = $this->ambil($input, $nama);
        $this->data[$nama] = $v;

        if ($v === '') {
            $this->error[$nama] = $label . ' wajib diisi.';
        } elseif (mb_strlen($v) > $maks) {
            $this->error[$nama] = $label . ' maksimal ' . $maks . ' karakter.';
        } elseif ($pola !== null && !preg_match($pola, $v)) {
            $this->error[$nama] = $pesanPola !== '' ? $pesanPola : $label . ' tidak valid.';
        }
    }

    // Kode data seperti K001 / TP002 / SW003 (dipilih dari dropdown).
    protected function kode(array $input, string $nama, string $label): void
    {
        $v = $this->ambil($input, $nama);
        $this->data[$nama] = $v;

        if ($v === '') {
            $this->error[$nama] = $label . ' wajib dipilih.';
        } elseif (!preg_match('/^[A-Z]{1,3}\d{1,12}$/', $v)) {
            $this->error[$nama] = $label . ' tidak valid.';
        }
    }

    protected function bilangan(array $input, string $nama, string $label, int $min, int $maks): void
    {
        $v = $this->ambil($input, $nama);
        $this->data[$nama] = $v;

        if ($v === '') {
            $this->error[$nama] = $label . ' wajib diisi.';
        } elseif (!ctype_digit($v) || strlen($v) > 9) {
            $this->error[$nama] = $label . ' harus berupa bilangan bulat.';
        } elseif ((int) $v < $min || (int) $v > $maks) {
            $this->error[$nama] = $label . ' harus antara ' . $min . ' dan ' . $maks . '.';
        } else {
            $this->data[$nama] = (int) $v;
        }
    }

    protected function tanggal(array $input, string $nama, string $label): void
    {
        $v = $this->ambil($input, $nama);
        $this->data[$nama] = $v;

        $d = DateTime::createFromFormat('Y-m-d', $v);
        if ($v === '') {
            $this->error[$nama] = $label . ' wajib diisi.';
        } elseif ($d === false || $d->format('Y-m-d') !== $v) {
            $this->error[$nama] = $label . ' tidak valid.';
        }
    }

    protected function pilihan(array $input, string $nama, string $label, array $boleh): void
    {
        $v = $this->ambil($input, $nama);
        $this->data[$nama] = $v;

        if ($v === '') {
            $this->error[$nama] = $label . ' wajib dipilih.';
        } elseif (!in_array($v, $boleh, true)) {
            $this->error[$nama] = $label . ' tidak valid.';
        }
    }
}
