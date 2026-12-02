<?php

namespace App\Database\Seeds;

use App\Services\GdssMooraService;
use CodeIgniter\Database\Seeder;

class AlmaSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // Clean existing tables safely if re-seeding
        $this->db->disableForeignKeyChecks();
        foreach ([
            'activity_logs', 'notifications', 'borda_results', 'moora_results',
            'evaluation_scores', 'evaluations', 'criteria', 'candidates',
            'selection_periods', 'users', 'roles',
        ] as $tbl) {
            $this->db->table($tbl)->truncate();
        }
        $this->db->enableForeignKeyChecks();

        // 1. Seed Roles (3 Core GDSS Roles with tailored CRUD permissions)
        $roles = [
            [
                'id'                   => 1,
                'slug'                 => 'kepala_lab',
                'name'                 => 'Kepala Laboratorium',
                'description'          => 'Otoritas tertinggi laboratorium: mengelola kriteria & bobot, kandidat, menilai kandidat, menjalankan konsensus Borda, mempublikasikan SK keputusan, serta mengelola akun & periode.',
                'can_crud_criteria'    => 1,
                'can_edit_rubric'      => 1,
                'can_crud_candidates'  => 1,
                'can_run_consensus'    => 1,
                'can_publish_decision' => 1,
                'can_manage_settings'  => 1,
                'created_at'           => $now,
                'updated_at'           => $now,
            ],
            [
                'id'                   => 2,
                'slug'                 => 'dosen_pengampu',
                'name'                 => 'Dosen Pengampu Praktikum',
                'description'          => 'Penilai akademik praktikum: menyusun/memperbarui deskripsi & rubrik indikator kriteria akademik, meninjau profil kandidat, dan memberikan penilaian individual independen.',
                'can_crud_criteria'    => 0,
                'can_edit_rubric'      => 1,
                'can_crud_candidates'  => 0,
                'can_run_consensus'    => 0,
                'can_publish_decision' => 0,
                'can_manage_settings'  => 0,
                'created_at'           => $now,
                'updated_at'           => $now,
            ],
            [
                'id'                   => 3,
                'slug'                 => 'koordinator_aslab',
                'name'                 => 'Koordinator Asisten Laboratorium',
                'description'          => 'Pengelola operasional rekrutmen asisten: mengelola pendaftaran & CRUD data kandidat asisten, memverifikasi berkas, serta memberikan penilaian individual independen.',
                'can_crud_criteria'    => 0,
                'can_edit_rubric'      => 0,
                'can_crud_candidates'  => 1,
                'can_run_consensus'    => 0,
                'can_publish_decision' => 0,
                'can_manage_settings'  => 0,
                'created_at'           => $now,
                'updated_at'           => $now,
            ],
        ];
        $this->db->table('roles')->insertBatch($roles);

        // 2. Seed Users (3 Decision Makers matching UI screenshots)
        $passwordHash = password_hash('password123', PASSWORD_DEFAULT);
        $users = [
            [
                'id'            => 1,
                'role_id'       => 1,
                'username'      => 'kepalalab',
                'email'         => 'ahmad.rizki@alma.ac.id',
                'password_hash' => $passwordHash,
                'full_name'     => 'Dr. Ahmad Rizki, M.Kom.',
                'greeting_name' => 'Pak Ahmad',
                'nip_nim'       => '198204152008121002',
                'initials'      => 'AR',
                'avatar_color'  => 'blue',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 2,
                'role_id'       => 2,
                'username'      => 'dosen',
                'email'         => 'sinta.wulandari@alma.ac.id',
                'password_hash' => $passwordHash,
                'full_name'     => 'Sinta Wulandari, M.Kom.',
                'greeting_name' => 'Bu Sinta',
                'nip_nim'       => '198907212015042001',
                'initials'      => 'SW',
                'avatar_color'  => 'amber',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 3,
                'role_id'       => 3,
                'username'      => 'koordinator',
                'email'         => 'dimas.pratama@alma.ac.id',
                'password_hash' => $passwordHash,
                'full_name'     => 'Dimas Pratama, S.Kom.',
                'greeting_name' => 'Kak Dimas',
                'nip_nim'       => '2010511004',
                'initials'      => 'DP',
                'avatar_color'  => 'indigo',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // 3. Seed Active Selection Period
        $this->db->table('selection_periods')->insert([
            'id'              => 1,
            'name'            => 'Semester Ganjil 2025/2026',
            'academic_year'   => '2025/2026',
            'semester'        => 'Ganjil',
            'laboratory_name' => 'Laboratorium Sistem Informasi & Pemrograman',
            'quota'           => 4,
            'status'          => 'penilaian',
            'is_active'       => 1,
            'decision_number' => 'SK/LAB-SI/2025/014',
            'decision_notes'  => 'Penetapan asisten praktikum terpilih berdasarkan hasil agregasi GDSS MOORA dan Konsensus Borda Voting.',
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);

        // 4. Seed 8 Candidates (matching screenshots K001 - K008)
        $candidates = [
            [
                'id'                => 1,
                'period_id'         => 1,
                'code'              => 'K001',
                'nim'               => '2210511010',
                'full_name'         => 'Nadia Putri Rahma',
                'study_program'     => 'Teknik Informatika',
                'semester'          => 5,
                'ipk'               => 3.92,
                'email'             => 'nadia.rahma@student.ac.id',
                'phone'             => '081234567801',
                'preferred_courses' => 'Praktikum Sistem Informasi, Basis Data',
                'experience_notes'  => 'Nilai A pada Basis Data & Pemrograman Web, aktif di kelompok studi riset.',
                'status'            => 'aktif',
                'created_by'        => 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 2,
                'period_id'         => 1,
                'code'              => 'K002',
                'nim'               => '2210511011',
                'full_name'         => 'Muhammad Fajar',
                'study_program'     => 'Teknik Informatika',
                'semester'          => 5,
                'ipk'               => 3.86,
                'email'             => 'm.fajar@student.ac.id',
                'phone'             => '081234567802',
                'preferred_courses' => 'Praktikum Pemrograman Web, Algoritma',
                'experience_notes'  => 'Pengalaman tutor sebaya algoritma & penguasaan live-coding sangat kuat.',
                'status'            => 'aktif',
                'created_by'        => 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 3,
                'period_id'         => 1,
                'code'              => 'K003',
                'nim'               => '2210511012',
                'full_name'         => 'Alya Nur Safitri',
                'study_program'     => 'Teknik Informatika',
                'semester'          => 5,
                'ipk'               => 3.84,
                'email'             => 'alya.safitri@student.ac.id',
                'phone'             => '081234567803',
                'preferred_courses' => 'Praktikum Analisis Perancangan SI, SPK',
                'experience_notes'  => 'Penyampaian materi terstruktur dan komunikatif saat sesi microteaching.',
                'status'            => 'aktif',
                'created_by'        => 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 4,
                'period_id'         => 1,
                'code'              => 'K004',
                'nim'               => '2210511013',
                'full_name'         => 'Rizky Aditya',
                'study_program'     => 'Teknik Informatika',
                'semester'          => 5,
                'ipk'               => 3.79,
                'email'             => 'rizky.aditya@student.ac.id',
                'phone'             => '081234567804',
                'preferred_courses' => 'Praktikum Jaringan Komputer, Basis Data',
                'experience_notes'  => 'Disiplin tinggi dan teliti dalam troubleshooting perangkat laboratorium.',
                'status'            => 'aktif',
                'created_by'        => 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 5,
                'period_id'         => 1,
                'code'              => 'K005',
                'nim'               => '2210511014',
                'full_name'         => 'Dewi Anggraini',
                'study_program'     => 'Teknik Informatika',
                'semester'          => 5,
                'ipk'               => 3.76,
                'email'             => 'dewi.anggraini@student.ac.id',
                'phone'             => '081234567805',
                'preferred_courses' => 'Praktikum Pemrograman Berorientasi Objek',
                'experience_notes'  => 'Keterampilan praktikum sangat baik dan kooperatif dalam kerja tim.',
                'status'            => 'aktif',
                'created_by'        => 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 6,
                'period_id'         => 1,
                'code'              => 'K006',
                'nim'               => '2210511015',
                'full_name'         => 'Bagas Saputra',
                'study_program'     => 'Teknik Informatika',
                'semester'          => 5,
                'ipk'               => 3.71,
                'email'             => 'bagas.saputra@student.ac.id',
                'phone'             => '081234567806',
                'preferred_courses' => 'Praktikum Sistem Operasi, Jaringan',
                'experience_notes'  => 'Pemahaman konsep baik, aktif berdiskusi saat ujian praktik.',
                'status'            => 'aktif',
                'created_by'        => 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 7,
                'period_id'         => 1,
                'code'              => 'K007',
                'nim'               => '2210511016',
                'full_name'         => 'Intan Permatasari',
                'study_program'     => 'Teknik Informatika',
                'semester'          => 3,
                'ipk'               => 3.68,
                'email'             => 'intan.permatasari@student.ac.id',
                'phone'             => '081234567807',
                'preferred_courses' => 'Praktikum Algoritma & Struktur Data',
                'experience_notes'  => 'Akademik konsisten, masih perlu penguatan jam terbang mengajar di kelas besar.',
                'status'            => 'aktif',
                'created_by'        => 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 8,
                'period_id'         => 1,
                'code'              => 'K008',
                'nim'               => '2210511017',
                'full_name'         => 'Arif Maulana',
                'study_program'     => 'Teknik Informatika',
                'semester'          => 3,
                'ipk'               => 3.64,
                'email'             => 'arif.maulana@student.ac.id',
                'phone'             => '081234567808',
                'preferred_courses' => 'Praktikum Dasar Pemrograman',
                'experience_notes'  => 'Antusias belajar tinggi dan kolaboratif dalam tim.',
                'status'            => 'aktif',
                'created_by'        => 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
        ];
        $this->db->table('candidates')->insertBatch($candidates);

        // 5. Seed 6 Criteria (matching screenshot 4: C1..C6 totaling 100%)
        $criteria = [
            [
                'id'             => 1,
                'period_id'      => 1,
                'code'           => 'C1',
                'name'           => 'Nilai Akademik',
                'weight'         => 20.00,
                'attribute'      => 'benefit',
                'description'    => 'Capaian IPK kumulatif dan nilai mata kuliah praktikum terkait.',
                'rubric_scale_1' => 'IPK < 3.00 atau nilai mata kuliah praktikum C',
                'rubric_scale_2' => 'IPK 3.00 - 3.25 dengan nilai praktikum B-',
                'rubric_scale_3' => 'IPK 3.26 - 3.50 dengan nilai praktikum B/B+',
                'rubric_scale_4' => 'IPK 3.51 - 3.79 dengan nilai praktikum A-',
                'rubric_scale_5' => 'IPK >= 3.80 dengan nilai mata kuliah praktikum A',
                'sort_order'     => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 2,
                'period_id'      => 1,
                'code'           => 'C2',
                'name'           => 'Pemahaman Materi',
                'weight'         => 20.00,
                'attribute'      => 'benefit',
                'description'    => 'Penguasaan konsep teoretis dan logika penyelesaian studi kasus praktikum.',
                'rubric_scale_1' => 'Kurang memahami konsep dasar materi',
                'rubric_scale_2' => 'Memahami dasar namun kesulitan pada studi kasus',
                'rubric_scale_3' => 'Memahami konsep materi dengan cukup baik',
                'rubric_scale_4' => 'Menguasai materi dan mampu menjelaskan alasan teknis',
                'rubric_scale_5' => 'Penguasaan konsep sangat mendalam & sistematis',
                'sort_order'     => 2,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 3,
                'period_id'      => 1,
                'code'           => 'C3',
                'name'           => 'Keterampilan Praktikum',
                'weight'         => 25.00,
                'attribute'      => 'benefit',
                'description'    => 'Kemampuan demonstrasi teknis, live-coding, dan debugging saat ujian praktik.',
                'rubric_scale_1' => 'Tidak dapat menyelesaikan tugas praktik dasar',
                'rubric_scale_2' => 'Menyelesaikan sebagian kecil modul praktik',
                'rubric_scale_3' => 'Menyelesaikan tugas praktik standar dengan lancar',
                'rubric_scale_4' => 'Cepat, rapi, dan mampu melakukan debugging mandiri',
                'rubric_scale_5' => 'Sangat mahir, solusi efisien, dan siap membimbing praktikan',
                'sort_order'     => 3,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 4,
                'period_id'      => 1,
                'code'           => 'C4',
                'name'           => 'Kedisiplinan',
                'weight'         => 15.00,
                'attribute'      => 'benefit',
                'description'    => 'Ketepatan waktu kehadiran, komitmen jadwal jaga lab, dan kepatuhan SOP.',
                'rubric_scale_1' => 'Sering terlambat dan kurang berkomitmen',
                'rubric_scale_2' => 'Komitmen jadwal terbatas',
                'rubric_scale_3' => 'Hadir tepat waktu dan memenuhi SOP standar',
                'rubric_scale_4' => 'Disiplin tinggi dan responsif terhadap penugasan',
                'rubric_scale_5' => 'Sangat disiplin, proaktif, dan rekam jejak kehadiran sempurna',
                'sort_order'     => 4,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 5,
                'period_id'      => 1,
                'code'           => 'C5',
                'name'           => 'Komunikasi',
                'weight'         => 10.00,
                'attribute'      => 'benefit',
                'description'    => 'Kejelasan penyampaian materi microteaching dan kesabaran menjawab pertanyaan.',
                'rubric_scale_1' => 'Penyampaian sulit dipahami dan pasif',
                'rubric_scale_2' => 'Penyampaian kurang terstruktur',
                'rubric_scale_3' => 'Komunikasi cukup jelas dan sopan',
                'rubric_scale_4' => 'Komunikatif, runtut, dan interaktif',
                'rubric_scale_5' => 'Sangat artikulatif, empatik, dan mudah dipahami praktikan',
                'sort_order'     => 5,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 6,
                'period_id'      => 1,
                'code'           => 'C6',
                'name'           => 'Kerja Sama',
                'weight'         => 10.00,
                'attribute'      => 'benefit',
                'description'    => 'Kemampuan kolaborasi dalam tim asisten laboratorium dan koordinasi dengan dosen.',
                'rubric_scale_1' => 'Cenderung bekerja sendiri dan sulit berkoordinasi',
                'rubric_scale_2' => 'Kurang adaptif dalam diskusi kelompok',
                'rubric_scale_3' => 'Mampu bekerja sama secara wajar dalam tim',
                'rubric_scale_4' => 'Kooperatif dan aktif membantu rekan tim',
                'rubric_scale_5' => 'Sinergi tim sangat kuat dan mampu menjadi penggerak kolaborasi',
                'sort_order'     => 6,
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];
        $this->db->table('criteria')->insertBatch($criteria);

        // 6. Seed Evaluations: 2 completed (Kepala Lab & Dosen Pengampu), 1 waiting (Koordinator Aslab)
        // Matches Screenshot 1 & 2 ("2 dari 3 penilai", 67%, Koordinator belum mengisi)
        $eval1Time = date('Y-m-d 08:30:00');
        $eval2Time = date('Y-m-d 09:42:00');

        $this->db->table('evaluations')->insertBatch([
            [
                'id'           => 1,
                'period_id'    => 1,
                'evaluator_id' => 1, // Dr. Ahmad Rizki
                'status'       => 'selesai',
                'notes'        => 'Penilaian wawancara pimpinan lab dan evaluasi portofolio akademik telah selesai.',
                'submitted_at' => $eval1Time,
                'created_at'   => $eval1Time,
                'updated_at'   => $eval1Time,
            ],
            [
                'id'           => 2,
                'period_id'    => 1,
                'evaluator_id' => 2, // Sinta Wulandari
                'status'       => 'selesai',
                'notes'        => 'Penilaian microteaching dan penguasaan materi praktikum telah diverifikasi.',
                'submitted_at' => $eval2Time,
                'created_at'   => $eval2Time,
                'updated_at'   => $eval2Time,
            ],
            [
                'id'           => 3,
                'period_id'    => 1,
                'evaluator_id' => 3, // Dimas Pratama
                'status'       => 'belum_mengisi',
                'notes'        => null,
                'submitted_at' => null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ]);

        // Scores for Evaluator 1 (Kepala Lab - produces exact ranking order K001..K008 as in screenshots!)
        // [candidate_id => [C1, C2, C3, C4, C5, C6]]
        $scoresEval1 = [
            1 => [5, 5, 5, 5, 4, 5], // Nadia Putri Rahma (#1)
            2 => [5, 4, 5, 5, 4, 5], // Muhammad Fajar (#2)
            3 => [4, 5, 4, 5, 5, 4], // Alya Nur Safitri (#3)
            4 => [5, 4, 4, 5, 4, 4], // Rizky Aditya (#4)
            5 => [4, 4, 5, 4, 3, 4], // Dewi Anggraini (#5)
            6 => [3, 5, 4, 3, 5, 4], // Bagas Saputra (#6)
            7 => [4, 4, 3, 4, 4, 3], // Intan Permatasari (#7)
            8 => [3, 3, 4, 4, 3, 4], // Arif Maulana (#8)
        ];

        // Scores for Evaluator 2 (Dosen Pengampu - genuine independent perspective!)
        $scoresEval2 = [
            1 => [5, 5, 4, 5, 5, 4], // Nadia
            2 => [4, 5, 5, 4, 4, 5], // Fajar
            3 => [5, 5, 4, 4, 5, 5], // Alya
            4 => [4, 4, 4, 5, 4, 4], // Rizky
            5 => [4, 4, 5, 4, 4, 4], // Dewi
            6 => [4, 4, 4, 3, 4, 4], // Bagas
            7 => [4, 3, 3, 4, 4, 3], // Intan
            8 => [3, 3, 4, 3, 3, 4], // Arif
        ];

        $scoreBatch = [];
        foreach ($scoresEval1 as $candId => $vals) {
            foreach ($vals as $idx => $val) {
                $scoreBatch[] = [
                    'evaluation_id' => 1,
                    'candidate_id'  => $candId,
                    'criterion_id'  => $idx + 1,
                    'score'         => $val,
                    'created_at'    => $eval1Time,
                    'updated_at'    => $eval1Time,
                ];
            }
        }
        foreach ($scoresEval2 as $candId => $vals) {
            foreach ($vals as $idx => $val) {
                $scoreBatch[] = [
                    'evaluation_id' => 2,
                    'candidate_id'  => $candId,
                    'criterion_id'  => $idx + 1,
                    'score'         => $val,
                    'created_at'    => $eval2Time,
                    'updated_at'    => $eval2Time,
                ];
            }
        }
        $this->db->table('evaluation_scores')->insertBatch($scoreBatch);

        // Calculate and persist initial MOORA rankings for Evaluator 1 & 2
        $mooraService = new GdssMooraService();
        $mooraService->calculateIndividualMoora(1, 1, true);
        $mooraService->calculateIndividualMoora(1, 2, true);

        // 7. Seed Activity Logs (matching Screenshot 2 "Aktivitas Terbaru")
        $prepTime = date('Y-m-d 14:20:00', strtotime('-2 days'));
        $this->db->table('activity_logs')->insertBatch([
            [
                'period_id'   => 1,
                'user_id'     => 3,
                'action_type' => 'candidate_added',
                'title'       => '8 kandidat berhasil ditambahkan',
                'subtitle'    => 'Persiapan seleksi selesai · ' . date('d M Y, H.i', strtotime($prepTime)),
                'icon_color'  => 'blue',
                'created_at'  => $prepTime,
            ],
            [
                'period_id'   => 1,
                'user_id'     => 1,
                'action_type' => 'evaluation_submitted',
                'title'       => 'Penilaian individual telah dikirim',
                'subtitle'    => 'Dr. Ahmad Rizki, M.Kom. · Hari ini, 08.30',
                'icon_color'  => 'indigo',
                'created_at'  => $eval1Time,
            ],
            [
                'period_id'   => 1,
                'user_id'     => 2,
                'action_type' => 'evaluation_submitted',
                'title'       => 'Penilaian individual telah dikirim',
                'subtitle'    => 'Sinta Wulandari, M.Kom. · Hari ini, 09.42',
                'icon_color'  => 'emerald',
                'created_at'  => $eval2Time,
            ],
        ]);

        // 8. Seed Initial Notifications for each user
        $this->db->table('notifications')->insertBatch([
            [
                'user_id'    => 1,
                'period_id'  => 1,
                'title'      => 'Penilaian Dosen Pengampu Selesai',
                'message'    => 'Sinta Wulandari, M.Kom. telah mengirimkan penilaian individual untuk 8 kandidat. Menunggu 1 penilai lagi untuk Konsensus Borda.',
                'type'       => 'success',
                'action_url' => 'konsensus-borda',
                'is_read'    => 0,
                'created_at' => $eval2Time,
            ],
            [
                'user_id'    => 1,
                'period_id'  => 1,
                'title'      => '8 Kandidat Siap Dinilai',
                'message'    => 'Koordinator Asisten telah memverifikasi 8 kandidat aktif pada periode Semester Ganjil 2025/2026.',
                'type'       => 'info',
                'action_url' => 'kandidat',
                'is_read'    => 1,
                'created_at' => $prepTime,
            ],
            [
                'user_id'    => 2,
                'period_id'  => 1,
                'title'      => 'Penilaian Anda Tersimpan',
                'message'    => 'Peringkat MOORA individual Anda telah dihitung otomatis. Menunggu Koordinator Asisten menyelesaikan penilaian.',
                'type'       => 'success',
                'action_url' => 'peringkat-moora',
                'is_read'    => 0,
                'created_at' => $eval2Time,
            ],
            [
                'user_id'    => 3,
                'period_id'  => 1,
                'title'      => 'Menunggu Penilaian Individual Anda',
                'message'    => 'Kepala Laboratorium dan Dosen Pengampu telah menyelesaikan penilaian. Segera lengkapi penilaian Anda agar Konsensus Borda dapat dijalankan.',
                'type'       => 'warning',
                'action_url' => 'penilaian-individual',
                'is_read'    => 0,
                'created_at' => $eval2Time,
            ],
        ]);
    }
}
