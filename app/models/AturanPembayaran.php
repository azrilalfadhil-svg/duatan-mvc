<?php
// Interface: setiap jenis pembayaran punya aturan jumlah sendiri.
interface AturanPembayaran
{
    public function nama(): string;

    // Melempar DataException jika jumlah tidak sesuai aturan.
    // $sisaTagihan = harga sewa kamar dikurangi pembayaran yang belum ditolak.
    public function periksa(float $jumlah, float $sisaTagihan): void;
}
