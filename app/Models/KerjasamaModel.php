<?php

namespace App\Models;

use CodeIgniter\Model;

class KerjasamaModel extends Model
{
    protected $table = 'kerjasama';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'kode_dokumen',
        'judul_kerjasama',
        'jenis_dokumen',
        'id_instansi',
        'status_kerjasama',
        'tanggal_mulai',
        'tanggal_selesai',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Method to get Kerjasama data with related Instansi
    public function withInstansi()
    {
        return $this->select('kerjasama.*, instansi.nama_instansi')
            ->join('instansi', 'instansi.id = kerjasama.id_instansi', 'left');
    }
}
