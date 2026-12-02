<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\CandidateModel;
use App\Models\CriteriaModel;
use App\Models\MooraResultModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $userId   = (int) ($this->currentUser['id'] ?? 0);

        $candidateModel = new CandidateModel();
        $criteriaModel  = new CriteriaModel();
        $mooraModel     = new MooraResultModel();
        $activityModel  = new ActivityLogModel();

        $totalCandidates  = $candidateModel->countTotalByPeriod($periodId);
        $activeCandidates = $candidateModel->countActiveByPeriod($periodId);
        $criteriaCount    = $criteriaModel->countByPeriod($periodId);

        $dms      = $this->userModel->getDecisionMakers($periodId);
        $totalDms = count($dms);
        $doneDms  = count(array_filter($dms, static fn($d) => $d['eval_status'] === 'selesai'));
        $waitDms  = max(0, $totalDms - $doneDms);
        $pctDone  = $totalDms > 0 ? (int) round(($doneDms / $totalDms) * 100) : 0;

        $periodStatus = $this->activePeriod['status'] ?? 'penilaian';
        if ($periodStatus === 'dipublikasikan') {
            $stageNumber    = 4;
            $stageLabel     = 'Publikasi keputusan';
            $consensusLabel = 'Telah diterbitkan';
            $consensusSub   = 'Keputusan akhir resmi dipublikasikan';
        } elseif ($periodStatus === 'konsensus') {
            $stageNumber    = 3;
            $stageLabel     = 'Konsensus Borda';
            $consensusLabel = 'Konsensus selesai';
            $consensusSub   = 'Menunggu publikasi Kepala Lab';
        } elseif ($doneDms === $totalDms && $totalDms > 0) {
            $stageNumber    = 3;
            $stageLabel     = 'Konsensus Borda';
            $consensusLabel = 'Siap dijalankan';
            $consensusSub   = 'Seluruh penilai telah selesai';
        } elseif ($activeCandidates === 0 || $criteriaCount === 0) {
            $stageNumber    = 1;
            $stageLabel     = 'Persiapan data';
            $consensusLabel = 'Belum dimulai';
            $consensusSub   = 'Lengkapi kandidat & kriteria';
        } else {
            $stageNumber    = 2;
            $stageLabel     = 'Penilaian individual';
            $consensusLabel = 'Belum dimulai';
            $consensusSub   = 'Menunggu seluruh penilaian';
        }

        $myMoora   = $mooraModel->calculateForEvaluator($periodId, $userId, false);
        $top3Moora = array_slice($myMoora['rankings'] ?? [], 0, 3);
        $activities = $activityModel->getRecentByPeriod($periodId, 5);

        $waitingNames = [];
        foreach ($dms as $dm) {
            if ($dm['eval_status'] !== 'selesai') {
                $waitingNames[] = $dm['role_name'];
            }
        }

        return $this->renderAlma('dashboard/index', [
            'activeMenu'       => 'dashboard',
            'pageTitle'        => 'Dashboard',
            'breadcrumb'       => 'Dashboard',
            'totalCandidates'  => $totalCandidates,
            'activeCandidates' => $activeCandidates,
            'criteriaCount'    => $criteriaCount,
            'dms'              => $dms,
            'totalDms'         => $totalDms,
            'doneDms'          => $doneDms,
            'waitDms'          => $waitDms,
            'pctDone'          => $pctDone,
            'stageNumber'      => $stageNumber,
            'stageLabel'       => $stageLabel,
            'consensusLabel'   => $consensusLabel,
            'consensusSub'     => $consensusSub,
            'top3Moora'        => $top3Moora,
            'hasMyMoora'       => ! empty($myMoora['has_data']),
            'activities'       => $activities,
            'waitingNames'     => $waitingNames,
        ]);
    }

    public function switchPeriod()
    {
        $periodId = (int) $this->request->getPost('period_id');
        $period   = $this->periodModel->find($periodId);
        if ($period) {
            session()->set('active_period_id', $periodId);
            return redirect()->back()->with('success', 'Workspace beralih ke periode ' . $period['name'] . '.');
        }
        return redirect()->back()->with('error', 'Periode seleksi tidak ditemukan.');
    }

    public function markAllNotificationsRead()
    {
        $userId = (int) ($this->currentUser['id'] ?? 0);
        if ($userId > 0) {
            $this->notificationModel->markAllReadForUser($userId);
        }
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'csrfHash' => csrf_hash()]);
        }
        return redirect()->back()->with('success', 'Seluruh notifikasi ditandai telah dibaca.');
    }

    public function markNotificationRead(int $id)
    {
        $userId = (int) ($this->currentUser['id'] ?? 0);
        $notif  = $this->notificationModel->markReadAndGet($id, $userId);

        if ($notif && ! empty($notif['action_url']) && ! $this->request->isAJAX()) {
            return redirect()->to(base_url(ltrim($notif['action_url'], '/')));
        }
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'csrfHash' => csrf_hash()]);
        }
        return redirect()->back();
    }
}
