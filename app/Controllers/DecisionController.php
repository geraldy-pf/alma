<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\BordaResultModel;

class DecisionController extends BaseController
{
    public function index()
    {
        $periodId     = (int) ($this->activePeriod['id'] ?? 0);
        $isPublished  = ($this->activePeriod['status'] ?? '') === 'dipublikasikan';
        $hasConsensus = in_array($this->activePeriod['status'] ?? '', ['konsensus', 'dipublikasikan'], true);
        $bordaResults = $hasConsensus ? (new BordaResultModel())->getResultsWithCandidates($periodId) : [];

        $publisher = ! empty($this->activePeriod['decision_published_by'])
            ? $this->userModel->find((int) $this->activePeriod['decision_published_by'])
            : null;

        return $this->renderAlma('decision/index', [
            'activeMenu'   => 'keputusan',
            'pageTitle'    => 'Hasil Keputusan',
            'breadcrumb'   => 'Hasil Keputusan',
            'isPublished'  => $isPublished,
            'hasConsensus' => $hasConsensus,
            'bordaResults' => $bordaResults,
            'publisher'    => $publisher,
        ]);
    }

    public function publish()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $userId   = (int) ($this->currentUser['id'] ?? 0);

        if (! in_array($this->activePeriod['status'] ?? '', ['konsensus', 'dipublikasikan'], true)) {
            return redirect()->back()->with('error', 'Jalankan Konsensus Borda terlebih dahulu sebelum menerbitkan keputusan.');
        }

        $quota          = max(1, (int) $this->request->getPost('quota'));
        $decisionNumber = trim((string) $this->request->getPost('decision_number')) ?: ('SK/LAB/' . date('Y') . '/001');
        $decisionNotes  = trim((string) $this->request->getPost('decision_notes'));

        $this->periodModel->update($periodId, [
            'quota'                 => $quota,
            'status'                => 'dipublikasikan',
            'decision_published_at' => date('Y-m-d H:i:s'),
            'decision_published_by' => $userId,
            'decision_number'       => $decisionNumber,
            'decision_notes'        => $decisionNotes ?: null,
        ]);

        (new BordaResultModel())->applyQuotaDecisionStatus($periodId, $quota);

        (new ActivityLogModel())->record(
            $periodId,
            $userId,
            'decision_published',
            'Keputusan akhir seleksi resmi diterbitkan',
            "Nomor {$decisionNumber} · {$quota} asisten terpilih",
            'emerald',
            true,
            "Kepala Laboratorium telah menerbitkan Hasil Keputusan Seleksi Asisten Laboratorium ({$decisionNumber}) dengan kuota {$quota} asisten terpilih.",
            'decision',
            'hasil-keputusan'
        );

        return redirect()->to(base_url('hasil-keputusan'))->with('success', 'Keputusan akhir seleksi asisten laboratorium berhasil dipublikasikan!');
    }

    public function unpublish()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $userId   = (int) ($this->currentUser['id'] ?? 0);

        $this->periodModel->update($periodId, ['status' => 'konsensus']);

        (new ActivityLogModel())->record(
            $periodId,
            $userId,
            'decision_unpublished',
            'Publikasi keputusan dibuka kembali untuk revisi',
            'Oleh ' . $this->currentUser['full_name'],
            'amber'
        );

        return redirect()->to(base_url('hasil-keputusan'))->with('success', 'Status publikasi dibuka kembali ke tahap Konsensus.');
    }
}
