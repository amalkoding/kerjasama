<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\InstansiModel;

class Instansi extends BaseController
{
    protected $instansiModel;

    public function __construct()
    {
        $this->instansiModel = new InstansiModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Instansi Management',
            'instansi' => $this->instansiModel->findAll(),
        ];
        return view('instansi/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Instansi',
            'validation' => \Config\Services::validation(),
        ];
        return view('instansi/create', $data);
    }

    public function edit($id = null)
    {
        $instansi = $this->instansiModel->find($id);
        if (!$instansi) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Instansi not found');
        }

        $data = [
            'title' => 'Edit Instansi',
            'instansi' => $instansi,
            'validation' => \Config\Services::validation(),
        ];
        return view('instansi/edit', $data);
    }
}
