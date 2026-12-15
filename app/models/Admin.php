<?php
// Admin guest house. Pada ERD hanya ada satu jenis pengguna, sehingga semua admin berhak penuh.
class Admin extends Pengguna
{
    public function getRole(): string { return 'Admin'; }
}
