<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table      = 'project';
    protected $primaryKey = 'id_project';

    protected $allowedFields = [
        'judul_project',
        'deskripsi',
        'foto',
        'tanggal',
        'status'
    ];

    // karena di tabel hanya ada created_at
    protected $useTimestamps = false;
}
