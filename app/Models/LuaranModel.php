<?php

namespace App\Models;

use CodeIgniter\Model;

class LuaranModel extends Model
{
    protected $table = 'luaran';
    protected $primaryKey = 'id_luaran';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_aktivitas',
        'jenis_luaran',
        'target',
        'realisasi',
        'dokumen',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Define the relationship with AktivitasKerjasamaModel
    public function aktivitas()
    {
        return $this->belongsTo('App\Models\AktivitasKerjasamaModel', 'id_aktivitas', 'id');
    }
}
