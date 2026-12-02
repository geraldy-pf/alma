<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');
$routes->post('logout', 'AuthController::logout');

// Root (parent domain '/') and '/dashboard' both serve the exact same Dashboard page
$routes->setDefaultController('DashboardController');
$routes->setDefaultMethod('index');
$routes->get('/', 'DashboardController::index', ['filter' => 'auth']);
$routes->get('dashboard', 'DashboardController::index', ['filter' => 'auth']);

// Authenticated Workspace Routes
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->post('switch-period', 'DashboardController::switchPeriod');

    // Notifications
    $routes->post('notifications/read-all', 'DashboardController::markAllNotificationsRead');
    $routes->post('notifications/read/(:num)', 'DashboardController::markNotificationRead/$1');

    // Data Kandidat
    $routes->get('kandidat', 'CandidateController::index');
    $routes->post('kandidat/store', 'CandidateController::store', ['filter' => 'role:can_crud_candidates']);
    $routes->post('kandidat/update/(:num)', 'CandidateController::update/$1', ['filter' => 'role:can_crud_candidates']);
    $routes->post('kandidat/delete/(:num)', 'CandidateController::delete/$1', ['filter' => 'role:can_crud_candidates']);

    // Kriteria Penilaian
    $routes->get('kriteria', 'CriteriaController::index');
    $routes->post('kriteria/store', 'CriteriaController::store', ['filter' => 'role:can_crud_criteria']);
    $routes->post('kriteria/update/(:num)', 'CriteriaController::update/$1', ['filter' => 'role:can_crud_criteria,can_edit_rubric']);
    $routes->post('kriteria/delete/(:num)', 'CriteriaController::delete/$1', ['filter' => 'role:can_crud_criteria']);

    // Penilaian Individual (All 3 Roles can evaluate independently)
    $routes->get('penilaian-individual', 'EvaluationController::index');
    $routes->post('penilaian-individual/save', 'EvaluationController::save');
    $routes->post('penilaian-individual/save-single', 'EvaluationController::saveSingle');
    $routes->post('penilaian-individual/reopen', 'EvaluationController::reopen');

    // Peringkat MOORA
    $routes->get('peringkat-moora', 'MooraController::index');

    // Konsensus Borda
    $routes->get('konsensus-borda', 'ConsensusController::index');
    $routes->post('konsensus-borda/run', 'ConsensusController::run', ['filter' => 'role:can_run_consensus']);

    // Hasil Keputusan
    $routes->get('hasil-keputusan', 'DecisionController::index');
    $routes->post('hasil-keputusan/publish', 'DecisionController::publish', ['filter' => 'role:can_publish_decision']);
    $routes->post('hasil-keputusan/unpublish', 'DecisionController::unpublish', ['filter' => 'role:can_publish_decision']);

    // Laporan & Cetak
    $routes->get('laporan', 'ReportController::index');
    $routes->get('laporan/cetak', 'ReportController::print');
    $routes->get('laporan/export-csv', 'ReportController::exportCsv');

    // Pengaturan & Manajemen Akun / Periode
    $routes->get('pengaturan', 'SettingsController::index');
    $routes->post('pengaturan/profile', 'SettingsController::updateProfile');
    $routes->post('pengaturan/password', 'SettingsController::updatePassword');
    $routes->post('pengaturan/period/store', 'SettingsController::storePeriod', ['filter' => 'role:can_manage_settings']);
    $routes->post('pengaturan/period/update/(:num)', 'SettingsController::updatePeriod/$1', ['filter' => 'role:can_manage_settings']);
    $routes->post('pengaturan/period/activate/(:num)', 'SettingsController::activatePeriod/$1', ['filter' => 'role:can_manage_settings']);
    $routes->post('pengaturan/users/store', 'SettingsController::storeUser', ['filter' => 'role:can_manage_settings']);
    $routes->post('pengaturan/users/update/(:num)', 'SettingsController::updateUser/$1', ['filter' => 'role:can_manage_settings']);
    $routes->post('pengaturan/unlock-eval/(:num)', 'SettingsController::unlockEvaluation/$1', ['filter' => 'role:can_manage_settings']);
    $routes->post('pengaturan/reset-demo', 'SettingsController::resetDemo', ['filter' => 'role:can_manage_settings']);
});
