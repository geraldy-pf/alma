<?php

namespace App\Models;

use CodeIgniter\Model;

class SelectionPeriodModel extends Model
{
    protected $table         = 'selection_periods';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'academic_year',
        'semester',
        'laboratory_name',
        'quota',
        'status',
        'is_active',
        'consensus_calculated_at',
        'consensus_calculated_by',
        'decision_published_at',
        'decision_published_by',
        'decision_number',
        'decision_notes',
    ];

    /**
     * Get currently selected period from session or fallback to primary active period
     */
    public function getActivePeriod(?int $sessionPeriodId = null): ?array
    {
        if ($sessionPeriodId) {
            $period = $this->find($sessionPeriodId);
            if ($period) {
                return $period;
            }
        }

        $period = $this->where('is_active', 1)->orderBy('id', 'DESC')->first();
        if (! $period) {
            $period = $this->orderBy('id', 'DESC')->first();
        }

        return $period ?: null;
    }

    public function getAllOrdered(): array
    {
        return $this->orderBy('is_active', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function setPrimaryActive(int $periodId): void
    {
        $this->db->table($this->table)->update(['is_active' => 0]);
        $this->update($periodId, ['is_active' => 1]);
    }

    public function createPeriodAndActivate(array $data): int
    {
        $this->db->table($this->table)->update(['is_active' => 0]);
        $data['is_active'] = 1;
        $data['status']    = $data['status'] ?? 'penilaian';
        $this->insert($data);

        return (int) $this->getInsertID();
    }
}
