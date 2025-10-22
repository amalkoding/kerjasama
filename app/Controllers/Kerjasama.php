<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KerjasamaModel;
use App\Models\InstansiModel;
use App\Models\DokumenKerjasamaModel;
use App\Models\AktivitasKerjasamaModel;
use App\Models\PenggiatKerjasamaModel;

class Kerjasama extends BaseController
{
    protected $kerjasamaModel;
    protected $instansiModel;
    protected $dokumenKerjasamaModel;
    protected $aktivitasKerjasamaModel;
    protected $penggiatKerjasamaModel;

    public function __construct()
    {
        $this->kerjasamaModel = new KerjasamaModel();
        $this->instansiModel = new InstansiModel();
        $this->dokumenKerjasamaModel = new DokumenKerjasamaModel();
        $this->aktivitasKerjasamaModel = new AktivitasKerjasamaModel();
        $this->penggiatKerjasamaModel = new PenggiatKerjasamaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kerjasama Management',
            'kerjasama' => $this->kerjasamaModel->findAll(),
        ];
        return view('kerjasama/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Kerjasama',
            'instansi' => $this->instansiModel->findAll(),
            'validation' => \Config\Services::validation(),
        ];
        return view('kerjasama/create', $data);
    }

    public function edit($id = null)
    {
        $kerjasama = $this->kerjasamaModel->find($id);
        if (!$kerjasama) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kerjasama not found');
        }

        $data = [
            'title' => 'Edit Kerjasama',
            'kerjasama' => $kerjasama,
            'instansi' => $this->instansiModel->findAll(),
            'dokumen' => $this->dokumenKerjasamaModel->where('id_kerjasama', $id)->findAll(),
            'aktivitas' => $this->aktivitasKerjasamaModel->where('id_kerjasama', $id)->findAll(),
            'penggiat' => $this->penggiatKerjasamaModel->where('id_kerjasama', $id)->findAll(),
            'validation' => \Config\Services::validation(),
        ];
        return view('kerjasama/edit', $data);
    }
}
