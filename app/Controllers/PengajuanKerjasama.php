<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengajuanKerjasamaModel;
use CodeIgniter\HTTP\ResponseInterface;

class PengajuanKerjasama extends BaseController
{
    protected $pengajuanModel;

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanKerjasamaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Pengajuan Kerjasama',
            'pengajuan' => $this->pengajuanModel->findAll(),
        ];
        return view('pengajuan_kerjasama/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Pengajuan Kerjasama',
            'validation' => \Config\Services::validation(),
        ];
        return view('pengajuan_kerjasama/create', $data);
    }

    public function edit($id = null)
    {
        $pengajuan = $this->pengajuanModel->find($id);
        if (!$pengajuan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pengajuan Kerjasama not found');
        }

        $data = [
            'title' => 'Edit Pengajuan Kerjasama',
            'pengajuan' => $pengajuan,
            'validation' => \Config\Services::validation(),
        ];
        return view('pengajuan_kerjasama/edit', $data);
    }
}
