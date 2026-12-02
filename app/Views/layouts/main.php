<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Dashboard') ?> — ALMA GDSS</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/alma-logo-v3b.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/alma.css') ?>">
</head>
<body>
<?php
$user         = $currentUser ?? [];
$period       = $activePeriod ?? [];
$avatarClass  = 'avatar-' . esc($user['avatar_color'] ?? 'blue');
$menu         = $activeMenu ?? 'dashboard';
$flashSuccess = session()->getFlashdata('success');
$flashError   = session()->getFlashdata('error');
?>

<!-- Floating Toast Notifications -->
<?php if ($flashSuccess || $flashError): ?>
<div class="alma-toast-wrap">
    <?php if ($flashSuccess): ?>
    <div class="alma-toast toast-success">
        <div style="color:#10B981;margin-top:2px;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        </div>
        <div style="flex:1;">
            <div style="font-weight:700;font-size:13px;color:#0F172A;">Berhasil</div>
            <div style="font-size:12.5px;color:#475569;"><?= esc($flashSuccess) ?></div>
        </div>
        <button type="button" class="toast-close-btn" onclick="this.closest('.alma-toast').remove()" aria-label="Tutup">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    <?php endif; ?>
    <?php if ($flashError): ?>
    <div class="alma-toast toast-error">
        <div style="color:#EF4444;margin-top:2px;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/></svg>
        </div>
        <div style="flex:1;">
            <div style="font-weight:700;font-size:13px;color:#0F172A;">Perhatian</div>
            <div style="font-size:12.5px;color:#475569;"><?= esc($flashError) ?></div>
        </div>
        <button type="button" class="toast-close-btn" onclick="this.closest('.alma-toast').remove()" aria-label="Tutup">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="alma-shell">
    <!-- Left Sidebar -->
    <aside class="alma-sidebar" id="almaSidebar">
        <a href="<?= base_url('/') ?>" class="sidebar-brand">
            <img src="<?= base_url('assets/img/alma-logo-v3b.svg') ?>" alt="Logo ALMA" class="brand-logo-img">
            <div>
                <div class="brand-title">ALMA<span class="brand-dot-circle"></span></div>
                <div class="brand-subtitle">Pemilihan Asisten Laboratorium</div>
            </div>
        </a>

        <div class="sidebar-section-label">WORKSPACE</div>

        <nav class="sidebar-nav">
            <a href="<?= base_url('dashboard') ?>" class="nav-item <?= $menu === 'dashboard' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </span>
            </a>

            <a href="<?= base_url('kandidat') ?>" class="nav-item <?= $menu === 'kandidat' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                    <span>Data Kandidat</span>
                </span>
            </a>

            <a href="<?= base_url('kriteria') ?>" class="nav-item <?= $menu === 'kriteria' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                    <span>Kriteria Penilaian</span>
                </span>
            </a>

            <a href="<?= base_url('penilaian-individual') ?>" class="nav-item <?= $menu === 'penilaian' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.828 2.828 0 114 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
                    <span>Penilaian Individual</span>
                </span>
                <?php if (! empty($myEvalPending)): ?>
                    <span class="nav-attention-dot" title="Penilaian individual Anda belum dikirim"></span>
                <?php endif; ?>
            </a>

            <a href="<?= base_url('peringkat-moora') ?>" class="nav-item <?= $menu === 'moora' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 20V10M12 20V4M6 20v-6"/></svg>
                    <span>Peringkat MOORA</span>
                </span>
            </a>

            <a href="<?= base_url('konsensus-borda') ?>" class="nav-item <?= $menu === 'borda' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                    <span>Konsensus Borda</span>
                </span>
            </a>

            <a href="<?= base_url('hasil-keputusan') ?>" class="nav-item <?= $menu === 'keputusan' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path stroke-linecap="round" stroke-linejoin="round" d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                    <span>Hasil Keputusan</span>
                </span>
            </a>

            <a href="<?= base_url('laporan') ?>" class="nav-item <?= $menu === 'laporan' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>Laporan</span>
                </span>
            </a>

            <a href="<?= base_url('pengaturan') ?>" class="nav-item <?= $menu === 'pengaturan' ? 'active' : '' ?>">
                <span class="nav-item-left">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                    <span>Pengaturan</span>
                </span>
            </a>
        </nav>

        <div class="sidebar-promo-card">
            <div class="sidebar-promo-icon">
                <img src="<?= base_url('assets/img/alma-logo-v3b.svg') ?>" alt="ALMA" style="width:24px;height:24px;border-radius:6px;display:block;">
            </div>
            <div class="sidebar-promo-title">Keputusan lebih objektif.</div>
            <div class="sidebar-promo-desc">Kolaborasi untuk asisten laboratorium terbaik.</div>
            <span class="sidebar-promo-pill">MOORA + Borda Voting</span>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="alma-main">
        <!-- Top Navigation Bar -->
        <header class="alma-topbar">
            <div class="topbar-left">
                <button type="button" class="mobile-menu-btn" id="mobileSidebarBtn" aria-label="Buka Menu">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <span class="breadcrumb-muted">Workspace</span>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current"><?= esc($breadcrumb ?? $pageTitle ?? 'Dashboard') ?></span>
            </div>

            <div class="topbar-right">
                <!-- Period Selector Dropdown -->
                <div class="dropdown-wrap">
                    <button type="button" class="period-pill-btn" data-dropdown-toggle="periodDropdown">
                        <span class="period-dot"></span>
                        <span class="period-pill-label"><?= esc($period['name'] ?? 'Semester Ganjil 2025/2026') ?></span>
                        <?php if (count($allPeriods ?? []) > 1): ?>
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-menu" id="periodDropdown" style="min-width:260px;">
                        <div class="dropdown-header">
                            <span class="dropdown-header-title">Periode Seleksi</span>
                            <span class="badge badge-indigo">GDSS</span>
                        </div>
                        <?php foreach (($allPeriods ?? []) as $p): ?>
                            <form action="<?= base_url('switch-period') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="period_id" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="dropdown-link" style="justify-content:space-between;">
                                    <span>
                                        <strong style="display:block;color:#0F172A;font-size:12.5px;"><?= esc($p['name']) ?></strong>
                                        <small style="color:#94A3B8;">Kuota: <?= (int) $p['quota'] ?> asisten · <?= ucfirst(esc($p['status'])) ?></small>
                                    </span>
                                    <?php if ((int) ($period['id'] ?? 0) === (int) $p['id']): ?>
                                        <span class="badge badge-emerald">Aktif</span>
                                    <?php endif; ?>
                                </button>
                            </form>
                        <?php endforeach; ?>
                        <?php if (alma_can('can_manage_settings')): ?>
                            <div style="border-top:1px solid #F1F5F9;">
                                <a href="<?= base_url('pengaturan') ?>" class="dropdown-link" style="font-size:12px;color:var(--primary);">+ Kelola Periode Seleksi</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Notification Bell Popup -->
                <div class="dropdown-wrap">
                    <button type="button" class="icon-bell-btn" data-dropdown-toggle="notifDropdown" aria-label="Notifikasi">
                        <svg width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.73 21a2 2 0 01-3.46 0"/>
                        </svg>
                        <?php if (($unreadCount ?? 0) > 0): ?>
                            <span class="bell-badge"><?= (int) $unreadCount ?></span>
                        <?php endif; ?>
                    </button>

                    <div class="dropdown-menu notif-dropdown" id="notifDropdown">
                        <div class="dropdown-header">
                            <div>
                                <span class="dropdown-header-title">Notifikasi</span>
                                <?php if (($unreadCount ?? 0) > 0): ?>
                                    <span class="badge badge-indigo" style="margin-left:6px;"><?= (int) $unreadCount ?> baru</span>
                                <?php endif; ?>
                            </div>
                            <?php if (($unreadCount ?? 0) > 0): ?>
                                <form action="<?= base_url('notifications/read-all') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button type="submit" style="border:none;background:none;color:var(--primary);font-size:12px;font-weight:600;cursor:pointer;">Tandai dibaca</button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="notif-list">
                            <?php if (empty($notifications)): ?>
                                <div style="padding:28px 18px;text-align:center;color:#94A3B8;font-size:12.5px;">
                                    Belum ada notifikasi terbaru.
                                </div>
                            <?php else: ?>
                                <?php foreach ($notifications as $n): ?>
                                    <?php
                                    $nBg = match ($n['type']) {
                                        'success', 'decision' => 'background:#ECFDF5;color:#059669;',
                                        'warning'             => 'background:#FFFBEB;color:#D97706;',
                                        'consensus'           => 'background:#EEF2FF;color:#3445DB;',
                                        default               => 'background:#F1F5F9;color:#475569;',
                                    };
                                    ?>
                                    <form action="<?= base_url('notifications/read/' . (int) $n['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="notif-item <?= (int) $n['is_read'] === 0 ? 'unread' : '' ?>">
                                            <div class="notif-dot-icon" style="<?= $nBg ?>">
                                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </div>
                                            <div style="flex:1;min-width:0;">
                                                <div class="notif-title">
                                                    <?= esc($n['title']) ?>
                                                    <?php if ((int) $n['is_read'] === 0): ?>
                                                        <span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--primary);margin-left:4px;"></span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="notif-msg"><?= esc($n['message']) ?></div>
                                                <div class="notif-time"><?= esc(indo_time_ago($n['created_at'])) ?></div>
                                            </div>
                                        </button>
                                    </form>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- User Profile Dropdown -->
                <div class="dropdown-wrap">
                    <button type="button" class="profile-trigger" data-dropdown-toggle="profileDropdown" aria-label="Menu Profil">
                        <span class="avatar-circle <?= $avatarClass ?>"><?= esc($user['initials'] ?? 'U') ?></span>
                        <span class="profile-meta-text">
                            <span class="profile-meta-name" style="display:block;"><?= esc($user['full_name'] ?? 'Pengguna') ?></span>
                            <span class="profile-meta-role" style="display:block;"><?= esc($user['role_name'] ?? '') ?></span>
                        </span>
                        <svg class="profile-chevron" width="14" height="14" fill="none" stroke="#94A3B8" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>

                    <div class="dropdown-menu" id="profileDropdown">
                        <div style="padding:14px 16px;border-bottom:1px solid var(--border-light);">
                            <div style="font-weight:700;font-size:13px;color:#0F172A;"><?= esc($user['full_name'] ?? '') ?></div>
                            <div style="font-size:11.5px;color:#64748B;"><?= esc($user['email'] ?? '') ?></div>
                            <span class="badge badge-indigo" style="margin-top:6px;"><?= esc($user['role_name'] ?? '') ?></span>
                        </div>
                        <a href="<?= base_url('penilaian-individual') ?>" class="dropdown-link">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.828 2.828 0 114 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
                            <span>Penilaian Saya</span>
                        </a>
                        <a href="<?= base_url('pengaturan') ?>" class="dropdown-link">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.364-7.364l-1.414 1.414M8.05 15.95l-1.414 1.414m0-11.314l1.414 1.414m7.9 7.9l1.414 1.414"/></svg>
                            <span>Pengaturan Profil & Akun</span>
                        </a>
                        <div style="border-top:1px solid #F1F5F9;">
                            <form action="<?= base_url('logout') ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="dropdown-link danger">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                                    <span>Keluar dari Sesi</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic View Section -->
        <main class="alma-content">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="alma-footer">
            <div><strong>ALMA</strong> &nbsp;·&nbsp; Keputusan objektif, kolaborasi bermakna.</div>
            <div><?= esc($period['laboratory_name'] ?? 'Laboratorium Sistem Informasi') ?> &nbsp;·&nbsp; GDSS MOORA + Borda v1.0</div>
        </footer>
    </div>
</div>

<script src="<?= base_url('assets/js/alma.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
