<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProgramModel;

class Program extends BaseController
{
    protected $programModel;

    public function __construct()
    {
        $this->programModel = new ProgramModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Program Management',
            'program' => $this->programModel->findAll(),
        ];
        return view('program/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Program',
            'validation' => \Config\Services::validation(),
        ];
        return view('program/create', $data);
    }

    public function edit($id = null)
    {
        $program = $this->programModel->find($id);
        if (!$program) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Program not found');
        }

        $data = [
            'title' => 'Edit Program',
            'program' => $program,
            'validation' => \Config\Services::validation(),
        ];
        return view('program/edit', $data);
    }
}
