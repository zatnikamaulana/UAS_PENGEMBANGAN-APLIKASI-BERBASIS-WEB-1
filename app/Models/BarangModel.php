<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table      = 'barang';
    protected $primaryKey = 'id_barang';

    protected $allowedFields = [
        'nama_barang',
        'deskripsi',
        'harga',
        'stok',
        'foto',
        'status'
    ];

    // karena di tabel hanya ada created_at
    protected $useTimestamps = false;
}
