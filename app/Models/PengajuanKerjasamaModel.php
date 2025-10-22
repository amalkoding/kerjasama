<?php

namespace App\Models;

use CodeIgniter\Model;

class PengajuanKerjasamaModel extends Model
{
    protected $table = 'pengajuan_kerjasama';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'nama',
        'email',
        'instansi',
        'deskripsi',
        'status',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
