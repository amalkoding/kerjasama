<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LuaranModel;
use App\Models\AktivitasKerjasamaModel;

class Luaran extends BaseController
{
    protected $luaranModel;
    protected $aktivitasModel;

    public function __construct()
    {
        $this->luaranModel = new LuaranModel();
        $this->aktivitasModel = new AktivitasKerjasamaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Luaran Management',
            'luaran' => $this->luaranModel->findAll(),
        ];
        return view('luaran/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Luaran',
            'aktivitas' => $this->aktivitasModel->findAll(),
            'validation' => \Config\Services::validation(),
        ];
        return view('luaran/create', $data);
    }

    public function store()
    {
        $validationRules = [
            'id_aktivitas' => 'required|is_natural_no_zero|is_not_unique[aktivitas_kerjasama.id]',
            'jenis_luaran' => 'required|min_length[3]|max_length[100]',
            'target' => 'required',
            'realisasi' => 'permit_empty',
            'dokumen' => 'uploaded[dokumen]|max_size[dokumen,2048]|ext_in[dokumen,pdf,doc,docx,jpg,png]',
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $luaranData = [
            'id_aktivitas' => $this->request->getVar('id_aktivitas'),
            'jenis_luaran' => $this->request->getVar('jenis_luaran'),
            'target' => $this->request->getVar('target'),
            'realisasi' => $this->request->getVar('realisasi'),
        ];

        if ($file = $this->request->getFile('dokumen')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . '../public/uploads/luaran/', $newName);
                $luaranData['dokumen'] = 'uploads/luaran/' . $newName;
            }
        }

        if ($this->luaranModel->save($luaranData)) {
            return redirect()->to('/luaran')->with('success', 'Luaran created successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create luaran');
    }

    public function edit($id = null)
    {
        $luaran = $this->luaranModel->find($id);
        if (!$luaran) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Luaran not found');
        }

        $data = [
            'title' => 'Edit Luaran',
            'luaran' => $luaran,
            'aktivitas' => $this->aktivitasModel->findAll(),
            'validation' => \Config\Services::validation(),
        ];
        return view('luaran/edit', $data);
    }

    public function update($id = null)
    {
        $validationRules = [
            'id_aktivitas' => 'required|is_natural_no_zero|is_not_unique[aktivitas_kerjasama.id]',
            'jenis_luaran' => 'required|min_length[3]|max_length[100]',
            'target' => 'required',
            'realisasi' => 'permit_empty',
            'dokumen' => 'permit_empty|uploaded[dokumen]|max_size[dokumen,2048]|ext_in[dokumen,pdf,doc,docx,jpg,png]',
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $existingLuaran = $this->luaranModel->find($id);
        if (!$existingLuaran) {
            return redirect()->back()->with('error', 'Luaran not found');
        }

        $luaranData = [
            'id_luaran' => $id,
            'id_aktivitas' => $this->request->getVar('id_aktivitas'),
            'jenis_luaran' => $this->request->getVar('jenis_luaran'),
            'target' => $this->request->getVar('target'),
            'realisasi' => $this->request->getVar('realisasi'),
        ];

        if ($file = $this->request->getFile('dokumen')) {
            if ($file->isValid() && !$file->hasMoved()) {
                // Delete old file if exists
                if ($existingLuaran['dokumen'] && file_exists(WRITEPATH . '../public/' . $existingLuaran['dokumen'])) {
                    unlink(WRITEPATH . '../public/' . $existingLuaran['dokumen']);
                }
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . '../public/uploads/luaran/', $newName);
                $luaranData['dokumen'] = 'uploads/luaran/' . $newName;
            }
        }

        if ($this->luaranModel->save($luaranData)) {
            return redirect()->to('/luaran')->with('success', 'Luaran updated successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update luaran');
    }

    public function delete($id = null)
    {
        $luaran = $this->luaranModel->find($id);
        if (!$luaran) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Luaran not found');
        }

        // Delete file if exists
        if ($luaran['dokumen'] && file_exists(WRITEPATH . '../public/' . $luaran['dokumen'])) {
            unlink(WRITEPATH . '../public/' . $luaran['dokumen']);
        }

        if ($this->luaranModel->delete($id)) {
            return redirect()->to('/luaran')->with('success', 'Luaran deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete luaran');
    }
}
