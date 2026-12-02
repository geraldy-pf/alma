<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'role_id',
        'username',
        'email',
        'password_hash',
        'full_name',
        'greeting_name',
        'nip_nim',
        'initials',
        'avatar_color',
        'is_active',
        'last_login_at',
    ];

    /**
     * Find active user with role permissions by ID (used for session refresh)
     */
    public function findActiveWithRole(int $userId): ?array
    {
        return $this->select('users.*, r.slug as role_slug, r.name as role_name, r.description as role_description, r.can_crud_criteria, r.can_edit_rubric, r.can_crud_candidates, r.can_run_consensus, r.can_publish_decision, r.can_manage_settings')
            ->join('roles r', 'r.id = users.role_id')
            ->where('users.id', $userId)
            ->where('users.is_active', 1)
            ->first();
    }

    /**
     * Find user by username or email for login authentication
     */
    public function findByIdentityWithRole(string $identity): ?array
    {
        return $this->select('users.*, r.slug as role_slug, r.name as role_name, r.can_crud_criteria, r.can_edit_rubric, r.can_crud_candidates, r.can_run_consensus, r.can_publish_decision, r.can_manage_settings')
            ->join('roles r', 'r.id = users.role_id')
            ->groupStart()
                ->where('users.username', $identity)
                ->orWhere('users.email', $identity)
            ->groupEnd()
            ->first();
    }

    /**
     * Build normalized session payload from joined user-role row
     */
    public function buildSessionPayload(array $user): array
    {
        return [
            'id'            => (int) $user['id'],
            'role_id'       => (int) $user['role_id'],
            'role_slug'     => $user['role_slug'],
            'role_name'     => $user['role_name'],
            'username'      => $user['username'],
            'email'         => $user['email'],
            'full_name'     => $user['full_name'],
            'greeting_name' => $user['greeting_name'] ?: $user['full_name'],
            'nip_nim'       => $user['nip_nim'],
            'initials'      => $user['initials'],
            'avatar_color'  => $user['avatar_color'] ?: 'blue',
            'permissions'   => [
                'can_crud_criteria'    => (bool) $user['can_crud_criteria'],
                'can_edit_rubric'      => (bool) $user['can_edit_rubric'],
                'can_crud_candidates'  => (bool) $user['can_crud_candidates'],
                'can_run_consensus'    => (bool) $user['can_run_consensus'],
                'can_publish_decision' => (bool) $user['can_publish_decision'],
                'can_manage_settings'  => (bool) $user['can_manage_settings'],
            ],
        ];
    }

    /**
     * Get active accounts for quick-role selector on login page
     */
    public function getActiveDemoAccounts(): array
    {
        return $this->select('users.username, users.email, users.full_name, users.initials, users.avatar_color, r.name as role_name, r.slug as role_slug')
            ->join('roles r', 'r.id = users.role_id')
            ->where('users.is_active', 1)
            ->orderBy('r.id', 'ASC')
            ->findAll();
    }

    /**
     * Get all active Decision Makers along with their evaluation status in a given period
     */
    public function getDecisionMakers(int $periodId): array
    {
        $rows = $this->select('users.*, r.slug as role_slug, r.name as role_name, e.id as evaluation_id, e.status as eval_status, e.submitted_at, e.notes as eval_notes')
            ->join('roles r', 'r.id = users.role_id')
            ->join('evaluations e', 'e.evaluator_id = users.id AND e.period_id = ' . $periodId, 'left')
            ->where('users.is_active', 1)
            ->orderBy('r.id', 'ASC')
            ->orderBy('users.id', 'ASC')
            ->findAll();

        foreach ($rows as &$r) {
            if (empty($r['eval_status'])) {
                $r['eval_status'] = 'belum_mengisi';
            }
        }
        unset($r);

        return $rows;
    }

    /**
     * Get all users (active & inactive) with role & evaluation status for Settings management
     */
    public function getAllWithRoleAndEval(int $periodId): array
    {
        return $this->select('users.*, r.name as role_name, r.slug as role_slug, e.status as eval_status')
            ->join('roles r', 'r.id = users.role_id')
            ->join('evaluations e', 'e.evaluator_id = users.id AND e.period_id = ' . $periodId, 'left')
            ->orderBy('r.id', 'ASC')
            ->orderBy('users.id', 'ASC')
            ->findAll();
    }

    public function isEmailTakenByOther(string $email, int $excludeUserId): bool
    {
        return $this->where('email', $email)
            ->where('id !=', $excludeUserId)
            ->countAllResults() > 0;
    }

    public function isUsernameOrEmailTaken(string $username, string $email): bool
    {
        return $this->groupStart()
                ->where('username', $username)
                ->orWhere('email', $email)
            ->groupEnd()
            ->countAllResults() > 0;
    }
}
