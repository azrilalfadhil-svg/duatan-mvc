<?php
// Pelunasan: jumlah harus sama persis dengan sisa tagihan.
class PembayaranPelunasan implements AturanPembayaran
{
    public function nama(): string { return 'Pelunasan'; }

    public function periksa(float $jumlah, float $sisaTagihan): void
    {
        if (abs($jumlah - $sisaTagihan) > 0.001) {
            throw new DataException('Jumlah pelunasan harus sama dengan sisa tagihan (' . Tampilan::rupiah($sisaTagihan) . ').');
        }
    }
}
