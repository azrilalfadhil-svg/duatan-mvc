<?php
class PenggunaModel extends Model
{
    protected string $tabel = 'admin';
    protected string $kunci = 'id_admin';

    public function cariByUsername(string $username): ?array
    {
        return $this->qb()->dimana('username', '=', $username)->pertama();
    }
}
