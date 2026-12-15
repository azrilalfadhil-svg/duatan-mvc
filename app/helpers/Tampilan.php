<?php
// Method bantu untuk View: escape HTML, format angka/tanggal, dan membaca kode dari URL.
class Tampilan
{
    public static function escape($nilai): string
    {
        return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
    }

    public static function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }

    public static function tanggal(?string $tanggal): string
    {
        return $tanggal ? date('d-m-Y', strtotime($tanggal)) : '-';
    }

    public static function tanggalWaktu(?string $waktu): string
    {
        return $waktu ? date('d-m-Y H:i', strtotime($waktu)) : '-';
    }

    // Kode data seperti K001 atau SW002: 1-3 huruf besar diikuti angka. Selain itu dianggap tidak valid.
    public static function ambilId($nilai): ?string
    {
        return (is_string($nilai) && preg_match('/^[A-Z]{1,3}\d{1,12}$/', $nilai)) ? $nilai : null;
    }
}

// Singkatan agar View tidak terlalu panjang: e($data) dipakai sebagai pengganti Tampilan::escape($data).
function e($nilai): string
{
    return Tampilan::escape($nilai);
}
