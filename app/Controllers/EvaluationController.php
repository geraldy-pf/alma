<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\BordaResultModel;
use App\Models\CandidateModel;
use App\Models\CriteriaModel;
use App\Models\EvaluationScoreModel;
use App\Models\MooraResultModel;

class EvaluationController extends BaseController
{
    public function index()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $userId   = (int) ($this->currentUser['id'] ?? 0);

        $candidateModel = new CandidateModel();
        $criteriaModel  = new CriteriaModel();
        $scoreModel     = new EvaluationScoreModel();

        $candidates  = $candidateModel->getActiveByPeriod($periodId);
        $criteria    = $criteriaModel->getByPeriodOrdered($periodId);
        $totalWeight = $criteriaModel->calculateTotalWeight($criteria);

        $evaluation = ($periodId > 0 && $userId > 0)
            ? $this->evaluationModel->getOrCreate($periodId, $userId)
            : null;

        $scores     = [];
        $scoreNotes = [];
        if ($evaluation) {
            foreach ($scoreModel->getByEvaluation((int) $evaluation['id']) as $r) {
                $scores[(int) $r['candidate_id']][(int) $r['criterion_id']]     = (float) $r['score'];
                $scoreNotes[(int) $r['candidate_id']][(int) $r['criterion_id']] = $r['note'] ?? '';
            }
        }

        $filledCandidates = 0;
        foreach ($candidates as $cand) {
            $cid      = (int) $cand['id'];
            $complete = ! empty($criteria);
            foreach ($criteria as $c) {
                if (! isset($scores[$cid][(int) $c['id']]) || $scores[$cid][(int) $c['id']] <= 0) {
                    $complete = false;
                    break;
                }
            }
            if ($complete) {
                $filledCandidates++;
            }
        }

        return $this->renderAlma('evaluation/index', [
            'activeMenu'       => 'penilaian',
            'pageTitle'        => 'Penilaian Individual',
            'breadcrumb'       => 'Penilaian Individual',
            'candidates'       => $candidates,
            'criteria'         => $criteria,
            'totalWeight'      => $totalWeight,
            'evaluation'       => $evaluation,
            'scores'           => $scores,
            'scoreNotes'       => $scoreNotes,
            'filledCandidates' => $filledCandidates,
            'isPublished'      => ($this->activePeriod['status'] ?? '') === 'dipublikasikan',
        ]);
    }

    public function save()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $userId   = (int) ($this->currentUser['id'] ?? 0);

        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan akhir sudah dipublikasikan. Penilaian telah dikunci permanen.');
        }

        $action      = $this->request->getPost('submit_action') === 'finalize' ? 'finalize' : 'draft';
        $evalNotes   = trim((string) $this->request->getPost('eval_notes'));
        $postedScore = $this->request->getPost('scores');

        $candidateModel = new CandidateModel();
        $criteriaModel  = new CriteriaModel();

        $candidates = $candidateModel->getActiveByPeriod($periodId);
        $criteria   = $criteriaModel->getByPeriodOrdered($periodId);

        if (empty($candidates) || empty($criteria)) {
            return redirect()->back()->with('error', 'Data kandidat atau kriteria belum tersedia.');
        }

        $totalWeight = $criteriaModel->calculateTotalWeight($criteria);
        if ($action === 'finalize' && abs($totalWeight - 100.0) > 0.05) {
            return redirect()->back()->withInput()->with('error', "Total bobot kriteria saat ini {$totalWeight}%. Total bobot harus tepat 100% sebelum penilaian difinalisasi.");
        }

        $evaluation = $this->evaluationModel->getOrCreate($periodId, $userId, 'draft');
        if ($evaluation['status'] === 'selesai') {
            return redirect()->back()->with('error', 'Penilaian Anda berstatus Selesai. Klik "Revisi Penilaian" terlebih dahulu jika ingin mengubah nilai.');
        }

        $evalId       = (int) $evaluation['id'];
        $now          = date('Y-m-d H:i:s');
        $batch        = [];
        $missingCount = 0;

        foreach ($candidates as $cand) {
            $cid = (int) $cand['id'];
            foreach ($criteria as $c) {
                $crid = (int) $c['id'];
                $raw  = $postedScore[$cid][$crid] ?? null;
                if ($raw === null || $raw === '') {
                    $missingCount++;
                    continue;
                }
                $val = (float) $raw;
                if ($val < 1 || $val > 5) {
                    return redirect()->back()->withInput()->with('error', "Nilai kandidat {$cand['full_name']} pada kriteria {$c['code']} harus berada pada skala 1 hingga 5.");
                }
                $batch[] = [
                    'evaluation_id' => $evalId,
                    'candidate_id'  => $cid,
                    'criterion_id'  => $crid,
                    'score'         => $val,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];
            }
        }

        if ($action === 'finalize' && $missingCount > 0) {
            return redirect()->back()->withInput()->with('error', "Masih terdapat {$missingCount} sel nilai yang belum diisi. Lengkapi seluruh nilai kandidat sebelum mengirim penilaian final.");
        }

        // Simpan skor matriks ke database (tabel evaluations & evaluation_scores)
        $newStatus = $action === 'finalize' ? 'selesai' : (empty($batch) ? 'belum_mengisi' : 'draft');
        $this->evaluationModel->saveMatrixScores($evalId, $batch, $newStatus, $evalNotes ?: null);

        // Jika DM memilih Kirim & Finalisasi, langsung jalankan perhitungan MOORA untuk DM ini
        if ($action === 'finalize') {
            (new MooraResultModel())->calculateForEvaluator($periodId, $userId, true);

            // Cek progres apakah ketiga DM sudah selesai menilai agar siap masuk ke Konsensus Borda
            $dms     = $this->userModel->getDecisionMakers($periodId);
            $doneDms = count(array_filter($dms, static fn($d) => $d['eval_status'] === 'selesai'));
            $allDone = ($doneDms === count($dms) && count($dms) > 0);

            $notifMsg = $allDone
                ? $this->currentUser['full_name'] . ' telah mengirim penilaian terakhir! Seluruh pengambil keputusan selesai menilai — Konsensus Borda kini siap dijalankan.'
                : $this->currentUser['full_name'] . ' (' . $this->currentUser['role_name'] . ') telah menyelesaikan penilaian individual (' . $doneDms . ' dari ' . count($dms) . ' penilai selesai).';

            (new ActivityLogModel())->record(
                $periodId,
                $userId,
                'evaluation_submitted',
                'Penilaian individual telah dikirim',
                $this->currentUser['full_name'] . ' · Hari ini, ' . date('H.i'),
                'emerald',
                true,
                $notifMsg,
                $allDone ? 'consensus' : 'success',
                $allDone ? 'konsensus-borda' : 'peringkat-moora'
            );

            return redirect()->to(base_url('peringkat-moora'))->with('success', 'Penilaian individual Anda berhasil dikirim dan Peringkat MOORA telah dihitung otomatis!');
        }

        return redirect()->to(base_url('penilaian-individual'))->with('success', 'Draft penilaian individual berhasil disimpan.');
    }

    public function saveSingle()
    {
        $periodId    = (int) ($this->activePeriod['id'] ?? 0);
        $userId      = (int) ($this->currentUser['id'] ?? 0);
        $candidateId = (int) $this->request->getPost('candidate_id');
        $scores      = $this->request->getPost('single_scores');

        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan akhir sudah dipublikasikan.');
        }

        $cand = (new CandidateModel())->findInPeriod($candidateId, $periodId);
        if (! $cand || ! is_array($scores)) {
            return redirect()->back()->with('error', 'Data kandidat atau nilai tidak valid.');
        }

        $evaluation = $this->evaluationModel->getOrCreate($periodId, $userId, 'draft');
        if ($evaluation['status'] === 'selesai') {
            return redirect()->back()->with('error', 'Klik "Revisi Penilaian" terlebih dahulu untuk memperbarui nilai kandidat.');
        }

        if ($evaluation['status'] === 'belum_mengisi') {
            $this->evaluationModel->update((int) $evaluation['id'], ['status' => 'draft']);
        }

        $this->evaluationModel->saveCandidateScores((int) $evaluation['id'], $candidateId, $scores);

        return redirect()->to(base_url('penilaian-individual'))->with('success', "Nilai untuk kandidat {$cand['full_name']} ({$cand['code']}) berhasil disimpan.");
    }

    public function reopen()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $userId   = (int) ($this->currentUser['id'] ?? 0);

        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan akhir sudah dipublikasikan oleh Kepala Laboratorium. Penilaian tidak dapat dibuka kembali.');
        }

        $this->evaluationModel->reopenEvaluator($periodId, $userId);

        if (($this->activePeriod['status'] ?? '') === 'konsensus') {
            $this->periodModel->update($periodId, ['status' => 'penilaian']);
            (new BordaResultModel())->deleteByPeriod($periodId);
        }

        return redirect()->to(base_url('penilaian-individual'))->with('success', 'Mode revisi diaktifkan. Silakan perbarui nilai dan kirim kembali penilaian Anda.');
    }
}
