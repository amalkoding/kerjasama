<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokumenKerjasamaModel;
use App\Models\KerjasamaModel;
use App\Models\PengajuanKerjasamaModel;
use App\Models\ProgramModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    protected $programModel;
    protected $kerjasamaModel;
    protected $dokumenKerjasamaModel;
    protected $pengajuanModel;

    public function __construct()
    {
        $this->programModel = new ProgramModel();
        $this->kerjasamaModel = new KerjasamaModel();
        $this->dokumenKerjasamaModel = new DokumenKerjasamaModel();
        $this->pengajuanModel = new PengajuanKerjasamaModel();
    }

    public function index()
    {
        $data = [
            'programs' => $this->programModel->orderBy('created_at', 'DESC')->findAll(6),
            'dokumens' => $this->dokumenKerjasamaModel->orderBy('created_at', 'DESC')->findAll(6),
            'stats' => [
                'dokumen_mou' => $this->dokumenKerjasamaModel->countAll(),
                'mitra_kerjasama' => $this->kerjasamaModel->select('id_instansi')->distinct()->countAllResults(),
                'bidang_kerjasama' => $this->kerjasamaModel->select('jenis_dokumen')->distinct()->countAllResults(),
                'tahun_pengalaman' => $this->getTahunPengalaman()
            ]
        ];

        return view('home/index', $data);
    }

    public function store()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to('/')->with('error', 'Method tidak diizinkan.');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'instansi' => 'required|min_length[3]',
            'deskripsi' => 'required|min_length[10]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->to('/#pengajuan')->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'instansi' => $this->request->getPost('instansi'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'status' => 'pending',
        ];

        if ($this->pengajuanModel->insert($data)) {
            // Kirim email notifikasi (opsional)
            // email()->setTo('admin@digitalmou.id')->setSubject('Pengajuan Kerjasama Baru')->setMessage(view('email/pengajuan', $data))->send();

            return redirect()->to('/#pengajuan')->with('success', 'Pengajuan kerjasama berhasil dikirim! Kami akan hubungi segera.');
        }

        return redirect()->to('/#pengajuan')->withInput()->with('error', 'Gagal mengirim pengajuan. Silakan coba lagi.');
    }

    private function getTahunPengalaman()
    {
        $minTahun = $this->kerjasamaModel->select('YEAR(tanggal_mulai) as tahun')->orderBy('tanggal_mulai', 'ASC')->first();
        if ($minTahun) {
            return date('Y') - $minTahun['tahun'] + 1;
        }
        return 10;
    }
}
