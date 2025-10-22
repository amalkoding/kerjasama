<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PenggiatKerjasamaModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class PenggiatKerjasamaController extends BaseController
{
    use ResponseTrait;

    protected $penggiatKerjasamaModel;

    public function __construct()
    {
        $this->penggiatKerjasamaModel = new PenggiatKerjasamaModel();
    }

    public function index()
    {
        $penggiat = $this->penggiatKerjasamaModel->findAll();
        return $this->respond(['data' => $penggiat], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $penggiat = $this->penggiatKerjasamaModel->find($id);
        if (!$penggiat) {
            return $this->failNotFound('Penggiat Kerjasama not found');
        }
        return $this->respond(['data' => $penggiat], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'id_kerjasama' => 'required|is_natural_no_zero',
            'nama_instansi' => 'required|min_length[3]|max_length[255]',
            'alamat' => 'required',
            'nama' => 'required|min_length[3]|max_length[100]',
            'jabatan' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $penggiatData = [
            'id_kerjasama' => $data['id_kerjasama'],
            'nama_instansi' => $data['nama_instansi'],
            'alamat' => $data['alamat'],
            'nama' => $data['nama'],
            'jabatan' => $data['jabatan'],
        ];

        if ($this->penggiatKerjasamaModel->save($penggiatData)) {
            return $this->respondCreated(['message' => 'Penggiat Kerjasama created successfully']);
        }
        return $this->failServerError('Failed to create Penggiat Kerjasama');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $existingPenggiat = $this->penggiatKerjasamaModel->find($id);
        if (!$existingPenggiat) {
            return $this->failNotFound('Penggiat Kerjasama not found');
        }

        $rules = [
            'id_kerjasama' => 'required|is_natural_no_zero',
            'nama_instansi' => 'required|min_length[3]|max_length[255]',
            'alamat' => 'required',
            'nama' => 'required|min_length[3]|max_length[100]',
            'jabatan' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $penggiatData = [
            'id' => $id,
            'id_kerjasama' => $data['id_kerjasama'],
            'nama_instansi' => $data['nama_instansi'],
            'alamat' => $data['alamat'],
            'nama' => $data['nama'],
            'jabatan' => $data['jabatan'],
        ];

        if ($this->penggiatKerjasamaModel->save($penggiatData)) {
            return $this->respond(['message' => 'Penggiat Kerjasama updated successfully'], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update Penggiat Kerjasama');
    }

    public function delete($id = null)
    {
        $penggiat = $this->penggiatKerjasamaModel->find($id);
        if (!$penggiat) {
            return $this->failNotFound('Penggiat Kerjasama not found');
        }

        if ($this->penggiatKerjasamaModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Penggiat Kerjasama deleted successfully']);
        }
        return $this->failServerError('Failed to delete Penggiat Kerjasama');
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
        $dataBuilder = $db->table('penggiat_kerjasama')
            ->select('penggiat_kerjasama.*, kerjasama.kode_dokumen, kerjasama.judul_kerjasama')
            ->join('kerjasama', 'kerjasama.id = penggiat_kerjasama.id_kerjasama', 'left');

        // Builder for filtered count with JOIN
        $countBuilder = $db->table('penggiat_kerjasama')
            ->select('penggiat_kerjasama.id') // Adjust 'id' to the primary key of penggiat_kerjasama if different
            ->join('kerjasama', 'kerjasama.id = penggiat_kerjasama.id_kerjasama', 'left');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('penggiat_kerjasama.nama_instansi', $searchValue)
                ->orLike('penggiat_kerjasama.nama', $searchValue)
                ->orLike('kerjasama.kode_dokumen', $searchValue)
                ->orLike('kerjasama.judul_kerjasama', $searchValue)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('penggiat_kerjasama.nama_instansi', $searchValue)
                ->orLike('penggiat_kerjasama.nama', $searchValue)
                ->orLike('kerjasama.kode_dokumen', $searchValue)
                ->orLike('kerjasama.judul_kerjasama', $searchValue)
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

        // Get total records (without JOIN)
        $totalRecordsBuilder = $db->table('penggiat_kerjasama');
        $totalRecords = $totalRecordsBuilder->countAllResults();

        // Get filtered count
        $recordsFiltered = $countBuilder->countAllResults();

        // Apply limit and get data
        $dataBuilder->limit($length, $start);
        $penggiat = $dataBuilder->get()->getResultArray();
        log_message('debug', 'Raw SQL (Data): ' . $dataBuilder->getCompiledSelect());
        log_message('debug', 'Query Result: ' . print_r($penggiat, true));

        $response = [
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $penggiat,
        ];

        return $this->respond($response, ResponseInterface::HTTP_OK);
    }

    public function deleteAll()
    {
        $ids = $this->request->getPost('ids');
        if (empty($ids) || !is_array($ids)) {
            return $this->failValidationErrors('No IDs provided for deletion');
        }

        $this->penggiatKerjasamaModel->whereIn('id', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected Penggiat Kerjasama deleted successfully']);
    }
}
