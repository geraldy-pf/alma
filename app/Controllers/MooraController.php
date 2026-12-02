<?php

namespace App\Controllers;

use App\Models\MooraResultModel;

class MooraController extends BaseController
{
    public function index()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $userId   = (int) ($this->currentUser['id'] ?? 0);

        $dms             = $this->userModel->getDecisionMakers($periodId);
        $requestedEvalId = (int) ($this->request->getGet('evaluator') ?: $userId);
        $selectedDm      = null;

        foreach ($dms as $dm) {
            if ((int) $dm['id'] === $requestedEvalId) {
                if ((int) $dm['id'] === $userId || $dm['eval_status'] === 'selesai' || alma_can('can_run_consensus')) {
                    $selectedDm = $dm;
                }
                break;
            }
        }

        if (! $selectedDm) {
            foreach ($dms as $dm) {
                if ((int) $dm['id'] === $userId) {
                    $selectedDm = $dm;
                    break;
                }
            }
            if (! $selectedDm && ! empty($dms)) {
                $selectedDm = $dms[0];
            }
        }

        $targetEvalId = (int) ($selectedDm['id'] ?? $userId);
        $mooraData    = (new MooraResultModel())->calculateForEvaluator($periodId, $targetEvalId, false);

        return $this->renderAlma('moora/index', [
            'activeMenu' => 'moora',
            'pageTitle'  => 'Peringkat MOORA',
            'breadcrumb' => 'Peringkat MOORA',
            'dms'        => $dms,
            'selectedDm' => $selectedDm,
            'mooraData'  => $mooraData,
        ]);
    }
}
