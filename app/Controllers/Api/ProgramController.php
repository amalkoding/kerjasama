<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProgramModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class ProgramController extends BaseController
{
    use ResponseTrait;

    protected $programModel;

    public function __construct()
    {
        $this->programModel = new ProgramModel();
    }

    public function index()
    {
        $program = $this->programModel->findAll();
        return $this->respond(['data' => $program], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $program = $this->programModel->find($id);
        if (!$program) {
            return $this->failNotFound('Program not found');
        }
        return $this->respond(['data' => $program], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'nama_program' => 'required|min_length[3]|max_length[255]|is_unique[program.nama_program]',
            'deskripsi_program' => 'required',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $programData = [
            'nama_program' => $data['nama_program'],
            'deskripsi_program' => $data['deskripsi_program'],
        ];

        if ($this->programModel->save($programData)) {
            return $this->respondCreated(['message' => 'Program created successfully']);
        }
        return $this->failServerError('Failed to create program');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $existingProgram = $this->programModel->find($id);
        if (!$existingProgram) {
            return $this->failNotFound('Program not found');
        }

        $rules = [
            'nama_program' => 'required|min_length[3]|max_length[255]|is_unique[program.nama_program,id,' . $id . ']',
            'deskripsi_program' => 'required',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $programData = [
            'id' => $id,
            'nama_program' => $data['nama_program'],
            'deskripsi_program' => $data['deskripsi_program'],
        ];

        if ($this->programModel->save($programData)) {
            return $this->respond(['message' => 'Program updated successfully'], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update program');
    }

    public function delete($id = null)
    {
        $program = $this->programModel->find($id);
        if (!$program) {
            return $this->failNotFound('Program not found');
        }

        if ($this->programModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Program deleted successfully']);
        }
        return $this->failServerError('Failed to delete program');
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
        $dataBuilder = $db->table('program');

        // Builder for filtered count
        $countBuilder = $db->table('program');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('nama_program', $searchValue)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('nama_program', $searchValue)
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
        $totalRecordsBuilder = $db->table('program');
        $totalRecords = $totalRecordsBuilder->countAllResults();

        // Get filtered count
        $recordsFiltered = $countBuilder->countAllResults();

        // Apply limit and get data
        $dataBuilder->limit($length, $start);
        $program = $dataBuilder->get()->getResultArray();
        log_message('debug', 'Raw SQL (Data): ' . $dataBuilder->getCompiledSelect());
        log_message('debug', 'Query Result: ' . print_r($program, true));

        $response = [
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $program,
        ];

        return $this->respond($response, ResponseInterface::HTTP_OK);
    }

    public function deleteAll()
    {
        $ids = $this->request->getPost('ids');
        if (empty($ids) || !is_array($ids)) {
            return $this->failValidationErrors('No IDs provided for deletion');
        }

        $this->programModel->whereIn('id', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected program deleted successfully']);
    }
}
