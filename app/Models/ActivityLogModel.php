<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'period_id',
        'user_id',
        'action_type',
        'title',
        'subtitle',
        'icon_color',
        'created_at',
    ];

    public function getRecentByPeriod(int $periodId, int $limit = 5): array
    {
        return $this->where('period_id', $periodId)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }

    /**
     * Record activity log and optionally trigger system-wide notification
     */
    public function record(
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
        $this->insert([
            'period_id'   => $periodId,
            'user_id'     => $userId,
            'action_type' => $actionType,
            'title'       => $title,
            'subtitle'    => $subtitle,
            'icon_color'  => $iconColor,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);

        if ($notifyAll && $notifMessage !== '') {
            (new NotificationModel())->broadcastToActiveUsers(
                $periodId,
                $userId,
                $title,
                $notifMessage,
                $notifType,
                $actionUrl
            );
        }
    }
}
