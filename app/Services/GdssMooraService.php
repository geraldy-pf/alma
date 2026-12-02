<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use App\Models\BordaResultModel;
use App\Models\MooraResultModel;
use App\Models\SelectionPeriodModel;
use App\Models\UserModel;

/**
 * Thin Facade delegating to MVC Domain Models (MooraResultModel & BordaResultModel)
 */
class GdssMooraService
{
    public function getActivePeriod(): ?array
    {
        $sessionPeriodId = session()->get('active_period_id');
        return (new SelectionPeriodModel())->getActivePeriod($sessionPeriodId ? (int) $sessionPeriodId : null);
    }

    public function getDecisionMakers(int $periodId): array
    {
        return (new UserModel())->getDecisionMakers($periodId);
    }

    public function calculateIndividualMoora(int $periodId, int $evaluatorId, bool $persist = true): array
    {
        return (new MooraResultModel())->calculateForEvaluator($periodId, $evaluatorId, $persist);
    }

    public function recalculateAllMooraForPeriod(int $periodId): void
    {
        (new MooraResultModel())->recalculateAllForPeriod($periodId);
    }

    public function executeBordaConsensus(int $periodId, int $triggeredByUserId): array
    {
        return (new BordaResultModel())->executeConsensus($periodId, $triggeredByUserId);
    }

    public function getBordaResults(int $periodId): array
    {
        return (new BordaResultModel())->getResultsWithCandidates($periodId);
    }

    public function logActivity(
        int $periodId,
        ?int $userId,
        string $actionType,
        string $title,
        string $subtitle,
        string $iconColor = 'blue',
        bool $notifyAll = false,
        string $notifMessage = '',
        string $notifType = 'info',
        string $actionUrl = 'dashboard'
    ): void {
        (new ActivityLogModel())->record(
            $periodId,
            $userId,
            $actionType,
            $title,
            $subtitle,
            $iconColor,
            $notifyAll,
            $notifMessage,
            $notifType,
            $actionUrl
        );
    }
}
