<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PengajuanKerjasamaModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class PengajuanKerjasamaController extends BaseController
{
    use ResponseTrait;

    protected $pengajuanModel;

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanKerjasamaModel();
    }

    public function index()
    {
        $pengajuan = $this->pengajuanModel->findAll();
        return $this->respond(['data' => $pengajuan], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $pengajuan = $this->pengajuanModel->find($id);
        if (!$pengajuan) {
            return $this->failNotFound('Pengajuan Kerjasama not found');
        }
        return $this->respond(['data' => $pengajuan], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'nama' => 'required|min_length[3]|max_length[255]',
            'email' => 'required|valid_email',
            'instansi' => 'required|min_length[3]|max_length[255]',
            'deskripsi' => 'required',
            'status' => 'permit_empty|in_list[pending,approved,rejected]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $pengajuanData = [
            'nama' => $data['nama'],
            'email' => $data['email'],
            'instansi' => $data['instansi'],
            'deskripsi' => $data['deskripsi'],
            'status' => $data['status'] ?? 'pending',
        ];

        if ($this->pengajuanModel->save($pengajuanData)) {
            return $this->respondCreated(['message' => 'Pengajuan Kerjasama created successfully']);
        }
        return $this->failServerError('Failed to create Pengajuan Kerjasama');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $existingPengajuan = $this->pengajuanModel->find($id);
        if (!$existingPengajuan) {
            return $this->failNotFound('Pengajuan Kerjasama not found');
        }

        $rules = [
            'nama' => 'required|min_length[3]|max_length[255]',
            'email' => 'required|valid_email',
            'instansi' => 'required|min_length[3]|max_length[255]',
            'deskripsi' => 'required',
            'status' => 'permit_empty|in_list[pending,approved,rejected]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $pengajuanData = [
            'id' => $id,
            'nama' => $data['nama'],
            'email' => $data['email'],
            'instansi' => $data['instansi'],
            'deskripsi' => $data['deskripsi'],
            'status' => $data['status'] ?? 'pending',
        ];

        if ($this->pengajuanModel->save($pengajuanData)) {
            return $this->respond(['message' => 'Pengajuan Kerjasama updated successfully'], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update Pengajuan Kerjasama');
    }

    public function delete($id = null)
    {
        $pengajuan = $this->pengajuanModel->find($id);
        if (!$pengajuan) {
            return $this->failNotFound('Pengajuan Kerjasama not found');
        }

        if ($this->pengajuanModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Pengajuan Kerjasama deleted successfully']);
        }
        return $this->failServerError('Failed to delete Pengajuan Kerjasama');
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

        // Builder for data retrieval
        $dataBuilder = $db->table('pengajuan_kerjasama');

        // Builder for filtered count
        $countBuilder = $db->table('pengajuan_kerjasama');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('nama', $searchValue)
                ->orLike('email', $searchValue)
                ->orLike('instansi', $searchValue)
                ->orLike('deskripsi', $searchValue)
                ->orLike('status', $searchValue)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('nama', $searchValue)
                ->orLike('email', $searchValue)
                ->orLike('instansi', $searchValue)
                ->orLike('deskripsi', $searchValue)
                ->orLike('status', $searchValue)
                ->groupEnd();
        }

        // Sorting
        $order = $postData['order'][0] ?? null;
        if ($order) {
            $columnIdx = $order['column'];
            $column = $postData['columns'][$columnIdx]['data'];
            $dir = $order['dir'];
            $dataBuilder->orderBy($column, $dir);
        }

        // Get total records
        $totalRecordsBuilder = $db->table('pengajuan_kerjasama');
        $totalRecords = $totalRecordsBuilder->countAllResults();

        // Get filtered count
        $recordsFiltered = $countBuilder->countAllResults();

        // Apply limit and get data
        $dataBuilder->limit($length, $start);
        $pengajuan = $dataBuilder->get()->getResultArray();

        $response = [
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $pengajuan,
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

        $this->pengajuanModel->whereIn('id', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected Pengajuan Kerjasama deleted successfully', 'csrf_hash' => csrf_hash()]);
    }
}
