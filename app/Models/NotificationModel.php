<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table         = 'notifications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'user_id',
        'period_id',
        'title',
        'message',
        'type',
        'action_url',
        'is_read',
        'created_at',
    ];

    public function getRecentForUser(int $userId, int $limit = 12): array
    {
        return $this->where('user_id', $userId)
            ->orderBy('is_read', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    public function countUnreadForUser(int $userId): int
    {
        return (int) $this->where('user_id', $userId)
            ->where('is_read', 0)
            ->countAllResults();
    }

    public function markAllReadForUser(int $userId): void
    {
        $this->where('user_id', $userId)->set(['is_read' => 1])->update();
    }

    public function markReadAndGet(int $id, int $userId): ?array
    {
        $notif = $this->where('id', $id)->where('user_id', $userId)->first();
        if ($notif) {
            $this->update($id, ['is_read' => 1]);
        }
        return $notif ?: null;
    }

    public function broadcastToActiveUsers(
        int $periodId,
        ?int $actorUserId,
        string $title,
        string $message,
        string $type = 'info',
        string $actionUrl = 'dashboard'
    ): void {
        $users = (new UserModel())->where('is_active', 1)->findAll();
        $now   = date('Y-m-d H:i:s');
        $batch = [];

        foreach ($users as $u) {
            $batch[] = [
                'user_id'    => (int) $u['id'],
                'period_id'  => $periodId,
                'title'      => $title,
                'message'    => $message,
                'type'       => $type,
                'action_url' => ltrim($actionUrl, '/'),
                'is_read'    => ((int) $u['id'] === (int) $actorUserId) ? 1 : 0,
                'created_at' => $now,
            ];
        }

        if (! empty($batch)) {
            $this->insertBatch($batch);
        }
    }
}
