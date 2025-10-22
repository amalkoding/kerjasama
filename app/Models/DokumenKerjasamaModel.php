<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumenKerjasamaModel extends Model
{
    protected $table = 'dokumen_kerjasama';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'id_kerjasama',
        'nama_file',
        'path_file',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Define the relationship with KerjasamaModel
    public function getKerjasama()
    {
        return $this->belongsTo('App\Models\KerjasamaModel', 'id_kerjasama', 'id');
    }
}
