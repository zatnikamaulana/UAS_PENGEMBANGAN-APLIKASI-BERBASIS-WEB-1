<?php

namespace App\Models;

use CodeIgniter\Model;

class JasaModel extends Model
{
    protected $table      = 'jasa';
    protected $primaryKey = 'id_jasa';

    protected $allowedFields = [
        'nama_jasa',
        'deskripsi',
        'harga',
        'estimasi_waktu',
        'foto',
        'status'
    ];

    // karena di tabel hanya ada created_at
    protected $useTimestamps = false;
}
