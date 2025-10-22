<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\LuaranModel;
use App\Models\AktivitasKerjasamaModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class LuaranController extends BaseController
{
    use ResponseTrait;

    protected $luaranModel;
    protected $aktivitasModel;

    public function __construct()
    {
        $this->luaranModel = new LuaranModel();
        $this->aktivitasModel = new AktivitasKerjasamaModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $luaran = $db->table('luaran')
            ->select('luaran.*, aktivitas_kerjasama.nama_aktivitas as aktivitas_nama')
            ->join('aktivitas_kerjasama', 'aktivitas_kerjasama.id = luaran.id_aktivitas', 'left')
            ->get()
            ->getResultArray();

        foreach ($luaran as &$item) {
            $item['aktivitas'] = [
                'nama_aktivitas' => $item['aktivitas_nama']
            ];
            unset($item['aktivitas_nama']);
        }

        return $this->respond(['data' => $luaran], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $db = \Config\Database::connect();
        $luaran = $db->table('luaran')
            ->select('luaran.*, aktivitas_kerjasama.nama_aktivitas as aktivitas_nama')
            ->join('aktivitas_kerjasama', 'aktivitas_kerjasama.id = luaran.id_aktivitas', 'left')
            ->getWhere(['luaran.id_luaran' => $id])
            ->getRowArray();

        if (!$luaran) {
            return $this->failNotFound('Luaran not found');
        }

        $luaran['aktivitas'] = [
            'nama_aktivitas' => $luaran['aktivitas_nama']
        ];
        unset($luaran['aktivitas_nama']);

        return $this->respond(['data' => $luaran], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $rules = [
            'id_aktivitas' => 'required|is_natural_no_zero|is_not_unique[aktivitas_kerjasama.id]',
            'jenis_luaran' => 'required|min_length[3]|max_length[100]',
            'target' => 'required',
            'realisasi' => 'permit_empty',
            'dokumen' => 'uploaded[dokumen]|max_size[dokumen,2048]|ext_in[dokumen,pdf,doc,docx,jpg,png]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $luaranData = [
            'id_aktivitas' => $this->request->getVar('id_aktivitas'),
            'jenis_luaran' => $this->request->getVar('jenis_luaran'),
            'target' => $this->request->getVar('target'),
            'realisasi' => $this->request->getVar('realisasi') ?? null,
        ];

        if ($file = $this->request->getFile('dokumen')) {
            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . '../public/uploads/luaran/', $newName);
                $luaranData['dokumen'] = 'uploads/luaran/' . $newName;
            }
        }

        if ($this->luaranModel->save($luaranData)) {
            $id = $this->luaranModel->insertID();
            $db = \Config\Database::connect();
            $luaran = $db->table('luaran')
                ->select('luaran.*, aktivitas_kerjasama.nama_aktivitas as aktivitas_nama')
                ->join('aktivitas_kerjasama', 'aktivitas_kerjasama.id = luaran.id_aktivitas', 'left')
                ->getWhere(['luaran.id_luaran' => $id])
                ->getRowArray();

            if ($luaran) {
                $luaran['aktivitas'] = [
                    'nama_aktivitas' => $luaran['aktivitas_nama']
                ];
                unset($luaran['aktivitas_nama']);
            }

            return $this->respondCreated(['data' => $luaran]);
        }
        return $this->failServerError('Failed to create luaran');
    }

    public function update($id = null)
    {
        $existingLuaran = $this->luaranModel->find($id);
        if (!$existingLuaran) {
            return $this->failNotFound('Luaran not found');
        }

        $rules = [
            'id_aktivitas' => 'required|is_natural_no_zero|is_not_unique[aktivitas_kerjasama.id]',
            'jenis_luaran' => 'required|min_length[3]|max_length[100]',
            'target' => 'required',
            'realisasi' => 'permit_empty',
            'dokumen' => 'permit_empty|uploaded[dokumen]|max_size[dokumen,2048]|ext_in[dokumen,pdf,doc,docx,jpg,png]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $luaranData = [
            'id_luaran' => $id,
            'id_aktivitas' => $this->request->getVar('id_aktivitas'),
            'jenis_luaran' => $this->request->getVar('jenis_luaran'),
            'target' => $this->request->getVar('target'),
            'realisasi' => $this->request->getVar('realisasi') ?? null,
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
            $db = \Config\Database::connect();
            $luaran = $db->table('luaran')
                ->select('luaran.*, aktivitas_kerjasama.nama_aktivitas as aktivitas_nama')
                ->join('aktivitas_kerjasama', 'aktivitas_kerjasama.id = luaran.id_aktivitas', 'left')
                ->getWhere(['luaran.id_luaran' => $id])
                ->getRowArray();

            if ($luaran) {
                $luaran['aktivitas'] = [
                    'nama_aktivitas' => $luaran['aktivitas_nama']
                ];
                unset($luaran['aktivitas_nama']);
            }

            return $this->respond(['data' => $luaran], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update luaran');
    }

    public function delete($id = null)
    {
        $luaran = $this->luaranModel->find($id);
        if (!$luaran) {
            return $this->failNotFound('Luaran not found');
        }

        // Delete file if exists
        if ($luaran['dokumen'] && file_exists(WRITEPATH . '../public/' . $luaran['dokumen'])) {
            unlink(WRITEPATH . '../public/' . $luaran['dokumen']);
        }

        if ($this->luaranModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Luaran deleted successfully']);
        }
        return $this->failServerError('Failed to delete luaran');
    }

    public function data()
    {
        $postData = $this->request->getPost();
        $draw = $postData['draw'] ?? 1;
        $start = $postData['start'] ?? 0;
        $length = $postData['length'] ?? 10;
        $searchValue = $postData['search']['value'] ?? '';

        // Use service('database') to get the database connection
        $db = \Config\Database::connect();

        // Builder for data retrieval with JOIN
        $dataBuilder = $db->table('luaran')
            ->select('luaran.*, aktivitas_kerjasama.nama_aktivitas')
            ->join('aktivitas_kerjasama', 'aktivitas_kerjasama.id = luaran.id_aktivitas', 'left');

        // Builder for filtered count with JOIN
        $countBuilder = $db->table('luaran')
            ->select('luaran.id_luaran')
            ->join('aktivitas_kerjasama', 'aktivitas_kerjasama.id = luaran.id_aktivitas', 'left');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('luaran.jenis_luaran', $searchValue)
                ->orLike('luaran.target', $searchValue)
                ->orLike('luaran.dokumen', $searchValue)
                ->orLike('aktivitas_kerjasama.nama_aktivitas', $searchValue)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('luaran.jenis_luaran', $searchValue)
                ->orLike('luaran.target', $searchValue)
                ->orLike('luaran.dokumen', $searchValue)
                ->orLike('aktivitas_kerjasama.nama_aktivitas', $searchValue)
                ->groupEnd();
        }

        $order = $postData['order'][0] ?? null;
        if ($order) {
            $columnIdx = $order['column'];
            $column = $postData['columns'][$columnIdx]['data'];
            $dir = $order['dir'];
            $dataBuilder->orderBy($column, $dir);
        }

        // Get total records (without JOIN, using a separate query)
        $totalRecordsBuilder = $db->table('luaran');
        $totalRecords = $totalRecordsBuilder->countAllResults();

        // Get filtered count
        $recordsFiltered = $countBuilder->countAllResults();

        // Apply limit and get data
        $dataBuilder->limit($length, $start);
        $luaran = $dataBuilder->get()->getResultArray();
        log_message('debug', 'Raw SQL (Data): ' . $dataBuilder->getCompiledSelect());
        log_message('debug', 'Query Result: ' . print_r($luaran, true));

        $response = [
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $luaran,
            'csrf_hash' => csrf_hash(),
        ];

        return $this->respond($response, ResponseInterface::HTTP_OK);
    }

    public function deleteAll()
    {
        $ids = $this->request->getPost('ids');
        if (empty($ids) || !is_array($ids)) {
            return $this->failValidationErrors('No IDs provided for deletion');
        }

        // Delete files for selected IDs
        foreach ($ids as $id) {
            $luaran = $this->luaranModel->find($id);
            if ($luaran && $luaran['dokumen'] && file_exists(WRITEPATH . '../public/' . $luaran['dokumen'])) {
                unlink(WRITEPATH . '../public/' . $luaran['dokumen']);
            }
        }

        $this->luaranModel->whereIn('id_luaran', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected luaran deleted successfully']);
    }
}
