<?php

namespace App\Models;

use CodeIgniter\Model;

class EvaluationScoreModel extends Model
{
    protected $table         = 'evaluation_scores';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'evaluation_id',
        'candidate_id',
        'criterion_id',
        'score',
        'note',
    ];

    public function getByEvaluation(int $evaluationId): array
    {
        return $this->where('evaluation_id', $evaluationId)->findAll();
    }
}
