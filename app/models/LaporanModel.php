<?php
// Ringkasan angka untuk dashboard.
class LaporanModel extends Model
{
    public function ringkasan(): array
    {
        $angka = $this->ambilSatu(
            "SELECT
               (SELECT COUNT(*) FROM sewa WHERE tgl_keluar IS NULL) AS terisi,
               (SELECT COUNT(*) FROM kamar) AS totalKamar,
               (SELECT COALESCE(SUM(jumlah_bayar),0) FROM pembayaran
                 WHERE status = 'Terverifikasi'
                   AND DATE_FORMAT(tgl_bayar,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')) AS pemasukan,
               (SELECT COUNT(*) FROM sewa
                 WHERE tgl_keluar IS NULL AND DATEDIFF(CURDATE(), tgl_masuk) > 0
                   AND MOD(30 - MOD(DATEDIFF(CURDATE(), tgl_masuk), 30), 30) <= 7) AS jatuhTempo,
               (SELECT COUNT(*) FROM pembayaran WHERE status = 'Pending') AS pending"
        );
        $angka['daftar'] = $this->ambilSemua(
            "SELECT py.nama_penyewa, k.nomor_kamar, p.jumlah_bayar, p.bukti_transfer, p.status
             FROM pembayaran p
             JOIN sewa s ON p.id_sewa = s.id_sewa
             JOIN penyewa py ON s.id_penyewa = py.id_penyewa
             JOIN kamar k ON s.id_kamar = k.id_kamar
             ORDER BY p.status = 'Pending' DESC, p.tgl_bayar DESC LIMIT 5"
        );
        return $angka;
    }
}
