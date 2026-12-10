<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAlmaSchema extends Migration
{
    public function up(): void
    {
        // 1. roles
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'can_crud_criteria' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'can_edit_rubric' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'can_crud_candidates' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'can_run_consensus' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'can_publish_decision' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'can_manage_settings' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('roles', true, ['ENGINE' => 'InnoDB']);

        // 2. users
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'role_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'password_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'full_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'greeting_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'null'       => true,
            ],
            'nip_nim' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
                'null'       => true,
            ],
            'initials' => [
                'type'       => 'VARCHAR',
                'constraint' => 5,
            ],
            'avatar_color' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'blue',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'last_login_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->addUniqueKey('email');
        $this->forge->addKey('role_id');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('users', true, ['ENGINE' => 'InnoDB']);

        // 3. selection_periods
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'academic_year' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'semester' => [
                'type'       => 'ENUM',
                'constraint' => ['Ganjil', 'Genap'],
                'default'    => 'Ganjil',
            ],
            'laboratory_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'default'    => 'Laboratorium Praktikum Sistem Informasi',
            ],
            'quota' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 4,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['persiapan', 'penilaian', 'konsensus', 'dipublikasikan'],
                'default'    => 'penilaian',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'consensus_calculated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'consensus_calculated_by' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'decision_published_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'decision_published_by' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'decision_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'decision_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('is_active');
        $this->forge->addForeignKey('consensus_calculated_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('decision_published_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('selection_periods', true, ['ENGINE' => 'InnoDB']);

        // 4. candidates
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'period_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'nim' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'full_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'study_program' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Teknik Informatika',
            ],
            'semester' => [
                'type'       => 'TINYINT',
                'constraint' => 2,
                'unsigned'   => true,
                'default'    => 5,
            ],
            'ipk' => [
                'type'       => 'DECIMAL',
                'constraint' => '3,2',
                'default'    => '3.75',
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ],
            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ],
            'preferred_courses' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'experience_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'nonaktif'],
                'default'    => 'aktif',
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['period_id', 'code'], 'uq_candidate_period_code');
        $this->forge->addUniqueKey(['period_id', 'nim'], 'uq_candidate_period_nim');
        $this->forge->addKey(['period_id', 'status']);
        $this->forge->addForeignKey('period_id', 'selection_periods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('candidates', true, ['ENGINE' => 'InnoDB']);

        // 5. criteria
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'period_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 15,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
            ],
            'weight' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
                'default'    => '0.00',
            ],
            'attribute' => [
                'type'       => 'ENUM',
                'constraint' => ['benefit', 'cost'],
                'default'    => 'benefit',
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'rubric_scale_1' => [
                'type'       => 'VARCHAR',
                'constraint' => 180,
                'null'       => true,
            ],
            'rubric_scale_2' => [
                'type'       => 'VARCHAR',
                'constraint' => 180,
                'null'       => true,
            ],
            'rubric_scale_3' => [
                'type'       => 'VARCHAR',
                'constraint' => 180,
                'null'       => true,
            ],
            'rubric_scale_4' => [
                'type'       => 'VARCHAR',
                'constraint' => 180,
                'null'       => true,
            ],
            'rubric_scale_5' => [
                'type'       => 'VARCHAR',
                'constraint' => 180,
                'null'       => true,
            ],
            'sort_order' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['period_id', 'code'], 'uq_criteria_period_code');
        $this->forge->addKey(['period_id', 'sort_order']);
        $this->forge->addForeignKey('period_id', 'selection_periods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('criteria', true, ['ENGINE' => 'InnoDB']);

        // 6. evaluations
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'period_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'evaluator_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['belum_mengisi', 'draft', 'selesai'],
                'default'    => 'belum_mengisi',
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'submitted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['period_id', 'evaluator_id'], 'uq_eval_period_evaluator');
        $this->forge->addForeignKey('period_id', 'selection_periods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('evaluator_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('evaluations', true, ['ENGINE' => 'InnoDB']);

        // 7. evaluation_scores
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'evaluation_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'candidate_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'criterion_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'score' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'default'    => '0.00',
            ],
            'note' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['evaluation_id', 'candidate_id', 'criterion_id'], 'uq_eval_cand_crit');
        $this->forge->addForeignKey('evaluation_id', 'evaluations', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('candidate_id', 'candidates', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('criterion_id', 'criteria', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('evaluation_scores', true, ['ENGINE' => 'InnoDB']);

        // 8. moora_results
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'period_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'evaluator_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'candidate_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'benefit_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,6',
                'default'    => '0.000000',
            ],
            'cost_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,6',
                'default'    => '0.000000',
            ],
            'optimization_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,6',
                'default'    => '0.000000',
            ],
            'rank_position' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 1,
            ],
            'calculated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['period_id', 'evaluator_id', 'candidate_id'], 'uq_moora_period_eval_cand');
        $this->forge->addKey(['period_id', 'evaluator_id', 'rank_position']);
        $this->forge->addForeignKey('period_id', 'selection_periods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('evaluator_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('candidate_id', 'candidates', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('moora_results', true, ['ENGINE' => 'InnoDB']);

        // 9. borda_results
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'period_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'candidate_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'total_borda_points' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,6',
                'default'    => '0.000000',
            ],
            'borda_weight_score' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,6',
                'default'    => '0.000000',
            ],
            'avg_moora_score' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,6',
                'default'    => '0.000000',
            ],
            'rank_details_json' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'final_rank' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 1,
            ],
            'decision_status' => [
                'type'       => 'ENUM',
                'constraint' => ['terpilih', 'cadangan', 'tidak_terpilih'],
                'default'    => 'cadangan',
            ],
            'calculated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['period_id', 'candidate_id'], 'uq_borda_period_cand');
        $this->forge->addKey(['period_id', 'final_rank']);
        $this->forge->addForeignKey('period_id', 'selection_periods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('candidate_id', 'candidates', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('borda_results', true, ['ENGINE' => 'InnoDB']);

        // 10. notifications
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'period_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'message' => [
                'type' => 'TEXT',
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['info', 'success', 'warning', 'consensus', 'decision'],
                'default'    => 'info',
            ],
            'action_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'is_read' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'is_read']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('period_id', 'selection_periods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notifications', true, ['ENGINE' => 'InnoDB']);

        // 11. activity_logs
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'period_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'action_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'subtitle' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'icon_color' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'blue',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['period_id', 'created_at']);
        $this->forge->addForeignKey('period_id', 'selection_periods', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('activity_logs', true, ['ENGINE' => 'InnoDB']);
    }

    public function down(): void
    {
        $this->forge->dropTable('activity_logs', true);
        $this->forge->dropTable('notifications', true);
        $this->forge->dropTable('borda_results', true);
        $this->forge->dropTable('moora_results', true);
        $this->forge->dropTable('evaluation_scores', true);
        $this->forge->dropTable('evaluations', true);
        $this->forge->dropTable('criteria', true);
        $this->forge->dropTable('candidates', true);
        $this->forge->dropTable('selection_periods', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('roles', true);
    }
}
