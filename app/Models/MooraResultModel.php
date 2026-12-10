<?php

namespace App\Models;

use CodeIgniter\Model;

class MooraResultModel extends Model
{
    protected $table         = 'moora_results';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'period_id',
        'evaluator_id',
        'candidate_id',
        'benefit_value',
        'cost_value',
        'optimization_value',
        'rank_position',
        'calculated_at',
    ];

    /**
     * Mesin Perhitungan Matematis MOORA Individual (Logika Domain MVC)
     *
     * Tahapan Perhitungan:
     * 1. Pembentukan Matriks Keputusan (X) = [x_ij] dari skor penilai (skala 1-5)
     * 2. Normalisasi Rasio Vektor (X*): x*_ij = x_ij / akar(jumlah kuadrat x_ij per kriteria)
     * 3. Matriks Normalisasi Terbobot (V): v_ij = bobot_normalisasi * x*_ij
     * 4. Nilai Optimasi Multiobjektif (Yi): Yi = Total Nilai Benefit - Total Nilai Cost
     * 5. Perangkingan: Urutkan nilai Yi dari terbesar ke terkecil dan simpan ke tabel moora_results
     */
    public function calculateForEvaluator(int $periodId, int $evaluatorId, bool $persist = true): array
    {
        $candidateModel = new CandidateModel();
        $criteriaModel  = new CriteriaModel();
        $evalModel      = new EvaluationModel();
        $scoreModel     = new EvaluationScoreModel();

        // Ambil daftar kandidat aktif, kriteria terurut, dan data evaluasi milik penilai (DM)
        $candidates = $candidateModel->getActiveByPeriod($periodId);
        $criteria   = $criteriaModel->getByPeriodOrdered($periodId);
        $evaluation = $evalModel->findByPeriodAndEvaluator($periodId, $evaluatorId);

        if (empty($candidates) || empty($criteria) || ! $evaluation) {
            return [
                'has_data'      => false,
                'candidates'    => $candidates,
                'criteria'      => $criteria,
                'evaluation'    => $evaluation,
                'raw_matrix'    => [],
                'denominators'  => [],
                'norm_matrix'   => [],
                'weight_matrix' => [],
                'rankings'      => [],
            ];
        }

        $scoreRows = $scoreModel->getByEvaluation((int) $evaluation['id']);
        if (empty($scoreRows)) {
            return [
                'has_data'      => false,
                'candidates'    => $candidates,
                'criteria'      => $criteria,
                'evaluation'    => $evaluation,
                'raw_matrix'    => [],
                'denominators'  => [],
                'norm_matrix'   => [],
                'weight_matrix' => [],
                'rankings'      => [],
            ];
        }

        // Tahap 1: Susun Matriks Keputusan (X) -> $rawMatrix[id_kandidat][id_kriteria] = skor
        $rawMatrix = [];
        foreach ($scoreRows as $row) {
            $rawMatrix[(int) $row['candidate_id']][(int) $row['criterion_id']] = (float) $row['score'];
        }

        // Hitung total bobot kriteria (umumnya 100%) untuk konversi ke bobot desimal (wj)
        $totalWeight = $criteriaModel->calculateTotalWeight($criteria);
        if ($totalWeight <= 0) {
            $totalWeight = 100.0;
        }

        // Tahap 2a: Hitung pembagi vektor per kriteria = sqrt(sigma x_ij^2)
        $denominators = [];
        foreach ($criteria as $c) {
            $cid   = (int) $c['id'];
            $sumSq = 0.0;
            foreach ($candidates as $cand) {
                $val    = $rawMatrix[(int) $cand['id']][$cid] ?? 0.0;
                $sumSq += ($val * $val); // Kuadratkan skor kandidat
            }
            $denominators[$cid] = $sumSq > 0 ? sqrt($sumSq) : 0.0; // Akar kuadrat total
        }

        // Tahap 2b, 3, & 4: Normalisasi Matriks (X*), Matriks Terbobot (V), & Nilai Optimasi (Yi)
        $normMatrix   = [];
        $weightMatrix = [];
        $results      = [];

        foreach ($candidates as $cand) {
            $candId     = (int) $cand['id'];
            $benefitSum = 0.0; // Total nilai terbobot kriteria Benefit (Max)
            $costSum    = 0.0; // Total nilai terbobot kriteria Cost (Min)

            foreach ($criteria as $c) {
                $cid   = (int) $c['id'];
                $wNorm = ((float) $c['weight']) / $totalWeight; // Bobot desimal (misal 20% -> 0.20)
                $xij   = $rawMatrix[$candId][$cid] ?? 0.0;
                $denom = $denominators[$cid];
                $xNorm = $denom > 0 ? ($xij / $denom) : 0.0;    // Normalisasi: x_ij / pembagi
                $vVal  = $wNorm * $xNorm;                       // Terbobot: w_j * x*_ij

                $normMatrix[$candId][$cid]   = $xNorm;
                $weightMatrix[$candId][$cid] = $vVal;

                // Pisahkan penjumlahan antara atribut Cost dan Benefit
                if ($c['attribute'] === 'cost') {
                    $costSum += $vVal;
                } else {
                    $benefitSum += $vVal;
                }
            }

            // Hitung Nilai Optimasi Akhir MOORA: Yi = Sigma Benefit - Sigma Cost
            $yi = $benefitSum - $costSum;

            $results[] = [
                'candidate_id'       => $candId,
                'code'               => $cand['code'],
                'nim'                => $cand['nim'],
                'full_name'          => $cand['full_name'],
                'study_program'      => $cand['study_program'],
                'ipk'                => (float) $cand['ipk'],
                'benefit_value'      => round($benefitSum, 6),
                'cost_value'         => round($costSum, 6),
                'optimization_value' => round($yi, 6),
            ];
        }

        // Tahap 5: Urutkan peringkat berdasarkan Yi tertinggi (jika seri: cek Benefit -> IPK -> Kode)
        usort($results, static function (array $a, array $b): int {
            if (abs($b['optimization_value'] - $a['optimization_value']) > 1e-9) {
                return $b['optimization_value'] <=> $a['optimization_value'];
            }
            if (abs($b['benefit_value'] - $a['benefit_value']) > 1e-9) {
                return $b['benefit_value'] <=> $a['benefit_value'];
            }
            if (abs($b['ipk'] - $a['ipk']) > 1e-9) {
                return $b['ipk'] <=> $a['ipk'];
            }
            return strcmp($a['code'], $b['code']);
        });

        // Tetapkan nomor peringkat (#1, #2, dst.)
        $now = date('Y-m-d H:i:s');
        foreach ($results as $idx => &$res) {
            $res['rank_position'] = $idx + 1;
        }
        unset($res);

        // Simpan hasil perhitungan permanen ke tabel moora_results jika status evaluasi sudah 'selesai'
        if ($persist && $evaluation['status'] === 'selesai') {
            $this->db->transStart();
            $this->where('period_id', $periodId)
                ->where('evaluator_id', $evaluatorId)
                ->delete();

            $batch = [];
            foreach ($results as $res) {
                $batch[] = [
                    'period_id'          => $periodId,
                    'evaluator_id'       => $evaluatorId,
                    'candidate_id'       => $res['candidate_id'],
                    'benefit_value'      => $res['benefit_value'],
                    'cost_value'         => $res['cost_value'],
                    'optimization_value' => $res['optimization_value'],
                    'rank_position'      => $res['rank_position'],
                    'calculated_at'      => $now,
                ];
            }
            if (! empty($batch)) {
                $this->insertBatch($batch);
            }
            $this->db->transComplete();
        }

        return [
            'has_data'      => true,
            'candidates'    => $candidates,
            'criteria'      => $criteria,
            'evaluation'    => $evaluation,
            'raw_matrix'    => $rawMatrix,
            'denominators'  => $denominators,
            'norm_matrix'   => $normMatrix,
            'weight_matrix' => $weightMatrix,
            'rankings'      => $results,
        ];
    }

    /**
     * Recalculate MOORA across all completed evaluations in a period
     */
    public function recalculateAllForPeriod(int $periodId): void
    {
        $evalModel   = new EvaluationModel();
        $periodModel = new SelectionPeriodModel();
        $userModel   = new UserModel();

        $completed = $evalModel->getCompletedByPeriod($periodId);
        foreach ($completed as $eval) {
            $this->calculateForEvaluator($periodId, (int) $eval['evaluator_id'], true);
        }

        $period = $periodModel->find($periodId);
        if ($period && $period['status'] === 'konsensus') {
            $dms     = $userModel->getDecisionMakers($periodId);
            $allDone = ! empty($dms) && count(array_filter($dms, static fn($d) => $d['eval_status'] === 'selesai')) === count($dms);
            if ($allDone) {
                (new BordaResultModel())->executeConsensus($periodId, (int) ($period['consensus_calculated_by'] ?? 1));
            }
        }
    }
}
