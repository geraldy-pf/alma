<?php

namespace App\Controllers;

use App\Models\BordaResultModel;
use App\Models\CandidateModel;
use App\Models\CriteriaModel;
use App\Models\MooraResultModel;

class ReportController extends BaseController
{
    private function gatherReportContext(): array
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);

        $candidateModel = new CandidateModel();
        $criteriaModel  = new CriteriaModel();
        $mooraModel     = new MooraResultModel();
        $bordaModel     = new BordaResultModel();

        $candidates            = $candidateModel->getAllByPeriod($periodId);
        $activeCandidatesCount = count(array_filter($candidates, static fn($c) => $c['status'] === 'aktif'));
        $criteria              = $criteriaModel->getByPeriodOrdered($periodId);
        $totalWeight           = $criteriaModel->calculateTotalWeight($criteria);

        $dms     = $this->userModel->getDecisionMakers($periodId);
        $doneDms = count(array_filter($dms, static fn($d) => $d['eval_status'] === 'selesai'));

        $mooraPerDm = [];
        foreach ($dms as $dm) {
            if ($dm['eval_status'] === 'selesai') {
                $mooraPerDm[(int) $dm['id']] = $mooraModel->calculateForEvaluator($periodId, (int) $dm['id'], false);
            }
        }

        $hasConsensus = in_array($this->activePeriod['status'] ?? '', ['konsensus', 'dipublikasikan'], true);
        $bordaResults = $hasConsensus ? $bordaModel->getResultsWithCandidates($periodId) : [];

        return [
            'candidates'            => $candidates,
            'activeCandidatesCount' => $activeCandidatesCount,
            'criteria'              => $criteria,
            'totalWeight'           => $totalWeight,
            'dms'                   => $dms,
            'doneDms'               => $doneDms,
            'totalDms'              => count($dms),
            'mooraPerDm'            => $mooraPerDm,
            'hasConsensus'          => $hasConsensus,
            'isPublished'           => ($this->activePeriod['status'] ?? '') === 'dipublikasikan',
            'bordaResults'          => $bordaResults,
        ];
    }

    public function index()
    {
        $ctx = $this->gatherReportContext();

        return $this->renderAlma('reports/index', array_merge($ctx, [
            'activeMenu' => 'laporan',
            'pageTitle'  => 'Laporan',
            'breadcrumb' => 'Laporan',
        ]));
    }

    public function print()
    {
        $ctx = $this->gatherReportContext();

        return view('reports/print', array_merge($ctx, [
            'currentUser'  => $this->currentUser,
            'activePeriod' => $this->activePeriod,
        ]));
    }

    public function exportCsv()
    {
        $ctx      = $this->gatherReportContext();
        $period   = $this->activePeriod['name'] ?? 'Periode';
        $filename = 'Laporan_ALMA_' . preg_replace('/[^A-Za-z0-9]+/', '_', $period) . '_' . date('Ymd_His') . '.csv';

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF");

        if (! empty($ctx['bordaResults'])) {
            $headers = ['Peringkat Akhir', 'Kode', 'NIM', 'Nama Kandidat', 'Program Studi', 'IPK'];
            foreach ($ctx['dms'] as $dm) {
                $headers[] = 'Rank MOORA (' . $dm['role_name'] . ')';
                $headers[] = 'Poin Borda (' . $dm['initials'] . ')';
            }
            $headers[] = 'Total Poin Borda';
            $headers[] = 'Bobot Konsensus';
            $headers[] = 'Rata-rata Nilai Optimasi MOORA';
            $headers[] = 'Status Keputusan';
            fputcsv($fh, $headers);

            foreach ($ctx['bordaResults'] as $row) {
                $detailMap = [];
                foreach ($row['details'] as $d) {
                    $detailMap[(int) $d['evaluator_id']] = $d;
                }
                $line = [
                    $row['final_rank'],
                    $row['code'],
                    $row['nim'],
                    $row['full_name'],
                    $row['study_program'],
                    number_format((float) $row['ipk'], 2, '.', ''),
                ];
                foreach ($ctx['dms'] as $dm) {
                    $det    = $detailMap[(int) $dm['id']] ?? null;
                    $line[] = $det ? $det['rank'] : '-';
                    $line[] = $det ? $det['points'] : '-';
                }
                $line[] = $row['total_borda_points'];
                $line[] = number_format((float) $row['borda_weight_score'], 4, '.', '');
                $line[] = number_format((float) $row['avg_moora_score'], 4, '.', '');
                $line[] = strtoupper(str_replace('_', ' ', $row['decision_status']));
                fputcsv($fh, $line);
            }
        } else {
            fputcsv($fh, ['Kode', 'NIM', 'Nama Kandidat', 'Program Studi', 'Semester', 'IPK', 'Status']);
            foreach ($ctx['candidates'] as $c) {
                fputcsv($fh, [
                    $c['code'],
                    $c['nim'],
                    $c['full_name'],
                    $c['study_program'],
                    $c['semester'],
                    $c['ipk'],
                    strtoupper($c['status']),
                ]);
            }
        }

        rewind($fh);
        $csvContent = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csvContent);
    }
}
