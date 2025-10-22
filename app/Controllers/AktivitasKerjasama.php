<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AktivitasKerjasamaModel;
use App\Models\KerjasamaModel;

class AktivitasKerjasama extends BaseController
{
    protected $aktivitasKerjasamaModel;
    protected $kerjasamaModel;

    public function __construct()
    {
        $this->aktivitasKerjasamaModel = new AktivitasKerjasamaModel();
        $this->kerjasamaModel = new KerjasamaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Aktivitas Kerjasama Management',
            'aktivitas' => $this->aktivitasKerjasamaModel->findAll(),
        ];
        return view('aktivitas_kerjasama/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Aktivitas Kerjasama',
            'validation' => \Config\Services::validation(),
            'kerjasama' => $this->kerjasamaModel->findAll(), // For dropdown
        ];
        return view('aktivitas_kerjasama/create', $data);
    }

    public function edit($id = null)
    {
        $aktivitas = $this->aktivitasKerjasamaModel->find($id);
        if (!$aktivitas) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Aktivitas Kerjasama not found');
        }

        $data = [
            'title' => 'Edit Aktivitas Kerjasama',
            'aktivitas' => $aktivitas,
            'validation' => \Config\Services::validation(),
            'kerjasama' => $this->kerjasamaModel->findAll(), // For dropdown
        ];
        return view('aktivitas_kerjasama/edit', $data);
    }
}
