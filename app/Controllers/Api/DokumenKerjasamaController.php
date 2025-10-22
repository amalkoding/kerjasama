<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\DokumenKerjasamaModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class DokumenKerjasamaController extends BaseController
{
    use ResponseTrait;

    protected $dokumenKerjasamaModel;

    public function __construct()
    {
        $this->dokumenKerjasamaModel = new DokumenKerjasamaModel();
    }

    public function index()
    {
        $dokumen = $this->dokumenKerjasamaModel->findAll();
        return $this->respond(['data' => $dokumen], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $dokumen = $this->dokumenKerjasamaModel->find($id);
        if (!$dokumen) {
            return $this->failNotFound('Dokumen Kerjasama not found');
        }
        return $this->respond(['data' => $dokumen], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $rules = [
            'id_kerjasama' => 'required|is_natural_no_zero',
            'nama_file' => 'required|min_length[3]|max_length[255]',
            'file' => 'uploaded[file]|max_size[file,5120]|ext_in[file,pdf,doc,docx]', // 5MB max, PDF/DOC/DOCX
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $file = $this->request->getFile('file');
        if (!$file || !$file->isValid()) {
            return $this->failValidationErrors(['file' => 'Invalid file uploaded']);
        }

        $namaFileSistem = $file->getRandomName(); // Randomized filename
        $pathFile = 'uploads/dokumen_kerjasama/' . $namaFileSistem;

        if ($file->move('uploads/dokumen_kerjasama', $namaFileSistem)) {
            $dokumenData = [
                'id_kerjasama' => $this->request->getPost('id_kerjasama'),
                'nama_file' => $this->request->getPost('nama_file'), // User-provided name
                'path_file' => $pathFile,
            ];

            if ($this->dokumenKerjasamaModel->save($dokumenData)) {
                return $this->respondCreated(['message' => 'Dokumen Kerjasama created successfully']);
            }
            return $this->failServerError('Failed to create Dokumen Kerjasama');
        }
        return $this->failServerError('Failed to upload file');
    }

    public function update($id = null)
    {
        $existingDokumen = $this->dokumenKerjasamaModel->find($id);
        if (!$existingDokumen) {
            return $this->failNotFound('Dokumen Kerjasama not found');
        }

        $rules = [
            'id_kerjasama' => 'required|is_natural_no_zero',
            'nama_file' => 'required|min_length[3]|max_length[255]',
        ];

        $file = $this->request->getFile('file');
        if ($file && $file->isValid()) {
            $rules['file'] = 'uploaded[file]|max_size[file,5120]|ext_in[file,pdf,doc,docx]';
        }

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $dokumenData = [
            'id' => $id,
            'id_kerjasama' => $this->request->getPost('id_kerjasama'),
            'nama_file' => $this->request->getPost('nama_file'), // User-provided name
            'path_file' => $existingDokumen['path_file'], // Retain existing path
        ];

        if ($file && $file->isValid()) {
            // Delete old file if exists
            if (file_exists($existingDokumen['path_file'])) {
                unlink($existingDokumen['path_file']);
            }
            $namaFileSistem = $file->getRandomName(); // New randomized filename
            $pathFile = 'uploads/dokumen_kerjasama/' . $namaFileSistem;
            if ($file->move('uploads/dokumen_kerjasama', $namaFileSistem)) {
                $dokumenData['path_file'] = $pathFile;
            } else {
                return $this->failServerError('Failed to upload file');
            }
        }

        if ($this->dokumenKerjasamaModel->save($dokumenData)) {
            return $this->respond(['message' => 'Dokumen Kerjasama updated successfully'], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update Dokumen Kerjasama');
    }

    public function delete($id = null)
    {
        $dokumen = $this->dokumenKerjasamaModel->find($id);
        if (!$dokumen) {
            return $this->failNotFound('Dokumen Kerjasama not found');
        }

        // Delete the file using path_file
        if (file_exists($dokumen['path_file'])) {
            unlink($dokumen['path_file']);
        }

        if ($this->dokumenKerjasamaModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Dokumen Kerjasama deleted successfully']);
        }
        return $this->failServerError('Failed to delete Dokumen Kerjasama');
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
        $dataBuilder = $db->table('dokumen_kerjasama')
            ->select('dokumen_kerjasama.*, kerjasama.kode_dokumen, kerjasama.judul_kerjasama')
            ->join('kerjasama', 'kerjasama.id = dokumen_kerjasama.id_kerjasama', 'left');

        // Builder for filtered count with JOIN
        $countBuilder = $db->table('dokumen_kerjasama')
            ->select('dokumen_kerjasama.id') // Adjust 'id' to the primary key of dokumen_kerjasama if different
            ->join('kerjasama', 'kerjasama.id = dokumen_kerjasama.id_kerjasama', 'left');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('dokumen_kerjasama.nama_file', $searchValue)
                ->orLike('kerjasama.kode_dokumen', $searchValue)
                ->orLike('kerjasama.judul_kerjasama', $searchValue)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('dokumen_kerjasama.nama_file', $searchValue)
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
        $totalRecordsBuilder = $db->table('dokumen_kerjasama');
        $totalRecords = $totalRecordsBuilder->countAllResults();

        // Get filtered count
        $recordsFiltered = $countBuilder->countAllResults();

        // Apply limit and get data
        $dataBuilder->limit($length, $start);
        $dokumen = $dataBuilder->get()->getResultArray();
        log_message('debug', 'Raw SQL (Data): ' . $dataBuilder->getCompiledSelect());
        log_message('debug', 'Query Result: ' . print_r($dokumen, true));

        $response = [
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $dokumen,
        ];

        return $this->respond($response, ResponseInterface::HTTP_OK);
    }

    public function deleteAll()
    {
        $ids = $this->request->getPost('ids');
        if (empty($ids) || !is_array($ids)) {
            return $this->failValidationErrors('No IDs provided for deletion');
        }

        $dokumen = $this->dokumenKerjasamaModel->whereIn('id', $ids)->find();
        foreach ($dokumen as $doc) {
            // Delete each file using path_file
            if (file_exists($doc['path_file'])) {
                unlink($doc['path_file']);
            }
        }

        $this->dokumenKerjasamaModel->whereIn('id', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected Dokumen Kerjasama deleted successfully']);
    }
}
