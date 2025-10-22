<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AktivitasKerjasamaModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class AktivitasKerjasamaController extends BaseController
{
    use ResponseTrait;

    protected $aktivitasKerjasamaModel;

    public function __construct()
    {
        $this->aktivitasKerjasamaModel = new AktivitasKerjasamaModel();
    }

    public function index()
    {
        $aktivitas = $this->aktivitasKerjasamaModel->findAll();
        return $this->respond(['data' => $aktivitas], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $aktivitas = $this->aktivitasKerjasamaModel->find($id);
        if (!$aktivitas) {
            return $this->failNotFound('Aktivitas Kerjasama not found');
        }
        return $this->respond(['data' => $aktivitas], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'id_kerjasama' => 'required|is_natural_no_zero',
            'nama_aktivitas' => 'required|min_length[3]|max_length[255]',
            'tanggal_mulai' => 'required|valid_date[Y-m-d]',
            'tanggal_selesai' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $aktivitasData = [
            'id_kerjasama' => $data['id_kerjasama'],
            'nama_aktivitas' => $data['nama_aktivitas'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
        ];

        if ($this->aktivitasKerjasamaModel->save($aktivitasData)) {
            return $this->respondCreated(['message' => 'Aktivitas Kerjasama created successfully']);
        }
        return $this->failServerError('Failed to create Aktivitas Kerjasama');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $existingAktivitas = $this->aktivitasKerjasamaModel->find($id);
        if (!$existingAktivitas) {
            return $this->failNotFound('Aktivitas Kerjasama not found');
        }

        $rules = [
            'id_kerjasama' => 'required|is_natural_no_zero',
            'nama_aktivitas' => 'required|min_length[3]|max_length[255]',
            'tanggal_mulai' => 'required|valid_date[Y-m-d]',
            'tanggal_selesai' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $aktivitasData = [
            'id' => $id,
            'id_kerjasama' => $data['id_kerjasama'],
            'nama_aktivitas' => $data['nama_aktivitas'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
        ];

        if ($this->aktivitasKerjasamaModel->save($aktivitasData)) {
            return $this->respond(['message' => 'Aktivitas Kerjasama updated successfully'], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update Aktivitas Kerjasama');
    }

    public function delete($id = null)
    {
        $aktivitas = $this->aktivitasKerjasamaModel->find($id);
        if (!$aktivitas) {
            return $this->failNotFound('Aktivitas Kerjasama not found');
        }

        if ($this->aktivitasKerjasamaModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Aktivitas Kerjasama deleted successfully']);
        }
        return $this->failServerError('Failed to delete Aktivitas Kerjasama');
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
        $dataBuilder = $db->table('aktivitas_kerjasama')
            ->select('aktivitas_kerjasama.*, kerjasama.kode_dokumen, kerjasama.judul_kerjasama')
            ->join('kerjasama', 'kerjasama.id = aktivitas_kerjasama.id_kerjasama', 'left');

        // Builder for filtered count with JOIN
        $countBuilder = $db->table('aktivitas_kerjasama')
            ->select('aktivitas_kerjasama.id') // Adjust 'id' to the primary key of aktivitas_kerjasama if different
            ->join('kerjasama', 'kerjasama.id = aktivitas_kerjasama.id_kerjasama', 'left');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('aktivitas_kerjasama.nama_aktivitas', $searchValue)
                ->orLike('kerjasama.kode_dokumen', $searchValue)
                ->orLike('kerjasama.judul_kerjasama', $searchValue)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('aktivitas_kerjasama.nama_aktivitas', $searchValue)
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
        $totalRecordsBuilder = $db->table('aktivitas_kerjasama');
        $totalRecords = $totalRecordsBuilder->countAllResults();

        // Get filtered count
        $recordsFiltered = $countBuilder->countAllResults();

        // Apply limit and get data
        $dataBuilder->limit($length, $start);
        $aktivitas = $dataBuilder->get()->getResultArray();
        log_message('debug', 'Raw SQL (Data): ' . $dataBuilder->getCompiledSelect());
        log_message('debug', 'Query Result: ' . print_r($aktivitas, true));

        $response = [
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $aktivitas,
        ];

        return $this->respond($response, ResponseInterface::HTTP_OK);
    }

    public function deleteAll()
    {
        $ids = $this->request->getPost('ids');
        if (empty($ids) || !is_array($ids)) {
            return $this->failValidationErrors('No IDs provided for deletion');
        }

        $this->aktivitasKerjasamaModel->whereIn('id', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected Aktivitas Kerjasama deleted successfully']);
    }
}
