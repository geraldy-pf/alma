<?php

namespace App\Models;

use CodeIgniter\Model;

class CandidateModel extends Model
{
    protected $table         = 'candidates';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'period_id',
        'code',
        'nim',
        'full_name',
        'study_program',
        'semester',
        'ipk',
        'email',
        'phone',
        'preferred_courses',
        'experience_notes',
        'status',
        'created_by',
    ];

    public function getByPeriodWithCreator(int $periodId): array
    {
        return $this->select('candidates.*, u.full_name as creator_name')
            ->join('users u', 'u.id = candidates.created_by', 'left')
            ->where('candidates.period_id', $periodId)
            ->orderBy('candidates.code', 'ASC')
            ->findAll();
    }

    public function getAllByPeriod(int $periodId): array
    {
        return $this->where('period_id', $periodId)
            ->orderBy('code', 'ASC')
            ->findAll();
    }

    public function getActiveByPeriod(int $periodId): array
    {
        return $this->where('period_id', $periodId)
            ->where('status', 'aktif')
            ->orderBy('code', 'ASC')
            ->findAll();
    }

    public function countTotalByPeriod(int $periodId): int
    {
        return (int) $this->where('period_id', $periodId)->countAllResults();
    }

    public function countActiveByPeriod(int $periodId): int
    {
        return (int) $this->where('period_id', $periodId)
            ->where('status', 'aktif')
            ->countAllResults();
    }

    public function findInPeriod(int $id, int $periodId): ?array
    {
        return $this->where('id', $id)
            ->where('period_id', $periodId)
            ->first();
    }

    public function generateNextCode(array $candidates): string
    {
        $maxNum = 0;
        foreach ($candidates as $cand) {
            if (preg_match('/^K(\d+)$/i', $cand['code'], $m)) {
                $maxNum = max($maxNum, (int) $m[1]);
            }
        }
        return 'K' . str_pad((string) ($maxNum + 1), 3, '0', STR_PAD_LEFT);
    }

    public function existsCodeInPeriod(int $periodId, string $code): bool
    {
        return $this->where('period_id', $periodId)
            ->where('code', $code)
            ->countAllResults() > 0;
    }

    public function existsNimInPeriod(int $periodId, string $nim): bool
    {
        return $this->where('period_id', $periodId)
            ->where('nim', $nim)
            ->countAllResults() > 0;
    }

    public function existsDuplicateOnUpdate(int $periodId, int $excludeId, string $code, string $nim): bool
    {
        return $this->where('period_id', $periodId)
            ->where('id !=', $excludeId)
            ->groupStart()
                ->where('code', $code)
                ->orWhere('nim', $nim)
            ->groupEnd()
            ->countAllResults() > 0;
    }
}
