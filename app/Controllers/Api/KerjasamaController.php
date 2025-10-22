<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AktivitasKerjasamaModel;
use App\Models\DokumenKerjasamaModel;
use App\Models\KerjasamaModel;
use App\Models\InstansiModel;
use App\Models\PenggiatKerjasamaModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class KerjasamaController extends BaseController
{
    use ResponseTrait;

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

    public function combined()
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Validate Kerjasama
            $kerjasamaRules = [
                'kode_dokumen' => 'required|min_length[3]|max_length[50]|is_unique[kerjasama.kode_dokumen]',
                'judul_kerjasama' => 'required|min_length[3]|max_length[255]',
                'jenis_dokumen' => 'required|in_list[MoU,PKS,IA]',
                'id_instansi' => 'required|is_natural_no_zero|is_not_unique[instansi.id]',
                'status_kerjasama' => 'required|in_list[Berlaku,Kadaluarsa]',
                'tanggal_mulai' => 'required|valid_date[Y-m-d]',
                'tanggal_selesai' => 'required|valid_date[Y-m-d]',
            ];

            $kerjasamaData = [
                'kode_dokumen' => $this->request->getPost('kode_dokumen'),
                'judul_kerjasama' => $this->request->getPost('judul_kerjasama'),
                'jenis_dokumen' => $this->request->getPost('jenis_dokumen'),
                'id_instansi' => $this->request->getPost('id_instansi'),
                'status_kerjasama' => $this->request->getPost('status_kerjasama'),
                'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            ];

            if (!$this->validate($kerjasamaRules)) {
                log_message('error', 'Kerjasama validation errors: ' . json_encode($this->validator->getErrors()));
                return $this->failValidationErrors($this->validator->getErrors());
            }

            $kerjasamaId = $this->kerjasamaModel->insert($kerjasamaData);
            if (!$kerjasamaId) {
                throw new \Exception('Failed to create Kerjasama');
            }

            // Ensure upload directory exists
            $uploadDir = FCPATH . 'uploads/dokumen_kerjasama';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Validate and Save Dokumen Kerjasama (optional)
            $dokumenRules = [
                'dokumen.*.nama_file' => 'permit_empty|min_length[3]|max_length[255]',
                'dokumen.*.file' => 'permit_empty|if_exist|uploaded[dokumen.*.file]|max_size[dokumen.*.file,5120]|ext_in[dokumen.*.file,pdf,doc,docx]',
            ];

            if ($this->request->getPost('dokumen')) {
                if (!$this->validate($dokumenRules)) {
                    log_message('error', 'Dokumen validation errors: ' . json_encode($this->validator->getErrors()));
                    return $this->failValidationErrors($this->validator->getErrors());
                }

                foreach ($this->request->getPost('dokumen') as $index => $dokumen) {
                    $file = $this->request->getFile("dokumen.$index.file");
                    if ($file && $file->isValid() && !empty($dokumen['nama_file'])) {
                        $fileName = $file->getRandomName();
                        if (!$file->move($uploadDir, $fileName)) {
                            log_message('error', "Failed to move file for dokumen.$index: " . $file->getErrorString());
                            throw new \Exception("Failed to move file for dokumen.$index: " . $file->getErrorString());
                        }
                        $dokumenData = [
                            'id_kerjasama' => $kerjasamaId,
                            'nama_file' => $dokumen['nama_file'],
                            'path_file' => 'uploads/dokumen_kerjasama/' . $fileName, // Relative path for public access
                        ];
                        if (!$this->dokumenKerjasamaModel->insert($dokumenData)) {
                            log_message('error', 'Database error: ' . json_encode($this->dokumenKerjasamaModel->errors()));
                            throw new \Exception('Failed to save Dokumen Kerjasama: ' . json_encode($this->dokumenKerjasamaModel->errors()));
                        }
                    } elseif (!empty($dokumen['nama_file']) && (!$file || !$file->isValid())) {
                        throw new \Exception("File is required for dokumen.$index when nama_file is provided");
                    }
                }
            }

            // Validate and Save Aktivitas Kerjasama (optional)
            $aktivitasRules = [
                'aktivitas.*.nama_aktivitas' => 'permit_empty|min_length[3]|max_length[255]',
                'aktivitas.*.tanggal_mulai' => 'permit_empty|valid_date[Y-m-d]',
                'aktivitas.*.tanggal_selesai' => 'permit_empty|valid_date[Y-m-d]',
            ];

            if ($this->request->getPost('aktivitas')) {
                if (!$this->validate($aktivitasRules)) {
                    log_message('error', 'Aktivitas validation errors: ' . json_encode($this->validator->getErrors()));
                    return $this->failValidationErrors($this->validator->getErrors());
                }

                foreach ($this->request->getPost('aktivitas') as $aktivitas) {
                    if (!empty($aktivitas['nama_aktivitas'])) {
                        $aktivitasData = [
                            'id_kerjasama' => $kerjasamaId,
                            'nama_aktivitas' => $aktivitas['nama_aktivitas'],
                            'tanggal_mulai' => $aktivitas['tanggal_mulai'],
                            'tanggal_selesai' => $aktivitas['tanggal_selesai'],
                        ];
                        if (!$this->aktivitasKerjasamaModel->insert($aktivitasData)) {
                            log_message('error', 'Database error: ' . json_encode($this->aktivitasKerjasamaModel->errors()));
                            throw new \Exception('Failed to save Aktivitas Kerjasama');
                        }
                    }
                }
            }

            // Validate and Save Penggiat Kerjasama (optional)
            $penggiatRules = [
                'penggiat.*.nama_instansi' => 'permit_empty|min_length[3]|max_length[255]',
                'penggiat.*.alamat' => 'permit_empty',
                'penggiat.*.nama' => 'permit_empty|min_length[3]|max_length[100]',
                'penggiat.*.jabatan' => 'permit_empty|min_length[3]|max_length[100]',
            ];

            if ($this->request->getPost('penggiat')) {
                if (!$this->validate($penggiatRules)) {
                    log_message('error', 'Penggiat validation errors: ' . json_encode($this->validator->getErrors()));
                    return $this->failValidationErrors($this->validator->getErrors());
                }

                foreach ($this->request->getPost('penggiat') as $penggiat) {
                    if (!empty($penggiat['nama_instansi'])) {
                        $penggiatData = [
                            'id_kerjasama' => $kerjasamaId,
                            'nama_instansi' => $penggiat['nama_instansi'],
                            'alamat' => $penggiat['alamat'],
                            'nama' => $penggiat['nama'],
                            'jabatan' => $penggiat['jabatan'],
                        ];
                        if (!$this->penggiatKerjasamaModel->insert($penggiatData)) {
                            log_message('error', 'Database error: ' . json_encode($this->penggiatKerjasamaModel->errors()));
                            throw new \Exception('Failed to save Penggiat Kerjasama');
                        }
                    }
                }
            }

            $db->transCommit();
            return $this->respondCreated([
                'message' => 'Kerjasama dan data terkait berhasil ditambahkan.',
                'csrf_hash' => csrf_hash()
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            $errors = json_decode($e->getMessage(), true) ?? ['general' => $e->getMessage()];
            log_message('error', 'Combined save error: ' . json_encode($errors));
            return $this->failValidationErrors($errors);
        }
    }
    public function combined_edit($id = null)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Check if Kerjasama exists
            $existingKerjasama = $this->kerjasamaModel->find($id);
            if (!$existingKerjasama) {
                throw new \Exception('Kerjasama not found');
            }

            // Validate Kerjasama
            $kerjasamaRules = [
                'kode_dokumen' => 'required|min_length[3]|max_length[50]|is_unique[kerjasama.kode_dokumen,id,' . $id . ']',
                'judul_kerjasama' => 'required|min_length[3]|max_length[255]',
                'jenis_dokumen' => 'required|in_list[MoU,PKS,IA]',
                'id_instansi' => 'required|is_natural_no_zero|is_not_unique[instansi.id]',
                'status_kerjasama' => 'required|in_list[Berlaku,Kadaluarsa]',
                'tanggal_mulai' => 'required|valid_date[Y-m-d]',
                'tanggal_selesai' => 'required|valid_date[Y-m-d]',
            ];

            $kerjasamaData = [
                'id' => $id,
                'kode_dokumen' => $this->request->getPost('kode_dokumen'),
                'judul_kerjasama' => $this->request->getPost('judul_kerjasama'),
                'jenis_dokumen' => $this->request->getPost('jenis_dokumen'),
                'id_instansi' => $this->request->getPost('id_instansi'),
                'status_kerjasama' => $this->request->getPost('status_kerjasama'),
                'tanggal_mulai' => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai' => $this->request->getPost('tanggal_selesai'),
            ];

            if (!$this->validate($kerjasamaRules)) {
                log_message('error', 'Kerjasama validation errors: ' . json_encode($this->validator->getErrors()));
                return $this->failValidationErrors($this->validator->getErrors());
            }

            if (!$this->kerjasamaModel->save($kerjasamaData)) {
                throw new \Exception('Failed to update Kerjasama');
            }

            // Ensure upload directory exists
            $uploadDir = FCPATH . 'uploads/dokumen_kerjasama';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Validate Dokumen Kerjasama
            $dokumenRules = [
                'dokumen.*.nama_file' => 'permit_empty|min_length[3]|max_length[255]',
                'dokumen.*.file' => 'permit_empty|max_size[dokumen.*.file,5120]|ext_in[dokumen.*.file,pdf,doc,docx]',
                'dokumen.*.id' => 'permit_empty|is_natural_no_zero',
                'dokumen.*.path_file' => 'permit_empty', // Allow path_file to be optional
            ];

            $dokumenPost = $this->request->getPost('dokumen');
            if ($dokumenPost) {
                if (!$this->validate($dokumenRules)) {
                    log_message('error', 'Dokumen validation errors: ' . json_encode($this->validator->getErrors()));
                    return $this->failValidationErrors($this->validator->getErrors());
                }

                $existingDocs = $this->dokumenKerjasamaModel->where('id_kerjasama', $id)->findAll();
                $existingDocIds = array_column($existingDocs, 'id');
                $submittedDocIds = [];

                foreach ($dokumenPost as $index => $dokumen) {
                    $file = $this->request->getFile("dokumen.$index.file");
                    $dokumenId = $dokumen['id'] ?? null;
                    $pathFile = $this->request->getPost("dokumen.$index.path_file") ?? null;

                    log_message('debug', "Processing dokumen.$index: id=$dokumenId, nama_file=" . ($dokumen['nama_file'] ?? 'empty') . ", file=" . ($file ? ($file->isValid() ? $file->getName() : 'invalid') : 'none') . ", path_file=$pathFile");

                    // Skip empty entries (no nama_file, no file, no ID)
                    if (empty($dokumen['nama_file']) && (!$file || !$file->isValid()) && empty($dokumenId)) {
                        log_message('debug', "Skipping empty dokumen.$index");
                        continue;
                    }

                    // Validate: require file for new documents when nama_file is provided
                    if (empty($dokumenId) && !empty($dokumen['nama_file']) && (!$file || !$file->isValid())) {
                        log_message('error', "File is required for dokumen.$index when nama_file is provided for a new document");
                        return $this->failValidationErrors(['dokumen.' . $index . '.file' => 'File diperlukan jika nama file diisi untuk dokumen baru.']);
                    }

                    $dokumenData = [
                        'id_kerjasama' => $id,
                        'nama_file' => $dokumen['nama_file'] ?? null,
                    ];

                    // Handle file upload or retain existing file
                    if ($file && $file->isValid()) {
                        $fileName = $file->getRandomName();
                        if (!$file->move($uploadDir, $fileName)) {
                            log_message('error', "Failed to move file for dokumen.$index: " . $file->getErrorString());
                            throw new \Exception("Failed to move file for dokumen.$index: " . $file->getErrorString());
                        }
                        $dokumenData['path_file'] = 'uploads/dokumen_kerjasama/' . $fileName;

                        // Delete old file if updating an existing document
                        if ($dokumenId) {
                            $existingDoc = $this->dokumenKerjasamaModel->find($dokumenId);
                            if ($existingDoc && !empty($existingDoc['path_file']) && file_exists(FCPATH . $existingDoc['path_file'])) {
                                unlink(FCPATH . $existingDoc['path_file']);
                                log_message('debug', "Deleted old file for dokumen ID: $dokumenId");
                            }
                        }
                    } elseif ($dokumenId && !empty($dokumen['nama_file'])) {
                        // Retain existing path_file for existing document if no new file
                        $existingDoc = $this->dokumenKerjasamaModel->find($dokumenId);
                        if ($existingDoc) {
                            $dokumenData['path_file'] = $existingDoc['path_file'] ?? $pathFile; // Use path_file from DB or form
                            log_message('debug', "Retaining existing file for dokumen ID: $dokumenId, path: " . $dokumenData['path_file']);
                        } else {
                            log_message('error', "Existing document ID $dokumenId not found");
                            throw new \Exception("Existing document ID $dokumenId not found");
                        }
                    } elseif ($dokumenId && empty($dokumen['nama_file'])) {
                        // Retain existing document if nama_file is empty, using existing data
                        $existingDoc = $this->dokumenKerjasamaModel->find($dokumenId);
                        if ($existingDoc) {
                            $dokumenData['path_file'] = $existingDoc['path_file'];
                            $dokumenData['nama_file'] = $existingDoc['nama_file']; // Retain original nama_file
                            log_message('debug', "Retaining existing dokumen ID: $dokumenId with nama_file: " . $existingDoc['nama_file']);
                        } else {
                            log_message('error', "Existing document ID $dokumenId not found");
                            throw new \Exception("Existing document ID $dokumenId not found");
                        }
                    }

                    if ($dokumenId) {
                        // Update existing document
                        $dokumenData['id'] = $dokumenId;
                        $submittedDocIds[] = $dokumenId;
                        log_message('debug', "Updating dokumen.$index: " . json_encode($dokumenData));
                        if (!$this->dokumenKerjasamaModel->save($dokumenData)) {
                            log_message('error', 'Database error: ' . json_encode($this->dokumenKerjasamaModel->errors()));
                            throw new \Exception('Failed to update Dokumen Kerjasama: ' . json_encode($this->dokumenKerjasamaModel->errors()));
                        }
                    } else {
                        // Insert new document
                        if (!empty($dokumen['nama_file']) || ($file && $file->isValid())) {
                            log_message('debug', "Inserting dokumen.$index: " . json_encode($dokumenData));
                            $newId = $this->dokumenKerjasamaModel->insert($dokumenData);
                            if (!$newId) {
                                log_message('error', 'Database error: ' . json_encode($this->dokumenKerjasamaModel->errors()));
                                throw new \Exception('Failed to save Dokumen Kerjasama: ' . json_encode($this->dokumenKerjasamaModel->errors()));
                            }
                            $submittedDocIds[] = $newId;
                        }
                    }
                }

                // Delete documents that were not included in the submitted form
                $docsToDelete = array_diff($existingDocIds, $submittedDocIds);
                foreach ($docsToDelete as $docId) {
                    $doc = $this->dokumenKerjasamaModel->find($docId);
                    if ($doc && !empty($doc['path_file']) && file_exists(FCPATH . $doc['path_file'])) {
                        unlink(FCPATH . $doc['path_file']);
                        log_message('debug', "Deleted file for dokumen ID: $docId");
                    }
                    $this->dokumenKerjasamaModel->delete($docId);
                    log_message('debug', "Deleted dokumen ID: $docId");
                }
            } else {
                // If no dokumenPost, retain all existing documents
                log_message('debug', 'No dokumen data submitted; retaining all existing documents');
            }

            // Delete existing Aktivitas Kerjasama only if new data submitted
            $aktivitasPost = $this->request->getPost('aktivitas');
            if ($aktivitasPost) {
                $this->aktivitasKerjasamaModel->where('id_kerjasama', $id)->delete();
            }

            // Validate and Save Aktivitas Kerjasama
            $aktivitasRules = [
                'aktivitas.*.nama_aktivitas' => 'permit_empty|min_length[3]|max_length[255]',
                'aktivitas.*.tanggal_mulai' => 'permit_empty|valid_date[Y-m-d]',
                'aktivitas.*.tanggal_selesai' => 'permit_empty|valid_date[Y-m-d]',
            ];

            if ($aktivitasPost) {
                if (!$this->validate($aktivitasRules)) {
                    log_message('error', 'Aktivitas validation errors: ' . json_encode($this->validator->getErrors()));
                    return $this->failValidationErrors($this->validator->getErrors());
                }

                foreach ($aktivitasPost as $aktivitas) {
                    if (!empty($aktivitas['nama_aktivitas'])) {
                        $aktivitasData = [
                            'id_kerjasama' => $id,
                            'nama_aktivitas' => $aktivitas['nama_aktivitas'],
                            'tanggal_mulai' => $aktivitas['tanggal_mulai'],
                            'tanggal_selesai' => $aktivitas['tanggal_selesai'],
                        ];
                        if (!$this->aktivitasKerjasamaModel->insert($aktivitasData)) {
                            log_message('error', 'Database error: ' . json_encode($this->aktivitasKerjasamaModel->errors()));
                            throw new \Exception('Failed to save Aktivitas Kerjasama: ' . json_encode($this->aktivitasKerjasamaModel->errors()));
                        }
                    }
                }
            }

            // Delete existing Penggiat Kerjasama only if new data submitted
            $penggiatPost = $this->request->getPost('penggiat');
            if ($penggiatPost) {
                $this->penggiatKerjasamaModel->where('id_kerjasama', $id)->delete();
            }

            // Validate and Save Penggiat Kerjasama
            $penggiatRules = [
                'penggiat.*.nama_instansi' => 'permit_empty|min_length[3]|max_length[255]',
                'penggiat.*.alamat' => 'permit_empty',
                'penggiat.*.nama' => 'permit_empty|min_length[3]|max_length[100]',
                'penggiat.*.jabatan' => 'permit_empty|min_length[3]|max_length[100]',
            ];

            if ($penggiatPost) {
                if (!$this->validate($penggiatRules)) {
                    log_message('error', 'Penggiat validation errors: ' . json_encode($this->validator->getErrors()));
                    return $this->failValidationErrors($this->validator->getErrors());
                }

                foreach ($penggiatPost as $penggiat) {
                    if (!empty($penggiat['nama_instansi'])) {
                        $penggiatData = [
                            'id_kerjasama' => $id,
                            'nama_instansi' => $penggiat['nama_instansi'],
                            'alamat' => $penggiat['alamat'],
                            'nama' => $penggiat['nama'],
                            'jabatan' => $penggiat['jabatan'],
                        ];
                        if (!$this->penggiatKerjasamaModel->insert($penggiatData)) {
                            log_message('error', 'Database error: ' . json_encode($this->penggiatKerjasamaModel->errors()));
                            throw new \Exception('Failed to save Penggiat Kerjasama: ' . json_encode($this->penggiatKerjasamaModel->errors()));
                        }
                    }
                }
            }

            $db->transCommit();
            return $this->respond([
                'message' => 'Kerjasama dan data terkait berhasil diperbarui.',
                'csrf_hash' => csrf_hash()
            ], 200);
        } catch (\Exception $e) {
            $db->transRollback();
            $errors = json_decode($e->getMessage(), true) ?? ['general' => $e->getMessage()];
            log_message('error', 'Combined edit error: ' . $e->getMessage() . ' - Trace: ' . $e->getTraceAsString());
            return $this->fail($errors, 400);
        }
    }

    public function index()
    {
        $kerjasama = $this->kerjasamaModel->with('getInstansi')->findAll();
        return $this->respond(['data' => $kerjasama], ResponseInterface::HTTP_OK);
    }

    public function show($id = null)
    {
        $kerjasama = $this->kerjasamaModel->with('getInstansi')->find($id);
        if (!$kerjasama) {
            return $this->failNotFound('Kerjasama not found');
        }
        return $this->respond(['data' => $kerjasama], ResponseInterface::HTTP_OK);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $rules = [
            'kode_dokumen' => 'required|min_length[3]|max_length[50]|is_unique[kerjasama.kode_dokumen]',
            'judul_kerjasama' => 'required|min_length[3]|max_length[255]',
            'jenis_dokumen' => 'required|in_list[MoU,PKS,IA]',
            'id_instansi' => 'required|is_natural_no_zero|is_not_unique[instansi.id]',
            'status_kerjasama' => 'required|in_list[Berlaku,Kadaluarsa]',
            'tanggal_mulai' => 'required|valid_date[Y-m-d]',
            'tanggal_selesai' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $kerjasamaData = [
            'kode_dokumen' => $data['kode_dokumen'],
            'judul_kerjasama' => $data['judul_kerjasama'],
            'jenis_dokumen' => $data['jenis_dokumen'],
            'id_instansi' => $data['id_instansi'],
            'status_kerjasama' => $data['status_kerjasama'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
        ];

        if ($this->kerjasamaModel->save($kerjasamaData)) {
            return $this->respondCreated(['message' => 'Kerjasama created successfully']);
        }
        return $this->failServerError('Failed to create kerjasama');
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $existingKerjasama = $this->kerjasamaModel->find($id);
        if (!$existingKerjasama) {
            return $this->failNotFound('Kerjasama not found');
        }

        $rules = [
            'kode_dokumen' => 'required|min_length[3]|max_length[50]|is_unique[kerjasama.kode_dokumen,id,' . $id . ']',
            'judul_kerjasama' => 'required|min_length[3]|max_length[255]',
            'jenis_dokumen' => 'required|in_list[MoU,PKS,IA]',
            'id_instansi' => 'required|is_natural_no_zero|is_not_unique[instansi.id]',
            'status_kerjasama' => 'required|in_list[Berlaku,Kadaluarsa]',
            'tanggal_mulai' => 'required|valid_date[Y-m-d]',
            'tanggal_selesai' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $kerjasamaData = [
            'id' => $id,
            'kode_dokumen' => $data['kode_dokumen'],
            'judul_kerjasama' => $data['judul_kerjasama'],
            'jenis_dokumen' => $data['jenis_dokumen'],
            'id_instansi' => $data['id_instansi'],
            'status_kerjasama' => $data['status_kerjasama'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
        ];

        if ($this->kerjasamaModel->save($kerjasamaData)) {
            return $this->respond(['message' => 'Kerjasama updated successfully'], ResponseInterface::HTTP_OK);
        }
        return $this->failServerError('Failed to update kerjasama');
    }

    public function delete($id = null)
    {
        $kerjasama = $this->kerjasamaModel->find($id);
        if (!$kerjasama) {
            return $this->failNotFound('Kerjasama not found');
        }

        if ($this->kerjasamaModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Kerjasama deleted successfully']);
        }
        return $this->failServerError('Failed to delete kerjasama');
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
        $dataBuilder = $db->table('kerjasama')
            ->select('kerjasama.*, instansi.nama_instansi')
            ->join('instansi', 'instansi.id = kerjasama.id_instansi', 'left');

        // Builder for filtered count with JOIN
        $countBuilder = $db->table('kerjasama')
            ->select('kerjasama.id')
            ->join('instansi', 'instansi.id = kerjasama.id_instansi', 'left');

        if (!empty($searchValue)) {
            $dataBuilder->groupStart()
                ->like('kerjasama.kode_dokumen', $searchValue)
                ->orLike('kerjasama.judul_kerjasama', $searchValue)
                ->orLike('instansi.nama_instansi', $searchValue)
                ->groupEnd();
            $countBuilder->groupStart()
                ->like('kerjasama.kode_dokumen', $searchValue)
                ->orLike('kerjasama.judul_kerjasama', $searchValue)
                ->orLike('instansi.nama_instansi', $searchValue)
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
        $totalRecordsBuilder = $db->table('kerjasama');
        $totalRecords = $totalRecordsBuilder->countAllResults();

        // Get filtered count
        $recordsFiltered = $countBuilder->countAllResults();

        // Apply limit and get data
        $dataBuilder->limit($length, $start);
        $kerjasama = $dataBuilder->get()->getResultArray();
        log_message('debug', 'Raw SQL (Data): ' . $dataBuilder->getCompiledSelect());
        log_message('debug', 'Query Result: ' . print_r($kerjasama, true));

        $response = [
            'draw' => (int)$draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $recordsFiltered,
            'data' => $kerjasama,
        ];

        return $this->respond($response, ResponseInterface::HTTP_OK);
    }

    public function deleteAll()
    {
        $ids = $this->request->getPost('ids');
        if (empty($ids) || !is_array($ids)) {
            return $this->failValidationErrors('No IDs provided for deletion');
        }

        $this->kerjasamaModel->whereIn('id', $ids)->delete();
        return $this->respondDeleted(['message' => 'Selected kerjasama deleted successfully']);
    }
}
