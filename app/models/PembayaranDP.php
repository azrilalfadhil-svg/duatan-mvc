<?php
// DP: jumlah harus lebih kecil dari sisa tagihan (kalau sama dengan sisa, gunakan Pelunasan).
class PembayaranDP implements AturanPembayaran
{
    public function nama(): string { return 'DP'; }

    public function periksa(float $jumlah, float $sisaTagihan): void
    {
        if ($jumlah >= $sisaTagihan) {
            throw new DataException('Jumlah DP harus lebih kecil dari sisa tagihan (' . Tampilan::rupiah($sisaTagihan) . '). Untuk membayar penuh pilih Pelunasan.');
        }
    }
}
