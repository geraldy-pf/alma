<?php

namespace App\Models;

use CodeIgniter\Model;

class EvaluationModel extends Model
{
    protected $table         = 'evaluations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'period_id',
        'evaluator_id',
        'status',
        'notes',
        'submitted_at',
    ];

    public function findByPeriodAndEvaluator(int $periodId, int $evaluatorId): ?array
    {
        return $this->where('period_id', $periodId)
            ->where('evaluator_id', $evaluatorId)
            ->first();
    }

    public function getOrCreate(int $periodId, int $evaluatorId, string $initialStatus = 'belum_mengisi'): array
    {
        $eval = $this->findByPeriodAndEvaluator($periodId, $evaluatorId);
        if (! $eval) {
            $this->insert([
                'period_id'    => $periodId,
                'evaluator_id' => $evaluatorId,
                'status'       => $initialStatus,
            ]);
            $eval = $this->find((int) $this->getInsertID());
        }
        return $eval;
    }

    public function getCompletedByPeriod(int $periodId): array
    {
        return $this->where('period_id', $periodId)
            ->where('status', 'selesai')
            ->findAll();
    }

    public function reopenCompletedInPeriod(int $periodId): void
    {
        $this->where('period_id', $periodId)
            ->where('status', 'selesai')
            ->set(['status' => 'draft', 'updated_at' => date('Y-m-d H:i:s')])
            ->update();
    }

    public function reopenEvaluator(int $periodId, int $evaluatorId): void
    {
        $this->where('period_id', $periodId)
            ->where('evaluator_id', $evaluatorId)
            ->set(['status' => 'draft', 'updated_at' => date('Y-m-d H:i:s')])
            ->update();
    }

    /**
     * Persist full score matrix and update evaluation header atomically
     */
    public function saveMatrixScores(int $evalId, array $scoreRows, string $newStatus, ?string $notes): void
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        $this->db->table('evaluation_scores')->where('evaluation_id', $evalId)->delete();
        if (! empty($scoreRows)) {
            $this->db->table('evaluation_scores')->insertBatch($scoreRows);
        }

        $this->update($evalId, [
            'status'       => $newStatus,
            'notes'        => $notes,
            'submitted_at' => $newStatus === 'selesai' ? $now : null,
        ]);

        $this->db->transComplete();
    }

    /**
     * Save scores for a single candidate inside an evaluation
     */
    public function saveCandidateScores(int $evalId, int $candidateId, array $scores): void
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        $this->db->table('evaluation_scores')
            ->where('evaluation_id', $evalId)
            ->where('candidate_id', $candidateId)
            ->delete();

        foreach ($scores as $critId => $val) {
            $num = (float) $val;
            if ($num >= 1 && $num <= 5) {
                $this->db->table('evaluation_scores')->insert([
                    'evaluation_id' => $evalId,
                    'candidate_id'  => $candidateId,
                    'criterion_id'  => (int) $critId,
                    'score'         => $num,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }

        $this->db->transComplete();
    }
}
