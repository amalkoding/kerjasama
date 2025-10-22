<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\InstansiModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class InstansiController extends BaseController
{
    use ResponseTrait;

    protected $instansiModel;

    public function __construct()
    {
        $this->instansiModel = new InstansiModel();
    }

    public function index()
    {
        $instansi = $this->instansiModel->findAll();
        return $this->respond(['data' => $instansi], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $instansi = $this->instansiModel->find($id);
        if (!$instansi) {
            return $this->failNotFound('Instansi not found');
        }
        return $this->respond(['data' => $instansi], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'nama_instansi' => 'required|min_length[3]|max_length[255]|is_unique[instansi.nama_instansi]',
            'jenis_instansi' => 'required|in_list[Perguruan Tinggi,Industri/Perusahaan,Kementerian/Lembaga,Organisasi Non-Profit,Internasional]',
            'alamat' => 'required',
            'kontak_person' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $instansiData = [
            'nama_instansi' => $data['nama_instansi'],
            'jenis_instansi' => $data['jenis_instansi'],
            'alamat' => $data['alamat'],
            'kontak_person' => $data['kontak_person'],
        ];

        if ($this->instansiModel->save($instansiData)) {
            return $this->respondCreated(['message' => 'Instansi created successfully']);
        }
        return $this->failServerError('Failed to create instansi');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $existingInstansi = $this->instansiModel->find($id);
        if (!$existingInstansi) {
            return $this->failNotFound('Instansi not found');
        }

        $rules = [
            'nama_instansi' => 'required|min_length[3]|max_length[255]|is_unique[instansi.nama_instansi,id,' . $id . ']',
            'jenis_instansi' => 'required|in_list[Perguruan Tinggi,Industri/Perusahaan,Kementerian/Lembaga,Organisasi Non-Profit,Internasional]',
            'alamat' => 'required',
            'kontak_person' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $instansiData = [
            'id' => $id,
            'nama_instansi' => $data['nama_instansi'],
            'jenis_instansi' => $data['jenis_instansi'],
            'alamat' => $data['alamat'],
            'kontak_person' => $data['kontak_person'],
        ];

        if ($this->instansiModel->save($instansiData)) {
            return $this->respond(['message' => 'Instansi updated successfully'], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update instansi');
    }

    public function delete($id = null)
    {
        $instansi = $this->instansiModel->find($id);
        if (!$instansi) {
            return $this->failNotFound('Instansi not found');
        }

        if ($this->instansiModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Instansi deleted successfully']);
        }
        return $this->failServerError('Failed to delete instansi');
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
        $dataBuilder = $db->table('instansi');

        // Builder for filtered count
        $countBuilder = $db->table('instansi');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('nama_instansi', $searchValue)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('nama_instansi', $searchValue)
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

        // Get total records (without filters)
        $totalRecordsBuilder = $db->table('instansi');
        $totalRecords = $totalRecordsBuilder->countAllResults();

        // Get filtered count
        $recordsFiltered = $countBuilder->countAllResults();

        // Apply limit and get data
        $dataBuilder->limit($length, $start);
        $instansi = $dataBuilder->get()->getResultArray();
        log_message('debug', 'Raw SQL (Data): ' . $dataBuilder->getCompiledSelect());
        log_message('debug', 'Query Result: ' . print_r($instansi, true));

        $response = [
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $instansi,
        ];

        return $this->respond($response, ResponseInterface::HTTP_OK);
    }

    public function deleteAll()
    {
        $ids = $this->request->getPost('ids');
        if (empty($ids) || !is_array($ids)) {
            return $this->failValidationErrors('No IDs provided for deletion');
        }

        $this->instansiModel->whereIn('id', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected instansi deleted successfully']);
    }
}
