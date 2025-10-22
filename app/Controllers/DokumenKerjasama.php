<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokumenKerjasamaModel;
use App\Models\KerjasamaModel;

class DokumenKerjasama extends BaseController
{
    protected $dokumenKerjasamaModel;
    protected $kerjasamaModel;

    public function __construct()
    {
        $this->dokumenKerjasamaModel = new DokumenKerjasamaModel();
        $this->kerjasamaModel = new KerjasamaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Dokumen Kerjasama Management',
            'dokumen' => $this->dokumenKerjasamaModel->findAll(),
        ];
        return view('dokumen_kerjasama/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Dokumen Kerjasama',
            'validation' => \Config\Services::validation(),
            'kerjasama' => $this->kerjasamaModel->findAll(), // For dropdown
        ];
        return view('dokumen_kerjasama/create', $data);
    }

    public function edit($id = null)
    {
        $dokumen = $this->dokumenKerjasamaModel->find($id);
        if (!$dokumen) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Dokumen Kerjasama not found');
        }

        $data = [
            'title' => 'Edit Dokumen Kerjasama',
            'dokumen' => $dokumen,
            'validation' => \Config\Services::validation(),
            'kerjasama' => $this->kerjasamaModel->findAll(), // For dropdown
        ];
        return view('dokumen_kerjasama/edit', $data);
    }
}
