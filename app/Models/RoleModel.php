<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table            = 'roles';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'slug',
        'name',
        'description',
        'can_crud_criteria',
        'can_edit_rubric',
        'can_crud_candidates',
        'can_run_consensus',
        'can_publish_decision',
        'can_manage_settings',
    ];

    public function getAllOrdered(): array
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }
}
