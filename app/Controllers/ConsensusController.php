<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\BordaResultModel;
use App\Models\CandidateModel;
use Throwable;

class ConsensusController extends BaseController
{
    public function index()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);

        $dms              = $this->userModel->getDecisionMakers($periodId);
        $totalDms         = count($dms);
        $doneDms          = count(array_filter($dms, static fn($d) => $d['eval_status'] === 'selesai'));
        $waitDms          = max(0, $totalDms - $doneDms);
        $allEvaluated     = ($totalDms > 0 && $doneDms === $totalDms);
        $activeCandidates = (new CandidateModel())->countActiveByPeriod($periodId);

        $bordaResults = [];
        if (in_array($this->activePeriod['status'] ?? '', ['konsensus', 'dipublikasikan'], true)) {
            $bordaResults = (new BordaResultModel())->getResultsWithCandidates($periodId);
        }

        return $this->renderAlma('consensus/index', [
            'activeMenu'       => 'borda',
            'pageTitle'        => 'Konsensus Borda',
            'breadcrumb'       => 'Konsensus Borda',
            'dms'              => $dms,
            'totalDms'         => $totalDms,
            'doneDms'          => $doneDms,
            'waitDms'          => $waitDms,
            'allEvaluated'     => $allEvaluated,
            'activeCandidates' => $activeCandidates,
            'bordaResults'     => $bordaResults,
        ]);
    }

    public function run()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $userId   = (int) ($this->currentUser['id'] ?? 0);

        try {
            // Jalankan agregasi Konsensus Borda dari peringkat MOORA ketiga Pengambil Keputusan
            $results = (new BordaResultModel())->executeConsensus($periodId, $userId);
            $topName = $results[0]['full_name'] ?? '-';

            (new ActivityLogModel())->record(
                $periodId,
                $userId,
                'borda_executed',
                'Konsensus Borda berhasil dijalankan',
                'Peringkat #1: ' . $topName . ' · oleh ' . $this->currentUser['full_name'],
                'indigo',
                true,
                "Konsensus Borda telah selesai dihitung oleh Kepala Laboratorium. Peringkat teratas: {$topName}.",
                'consensus',
                'konsensus-borda'
            );

            return redirect()->to(base_url('konsensus-borda'))->with('success', 'Konsensus Borda berhasil dijalankan! Agregasi peringkat dari seluruh pengambil keputusan telah terbentuk.');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
