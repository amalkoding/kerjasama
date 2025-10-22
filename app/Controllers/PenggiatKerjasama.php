<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PenggiatKerjasamaModel;
use App\Models\KerjasamaModel;

class PenggiatKerjasama extends BaseController
{
    protected $penggiatKerjasamaModel;
    protected $kerjasamaModel;

    public function __construct()
    {
        $this->penggiatKerjasamaModel = new PenggiatKerjasamaModel();
        $this->kerjasamaModel = new KerjasamaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Penggiat Kerjasama Management',
            'penggiat' => $this->penggiatKerjasamaModel->findAll(),
        ];
        return view('penggiat_kerjasama/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Penggiat Kerjasama',
            'validation' => \Config\Services::validation(),
            'kerjasama' => $this->kerjasamaModel->findAll(), // For dropdown
        ];
        return view('penggiat_kerjasama/create', $data);
    }

    public function edit($id = null)
    {
        $penggiat = $this->penggiatKerjasamaModel->find($id);
        if (!$penggiat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Penggiat Kerjasama not found');
        }

        $data = [
            'title' => 'Edit Penggiat Kerjasama',
            'penggiat' => $penggiat,
            'validation' => \Config\Services::validation(),
            'kerjasama' => $this->kerjasamaModel->findAll(), // For dropdown
        ];
        return view('penggiat_kerjasama/edit', $data);
    }
}
