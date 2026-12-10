<?php

namespace App\Models;

use CodeIgniter\Model;
use RuntimeException;

class BordaResultModel extends Model
{
    protected $table         = 'borda_results';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'period_id',
        'candidate_id',
        'total_borda_points',
        'borda_weight_score',
        'avg_moora_score',
        'rank_details_json',
        'final_rank',
        'decision_status',
        'calculated_at',
    ];

    /**
     * Mesin Agregasi Konsensus Kelompok GDSS Menggunakan Borda Voting (Sesuai Praktikum 7)
     *
     * Tahapan Perhitungan (mengikuti rumus Excel Sheet GDSS):
     * 1. Tentukan Bobot Borda per peringkat (untuk M kandidat aktif):
     *    BobotBorda(r) = M - r + 1  (Peringkat #1 = M, #2 = M-1, ..., #M = 1)
     * 2. Hitung kontribusi skor Borda dari tiap Pengambil Keputusan (DM):
     *    Kontribusi(i, d) = SkorPreferensi_MOORA(i, d) * BobotBorda(rank(i, d))
     * 3. Poin Borda kandidat i = Jumlah Kontribusi(i, d) dari seluruh DM
     * 4. Nilai Borda kandidat i = Poin Borda_i / Total seluruh Poin Borda semua kandidat
     * 5. Urutkan kandidat berdasarkan Nilai/Poin Borda tertinggi -> Ranking Akhir
     */
    public function executeConsensus(int $periodId, int $triggeredByUserId): array
    {
        $periodModel    = new SelectionPeriodModel();
        $userModel      = new UserModel();
        $candidateModel = new CandidateModel();
        $mooraModel     = new MooraResultModel();

        // 1. Validasi periode seleksi dan daftar Pengambil Keputusan (DM) aktif
        $period = $periodModel->find($periodId);
        if (! $period) {
            throw new RuntimeException('Periode seleksi tidak ditemukan.');
        }

        $dms = $userModel->getDecisionMakers($periodId);
        if (empty($dms)) {
            throw new RuntimeException('Tidak ada pengambil keputusan aktif.');
        }

        // 2. Pastikan seluruh DM sudah menyelesaikan penilaian dan sinkronkan hasil MOORA terbaru
        foreach ($dms as $dm) {
            if ($dm['eval_status'] !== 'selesai') {
                throw new RuntimeException('Seluruh pengambil keputusan harus menyelesaikan penilaian individual sebelum Konsensus Borda dijalankan.');
            }
            $mooraModel->calculateForEvaluator($periodId, (int) $dm['id'], true);
        }

        // 3. Ambil seluruh kandidat aktif dan hasil peringkat MOORA masing-masing DM
        $candidates = $candidateModel->getActiveByPeriod($periodId);
        $m          = count($candidates);
        if ($m === 0) {
            throw new RuntimeException('Tidak ada kandidat aktif untuk dihitung.');
        }

        $mooraRows       = $mooraModel->where('period_id', $periodId)->findAll();
        $mooraByCandEval = [];
        foreach ($mooraRows as $mr) {
            $mooraByCandEval[(int) $mr['candidate_id']][(int) $mr['evaluator_id']] = $mr;
        }

        $aggregated       = [];
        $grandTotalPoints = 0.0;

        // 4. Hitung kontribusi GDSS Borda per DM: Skor Preferensi MOORA (Yi) x Bobot Borda(rank)
        foreach ($candidates as $cand) {
            $cid         = (int) $cand['id'];
            $totalPoints = 0.0; // Total Poin Borda gabungan dari semua DM (Sigma Yi * BobotBorda)
            $sumMoora    = 0.0; // Disimpan internal untuk kompatibilitas kolom database
            $dmCount     = count($dms);
            $details     = [];

            foreach ($dms as $dm) {
                $evalId = (int) $dm['id'];
                $mr     = $mooraByCandEval[$cid][$evalId] ?? null;
                $rank   = $mr ? (int) $mr['rank_position'] : $m;
                $yi     = $mr ? (float) $mr['optimization_value'] : 0.0;

                // Bobot Borda berdasarkan peringkat MOORA: M - rank + 1 (Rank 1 = M, Rank M = 1)
                $bordaWeight = max(1, $m - $rank + 1);

                // Rumus Excel GDSS: Kontribusi = Skor Preferensi (Yi MOORA) x Bobot Borda(rank)
                $points = round($yi * $bordaWeight, 6);

                $totalPoints += $points;
                $sumMoora    += $yi;

                $details[] = [
                    'evaluator_id'       => $evalId,
                    'evaluator_name'     => $dm['full_name'],
                    'evaluator_initials' => $dm['initials'],
                    'role_name'          => $dm['role_name'],
                    'rank'               => $rank,
                    'borda_weight'       => $bordaWeight,
                    'points'             => $points,
                    'moora_yi'           => round($yi, 6),
                ];
            }

            $avgMoora          = $dmCount > 0 ? ($sumMoora / $dmCount) : 0.0;
            $totalPoints       = round($totalPoints, 6);
            $grandTotalPoints += $totalPoints;

            $aggregated[] = [
                'candidate_id'       => $cid,
                'code'               => $cand['code'],
                'nim'                => $cand['nim'],
                'full_name'          => $cand['full_name'],
                'study_program'      => $cand['study_program'],
                'ipk'                => (float) $cand['ipk'],
                'total_borda_points' => $totalPoints,
                'avg_moora_score'    => round($avgMoora, 6),
                'details'            => $details,
            ];
        }

        // 5. Urutkan kandidat: Poin Borda tertinggi -> jika seri cek IPK -> Kode kandidat
        usort($aggregated, static function (array $a, array $b): int {
            if (abs($b['total_borda_points'] - $a['total_borda_points']) > 1e-9) {
                return $b['total_borda_points'] <=> $a['total_borda_points'];
            }
            if (abs($b['ipk'] - $a['ipk']) > 1e-9) {
                return $b['ipk'] <=> $a['ipk'];
            }
            return strcmp($a['code'], $b['code']);
        });

        // 6. Hitung bobot konsensus Borda dan tetapkan status kelulusan sesuai kuota penerimaan
        $quota = max(1, (int) ($period['quota'] ?? 4));
        $now   = date('Y-m-d H:i:s');
        $batch = [];

        foreach ($aggregated as $idx => &$item) {
            $finalRank   = $idx + 1;
            $weightScore = $grandTotalPoints > 0 ? ($item['total_borda_points'] / $grandTotalPoints) : 0.0;
            // Rank 1..kuota = terpilih, 2 peringkat berikutnya = cadangan, sisanya = tidak_terpilih
            $status      = $finalRank <= $quota ? 'terpilih' : ($finalRank <= ($quota + 2) ? 'cadangan' : 'tidak_terpilih');

            $item['final_rank']         = $finalRank;
            $item['borda_weight_score'] = round($weightScore, 6);
            $item['decision_status']    = $status;

            $batch[] = [
                'period_id'          => $periodId,
                'candidate_id'       => $item['candidate_id'],
                'total_borda_points' => $item['total_borda_points'],
                'borda_weight_score' => $item['borda_weight_score'],
                'avg_moora_score'    => $item['avg_moora_score'],
                'rank_details_json'  => json_encode($item['details'], JSON_UNESCAPED_UNICODE),
                'final_rank'         => $finalRank,
                'decision_status'    => $status,
                'calculated_at'      => $now,
            ];
        }
        unset($item);

        // 7. Simpan hasil konsensus ke tabel borda_results dan perbarui status periode menjadi 'konsensus'
        $this->db->transStart();
        $this->where('period_id', $periodId)->delete();
        if (! empty($batch)) {
            $this->insertBatch($batch);
        }

        $newPeriodStatus = $period['status'] === 'dipublikasikan' ? 'dipublikasikan' : 'konsensus';
        $periodModel->update($periodId, [
            'status'                  => $newPeriodStatus,
            'consensus_calculated_at' => $now,
            'consensus_calculated_by' => $triggeredByUserId,
        ]);
        $this->db->transComplete();

        return $aggregated;
    }

    /**
     * Get Borda results joined with candidate profile
     */
    public function getResultsWithCandidates(int $periodId): array
    {
        $rows = $this->select('borda_results.*, c.code, c.nim, c.full_name, c.study_program, c.ipk, c.semester, c.preferred_courses')
            ->join('candidates c', 'c.id = borda_results.candidate_id')
            ->where('borda_results.period_id', $periodId)
            ->orderBy('borda_results.final_rank', 'ASC')
            ->findAll();

        foreach ($rows as &$r) {
            $r['details'] = json_decode($r['rank_details_json'] ?? '[]', true) ?: [];
        }
        unset($r);

        return $rows;
    }

    /**
     * Re-apply quota thresholds when publishing official SK decision
     */
    public function applyQuotaDecisionStatus(int $periodId, int $quota): void
    {
        $rows = $this->where('period_id', $periodId)
            ->orderBy('final_rank', 'ASC')
            ->findAll();

        foreach ($rows as $row) {
            $r      = (int) $row['final_rank'];
            $status = $r <= $quota ? 'terpilih' : ($r <= ($quota + 2) ? 'cadangan' : 'tidak_terpilih');
            $this->update((int) $row['id'], ['decision_status' => $status]);
        }
    }

    public function deleteByPeriod(int $periodId): void
    {
        $this->where('period_id', $periodId)->delete();
    }
}
