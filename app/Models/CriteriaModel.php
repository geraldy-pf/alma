<?php

namespace App\Models;

use CodeIgniter\Model;

class CriteriaModel extends Model
{
    protected $table         = 'criteria';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'period_id',
        'code',
        'name',
        'weight',
        'attribute',
        'description',
        'rubric_scale_1',
        'rubric_scale_2',
        'rubric_scale_3',
        'rubric_scale_4',
        'rubric_scale_5',
        'sort_order',
    ];

    public function getByPeriodOrdered(int $periodId): array
    {
        return $this->where('period_id', $periodId)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('code', 'ASC')
            ->findAll();
    }

    public function countByPeriod(int $periodId): int
    {
        return (int) $this->where('period_id', $periodId)->countAllResults();
    }

    public function findInPeriod(int $id, int $periodId): ?array
    {
        return $this->where('id', $id)
            ->where('period_id', $periodId)
            ->first();
    }

    public function calculateTotalWeight(array $criteria): float
    {
        $total = 0.0;
        foreach ($criteria as $c) {
            $total += (float) $c['weight'];
        }
        return round($total, 2);
    }

    public function generateNextCode(array $criteria): string
    {
        $maxNum = 0;
        foreach ($criteria as $c) {
            if (preg_match('/^C(\d+)$/i', $c['code'], $m)) {
                $maxNum = max($maxNum, (int) $m[1]);
            }
        }
        return 'C' . ($maxNum + 1);
    }

    public function existsCodeInPeriod(int $periodId, string $code, ?int $excludeId = null): bool
    {
        $builder = $this->where('period_id', $periodId)->where('code', $code);
        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }

    public function copyFromPeriod(int $fromPeriodId, int $toPeriodId): void
    {
        $oldRows = $this->where('period_id', $fromPeriodId)->findAll();
        foreach ($oldRows as $row) {
            unset($row['id'], $row['created_at'], $row['updated_at']);
            $row['period_id'] = $toPeriodId;
            $this->insert($row);
        }
    }
}
