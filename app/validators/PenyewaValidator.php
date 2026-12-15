<?php
class PenyewaValidator extends Validator
{
    public const JENIS = ['Perorangan', 'Instansi', 'Rombongan'];

    protected function aturan(array $input): void
    {
        $this->teks($input, 'nama_penyewa', 'Nama penyewa', 100);
        $this->pilihan($input, 'jenis_penyewa', 'Jenis penyewa', self::JENIS);

        // Validasi jenis kelamin
        $jenisKelamin = $this->ambil($input, 'jenis_kelamin');

        if ($this->data['jenis_penyewa'] === 'Perorangan') {
            if (!in_array($jenisKelamin, ['L', 'P'], true)) {
                $this->error['jenis_kelamin'] = 'Jenis kelamin wajib dipilih.';
            } else {
                $this->data['jenis_kelamin'] = $jenisKelamin;
            }
        } else {
            $this->data['jenis_kelamin'] = null;
        }
        
        $this->teks($input, 'no_hp', 'Nomor HP', 20, '/^08\d{8,12}$/', 'Nomor HP harus diawali 08 dan 10-14 digit.');
        $this->teks($input, 'no_identitas', 'Nomor identitas', 30, '/^\d{8,30}$/', 'Nomor identitas harus berupa 8-30 digit angka.');
    }
}
