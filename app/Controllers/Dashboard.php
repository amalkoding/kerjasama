<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\KerjasamaModel;
use App\Models\ProgramModel;
use App\Models\DokumenKerjasamaModel;
use App\Models\AktivitasKerjasamaModel;

class Dashboard extends Controller
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        // Initialize Models
        $userModel = new UserModel();
        $kerjasamaModel = new KerjasamaModel();
        $programModel = new ProgramModel();
        $dokumenModel = new DokumenKerjasamaModel();
        $aktivitasModel = new AktivitasKerjasamaModel();

        // Fetch logged-in user data
        $userId = session()->get('user_id');
        $user = $userModel->find($userId);

        if (!$user) {
            session()->destroy();
            return redirect()->to('/auth/login')->with('error', 'User not found');
        }

        // Fetch Kerjasama stats by jenis_dokumen
        $mou = $kerjasamaModel->where('jenis_dokumen', 'MoU')->countAllResults();
        $pks = $kerjasamaModel->where('jenis_dokumen', 'PKS')->countAllResults();
        $ia = $kerjasamaModel->where('jenis_dokumen', 'IA')->countAllResults();

        // Fetch total program
        $totalProgram = $programModel->countAllResults();

        // Fetch total dokumen kerjasama
        $totalDokumen = $dokumenModel->countAllResults();

        // Fetch total aktivitas
        $totalAktivitas = $aktivitasModel->countAllResults();

        // Fetch Kerjasama graph data
        $kerjasamaGraph = $this->getKerjasamaGraphData();

        // Fetch 5 upcoming deadlines (tanggal_selesai closest to now, not passed)
        $upcomingDeadlines = $kerjasamaModel->select('judul_kerjasama, tanggal_selesai')
            ->where('tanggal_selesai >=', date('Y-m-d'))
            ->orderBy('tanggal_selesai', 'ASC')
            ->limit(5)
            ->findAll();

        // Fetch Dokumen sebaran (PDF vs DOC)
        $pdfCount = $dokumenModel->like('path_file', '.pdf', 'both')->countAllResults();
        $docCount = $dokumenModel->like('path_file', '.doc', 'both')->orLike('path_file', '.docx', 'both')->countAllResults();
        $totalDokumenCount = $pdfCount + $docCount;
        $pdfPercent = $totalDokumenCount > 0 ? round(($pdfCount / $totalDokumenCount) * 100, 2) : 0;
        $docPercent = $totalDokumenCount > 0 ? round(($docCount / $totalDokumenCount) * 100, 2) : 0;

        // Prepare data for the view
        $data = [
            'title' => 'Dashboard',
            'user' => $user,
            'stats' => [
                'mou' => $mou,
                'pks' => $pks,
                'ia' => $ia,
                'totalProgram' => $totalProgram,
                'totalDokumen' => $totalDokumen,
                'totalAktivitas' => $totalAktivitas,
            ],
            'kerjasamaGraph' => $kerjasamaGraph,
            'upcomingDeadlines' => $upcomingDeadlines,
            'pdfPercent' => $pdfPercent,
            'docPercent' => $docPercent,
        ];

        return view('dashboard/index', $data);
    }

    private function getKerjasamaGraphData()
    {
        $filter = $this->request->getGet('filter') ?? 'bulanan';
        $kerjasamaModel = new KerjasamaModel();

        $builder = $kerjasamaModel->builder();
        switch ($filter) {
            case 'harian':
                $builder->select('DATE_FORMAT(created_at, "%Y-%m-%d") as date, COUNT(*) as count');
                $builder->groupBy('DATE_FORMAT(created_at, "%Y-%m-%d")');
                break;
            case 'mingguan':
                $builder->select('DATE_FORMAT(created_at, "%Y-%u") as date, COUNT(*) as count');
                $builder->groupBy('DATE_FORMAT(created_at, "%Y-%u")');
                break;
            case 'tahunan':
                $builder->select('DATE_FORMAT(created_at, "%Y") as date, COUNT(*) as count');
                $builder->groupBy('DATE_FORMAT(created_at, "%Y")');
                break;
            case 'bulanan':
            default:
                $builder->select('DATE_FORMAT(created_at, "%Y-%m") as date, COUNT(*) as count');
                $builder->groupBy('DATE_FORMAT(created_at, "%Y-%m")');
                break;
        }
        $builder->orderBy('date', 'ASC');
        $data = $builder->get()->getResultArray();

        $labels = [];
        $values = [];
        foreach ($data as $row) {
            $labels[] = $row['date'];
            $values[] = $row['count'];
        }

        return [
            'labels' => $labels,
            'data' => $values,
            'filter' => $filter,
        ];
    }
}
