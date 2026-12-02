<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$greeting = $currentUser['greeting_name'] ?? $currentUser['full_name'] ?? 'Rekan';
$circumference = 2 * M_PI * 40; // r = 40 -> ~251.33
$dashOffset    = $circumference - (($pctDone / 100) * $circumference);
?>

<!-- Page Header -->
<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang kembali, <?= esc($greeting) ?>. Mari wujudkan keputusan yang lebih baik.</p>
    </div>
    <div class="date-pill">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span><?= esc(indo_date()) ?></span>
    </div>
</div>

<!-- Hero Banner Card -->
<section class="hero-banner">
    <div style="z-index:2;">
        <div class="hero-eyebrow">
            <span style="width:6px;height:6px;border-radius:50%;background:var(--primary);display:inline-block;"></span>
            <span><?= ($activePeriod['status'] ?? '') === 'dipublikasikan' ? 'KEPUTUSAN TELAH DITERBITKAN' : 'SELEKSI SEDANG BERLANGSUNG' ?></span>
        </div>
        <h2 class="hero-title">Asisten terbaik, dari keputusan bersama.</h2>
        <p class="hero-desc">
            Pantau penilaian, bandingkan peringkat, dan capai konsensus yang objektif untuk laboratorium Anda.
        </p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="<?= base_url('penilaian-individual') ?>" class="btn btn-primary">
                <span><?= ($myEvalStatus ?? '') === 'selesai' ? 'Lihat penilaian saya' : 'Mulai penilaian saya' ?></span>
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
            <?php if (($activePeriod['status'] ?? '') === 'dipublikasikan'): ?>
                <a href="<?= base_url('hasil-keputusan') ?>" class="btn btn-outline">Lihat Hasil Keputusan</a>
            <?php elseif ($doneDms === $totalDms && $totalDms > 0): ?>
                <a href="<?= base_url('konsensus-borda') ?>" class="btn btn-soft">Buka Konsensus Borda</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Orbital Collaboration Illustration -->
    <div class="hero-orbit-wrap">
        <div class="orbit-ring-outer"></div>
        <div class="orbit-ring-inner"></div>
        <div class="orbit-center-box" style="padding:6px;">
            <img src="<?= base_url('assets/img/alma-logo-v3b.svg') ?>" alt="Logo ALMA" style="width:100%;height:100%;display:block;border-radius:11px;">
        </div>

        <?php
        $positions = ['orbit-node-top', 'orbit-node-left', 'orbit-node-right'];
        foreach (array_slice($dms, 0, 3) as $idx => $dm):
            $posClass = $positions[$idx] ?? 'orbit-node-top';
        ?>
            <div class="orbit-node <?= $posClass ?>" title="<?= esc($dm['full_name'] . ' (' . $dm['role_name'] . ')') ?>">
                <?= esc($dm['initials']) ?>
                <?php if ($dm['eval_status'] === 'selesai'): ?>
                    <span class="orbit-check">
                        <svg width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="orbit-caption-pill">
            <svg width="13" height="13" fill="none" stroke="var(--primary)" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            <span>Kolaboratif & transparan</span>
        </div>
    </div>
</section>

<!-- 4 KPI Cards -->
<section class="kpi-grid">
    <!-- Card 1: Total Kandidat -->
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total Kandidat</span>
            <span class="kpi-icon-box" style="background:#EEF2FF;color:var(--primary);">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            </span>
        </div>
        <div>
            <span class="kpi-main-val"><?= (int) $activeCandidates ?></span>
            <span class="kpi-unit">calon asisten</span>
        </div>
        <div class="kpi-foot">
            <span style="width:6px;height:6px;border-radius:50%;background:var(--primary);display:inline-block;"></span>
            <span><?= $activeCandidates === $totalCandidates ? 'Seluruh kandidat aktif' : "{$activeCandidates} aktif dari {$totalCandidates} terdaftar" ?></span>
        </div>
    </div>

    <!-- Card 2: Penilaian Selesai -->
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Penilaian Selesai</span>
            <span class="kpi-icon-box" style="background:#ECFDF5;color:#059669;">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.828 2.828 0 114 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
            </span>
        </div>
        <div>
            <span class="kpi-main-val"><?= (int) $doneDms ?></span>
            <span class="kpi-unit">dari <?= (int) $totalDms ?> penilai</span>
        </div>
        <div class="kpi-foot">
            <span style="width:26px;height:4px;border-radius:99px;background:#E2E8F0;overflow:hidden;display:inline-block;">
                <span style="display:block;height:100%;width:<?= $pctDone ?>%;background:var(--primary);"></span>
            </span>
            <span><?= $waitDms === 0 ? 'Seluruh penilaian lengkap' : "{$waitDms} penilaian menunggu" ?></span>
        </div>
    </div>

    <!-- Card 3: Status Konsensus -->
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Status Konsensus</span>
            <span class="kpi-icon-box" style="background:#FFF7ED;color:#EA580C;">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
            </span>
        </div>
        <div class="kpi-main-text"><?= esc($consensusLabel) ?></div>
        <div class="kpi-foot">
            <span style="width:6px;height:6px;border-radius:50%;background:<?= $doneDms === $totalDms ? '#10B981' : '#F97316' ?>;display:inline-block;"></span>
            <span><?= esc($consensusSub) ?></span>
        </div>
    </div>

    <!-- Card 4: Tahap Seleksi -->
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Tahap Seleksi</span>
            <span class="kpi-icon-box" style="background:#F5F3FF;color:#7C3AED;">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 20V10M12 20V4M6 20v-6"/></svg>
            </span>
        </div>
        <div class="kpi-main-text"><?= esc($stageLabel) ?></div>
        <div class="kpi-foot">
            <span style="width:6px;height:6px;border-radius:50%;background:#7C3AED;display:inline-block;"></span>
            <span>Tahap <?= (int) $stageNumber ?> dari 4</span>
        </div>
    </div>
</section>

<!-- Middle Grid: Progres Penilaian + Alur Seleksi -->
<section class="dash-grid">
    <!-- Progres Penilaian -->
    <div class="card card-pad">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
            <div>
                <h3 class="card-title">Progres Penilaian</h3>
                <p class="card-desc">Status penilaian dari ketiga pengambil keputusan.</p>
            </div>
            <span class="badge badge-indigo"><?= (int) $doneDms ?> dari <?= (int) $totalDms ?> selesai</span>
        </div>

        <div class="progress-summary-box">
            <div class="donut-svg-wrap">
                <svg width="104" height="104" viewBox="0 0 104 104" style="transform:rotate(-90deg);">
                    <circle cx="52" cy="52" r="40" fill="none" stroke="#EEF2F8" stroke-width="9"/>
                    <circle cx="52" cy="52" r="40" fill="none" stroke="#3445DB" stroke-width="9"
                        stroke-linecap="round"
                        stroke-dasharray="<?= round($circumference, 2) ?>"
                        stroke-dashoffset="<?= round($dashOffset, 2) ?>"/>
                </svg>
                <div class="donut-center-label">
                    <span class="donut-pct"><?= (int) $pctDone ?>%</span>
                    <span class="donut-sub">Terselesaikan</span>
                </div>
            </div>
            <div>
                <div style="font-size:15px;font-weight:700;color:#0F172A;margin-bottom:4px;">
                    <?= $waitDms === 0 ? 'Seluruh penilai telah selesai!' : 'Sedikit lagi menuju konsensus' ?>
                </div>
                <div style="font-size:12.5px;color:#64748B;line-height:1.5;margin-bottom:6px;">
                    <?= (int) $doneDms ?> pengambil keputusan telah menyelesaikan penilaian individual.
                </div>
                <div style="font-size:12px;font-weight:600;color:<?= $waitDms === 0 ? '#059669' : '#D97706' ?>;display:inline-flex;align-items:center;gap:6px;">
                    <span class="status-dot" style="background:<?= $waitDms === 0 ? '#059669' : '#D97706' ?>;"></span>
                    <span><?= $waitDms === 0 ? 'Konsensus Borda siap dijalankan' : "{$waitDms} penilaian masih menunggu" ?></span>
                </div>
            </div>
        </div>

        <div style="margin-top:8px;">
            <?php foreach ($dms as $dm): ?>
                <div class="dm-row">
                    <div class="dm-info">
                        <span class="avatar-circle avatar-<?= esc($dm['avatar_color'] ?: 'blue') ?>"><?= esc($dm['initials']) ?></span>
                        <div>
                            <div style="font-size:13.5px;font-weight:700;color:#0F172A;">
                                <?= esc($dm['full_name']) ?>
                                <?php if ((int) $dm['id'] === (int) ($currentUser['id'] ?? 0)): ?>
                                    <span class="badge badge-slate" style="font-size:10px;padding:2px 7px;margin-left:4px;">Anda</span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size:12px;color:#64748B;"><?= esc($dm['role_name']) ?></div>
                        </div>
                    </div>
                    <div>
                        <?php if ($dm['eval_status'] === 'selesai'): ?>
                            <span class="badge badge-emerald">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>Selesai</span>
                            </span>
                        <?php elseif ($dm['eval_status'] === 'draft'): ?>
                            <span class="badge badge-indigo">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.828 2.828 0 114 4L7.5 20.5 2 22l1.5-5.5L17 3z"/></svg>
                                <span>Draft tersimpan</span>
                            </span>
                        <?php else: ?>
                            <span class="badge badge-amber">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>Belum mengisi</span>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="info-banner" style="margin-top:14px;">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
            <span>Konsensus Borda dapat dimulai setelah ketiga pengambil keputusan menyelesaikan penilaian individual.</span>
        </div>
    </div>

    <!-- Alur Seleksi -->
    <div class="card card-pad" style="display:flex;flex-direction:column;justify-content:space-between;">
        <div>
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <h3 class="card-title">Alur Seleksi</h3>
                    <p class="card-desc">Setiap tahap, satu keputusan terbaik.</p>
                </div>
                <span style="color:#94A3B8;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                </span>
            </div>

            <?php
            $steps = [
                1 => ['title' => 'Persiapan data', 'desc' => 'Kandidat dan kriteria telah ditetapkan'],
                2 => ['title' => 'Penilaian individual', 'desc' => 'Pengisian nilai oleh ' . $totalDms . ' pengambil keputusan'],
                3 => ['title' => 'Konsensus Borda', 'desc' => 'Agregasi peringkat dari metode MOORA'],
                4 => ['title' => 'Publikasi keputusan', 'desc' => 'Penetapan hasil seleksi bersama'],
            ];
            ?>
            <div class="stepper-list">
                <?php foreach ($steps as $num => $st): ?>
                    <?php
                    $isDone   = $num < $stageNumber || (($activePeriod['status'] ?? '') === 'dipublikasikan');
                    $isActive = ! $isDone && $num === $stageNumber;
                    $cClass   = $isDone ? 'step-done' : ($isActive ? 'step-active' : 'step-wait');
                    ?>
                    <div class="step-item">
                        <div class="step-circle <?= $cClass ?>">
                            <?php if ($isDone): ?>
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            <?php else: ?>
                                <?= $num ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div style="font-size:13.5px;font-weight:700;color:<?= ($isDone || $isActive) ? '#0F172A' : '#94A3B8' ?>;">
                                <?= esc($st['title']) ?>
                                <?php if ($isActive): ?>
                                    <span class="badge badge-indigo" style="font-size:10px;padding:2px 7px;margin-left:4px;">Saat ini</span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size:12px;color:#94A3B8;"><?= esc($st['desc']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="border-top:1px solid var(--border-light);padding-top:16px;">
            <div class="page-eyebrow">LANGKAH SELANJUTNYA</div>
            <?php if (($activePeriod['status'] ?? '') === 'dipublikasikan'): ?>
                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Keputusan akhir telah terbit</div>
                <p style="font-size:12.5px;color:#64748B;margin:0 0 12px;">Unduh atau cetak laporan resmi hasil seleksi asisten laboratorium.</p>
                <a href="<?= base_url('laporan') ?>" class="btn btn-outline" style="width:100%;justify-content:space-between;">
                    <span>Buka laporan seleksi</span>
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            <?php elseif ($waitDms > 0): ?>
                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Menunggu penilaian terakhir</div>
                <p style="font-size:12.5px;color:#64748B;margin:0 0 12px;">
                    <?= esc(implode(', ', $waitingNames)) ?> belum mengirimkan penilaiannya.
                </p>
                <a href="<?= ($myEvalStatus ?? '') !== 'selesai' ? base_url('penilaian-individual') : base_url('konsensus-borda') ?>" class="btn btn-outline" style="width:100%;justify-content:space-between;">
                    <span><?= ($myEvalStatus ?? '') !== 'selesai' ? 'Lengkapi penilaian Anda' : 'Lihat status konsensus' ?></span>
                    <svg width="15" height="15" fill="none" stroke="var(--primary)" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            <?php elseif (($activePeriod['status'] ?? '') !== 'konsensus'): ?>
                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Siap menjalankan Konsensus Borda</div>
                <p style="font-size:12.5px;color:#64748B;margin:0 0 12px;">Ketiga penilai telah menyelesaikan penilaian individual.</p>
                <a href="<?= base_url('konsensus-borda') ?>" class="btn btn-primary" style="width:100%;justify-content:space-between;">
                    <span>Jalankan Konsensus Borda</span>
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            <?php else: ?>
                <div style="font-weight:700;font-size:14px;margin-bottom:4px;">Menunggu publikasi keputusan</div>
                <p style="font-size:12.5px;color:#64748B;margin:0 0 12px;">Konsensus Borda selesai dihitung dan siap diterbitkan oleh Kepala Laboratorium.</p>
                <a href="<?= base_url('hasil-keputusan') ?>" class="btn btn-primary" style="width:100%;justify-content:space-between;">
                    <span>Buka Hasil Keputusan</span>
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Bottom Grid: Pratinjau Peringkat MOORA + Aktivitas Terbaru -->
<section class="dash-grid" style="margin-bottom:0;">
    <!-- Pratinjau Peringkat MOORA -->
    <div class="card">
        <div class="card-header-between">
            <div>
                <h3 class="card-title">Pratinjau Peringkat MOORA</h3>
                <p class="card-desc">Berdasarkan penilaian individual Anda.</p>
            </div>
            <a href="<?= base_url('peringkat-moora') ?>" style="font-size:12.5px;font-weight:600;color:var(--primary);display:inline-flex;align-items:center;gap:4px;">
                <span>Lihat semua</span>
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>

        <?php if (empty($top3Moora)): ?>
            <div style="padding:36px 24px;text-align:center;">
                <div style="font-weight:700;font-size:14.5px;color:#0F172A;margin-bottom:6px;">Belum ada peringkat MOORA Anda</div>
                <p style="font-size:13px;color:#64748B;margin:0 0 16px;">Isi nilai kandidat pada menu Penilaian Individual untuk menghasilkan peringkat optimasi MOORA secara otomatis.</p>
                <a href="<?= base_url('penilaian-individual') ?>" class="btn btn-primary btn-sm">
                    <span>Isi Penilaian Sekarang</span>
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="alma-table">
                    <thead>
                        <tr>
                            <th style="width:90px;">Peringkat</th>
                            <th>Nama Kandidat</th>
                            <th style="text-align:right;">Nilai Optimasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top3Moora as $row): ?>
                            <?php
                            $r = (int) $row['rank_position'];
                            $rClass = $r === 1 ? 'rank-1' : ($r === 2 ? 'rank-2' : 'rank-3');
                            ?>
                            <tr>
                                <td><span class="rank-box <?= $rClass ?>"><?= str_pad((string) $r, 2, '0', STR_PAD_LEFT) ?></span></td>
                                <td>
                                    <div style="font-weight:700;color:#0F172A;"><?= esc($row['full_name']) ?></div>
                                    <div style="font-size:11.5px;color:#94A3B8;"><?= esc($row['code']) ?> · <?= esc($row['study_program']) ?></div>
                                </td>
                                <td style="text-align:right;font-weight:700;font-variant-numeric:tabular-nums;">
                                    <?= format_decimal_id($row['optimization_value'], 4) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="card card-pad">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
            <div>
                <h3 class="card-title">Aktivitas Terbaru</h3>
                <p class="card-desc">Perkembangan proses seleksi Anda.</p>
            </div>
            <span style="color:#94A3B8;">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </span>
        </div>

        <?php if (empty($activities)): ?>
            <p style="font-size:13px;color:#94A3B8;text-align:center;padding:24px 0;">Belum ada aktivitas tercatat.</p>
        <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <?php foreach ($activities as $act): ?>
                    <?php
                    $icStyle = match ($act['icon_color'] ?? 'blue') {
                        'emerald' => 'background:#ECFDF5;color:#059669;',
                        'indigo'  => 'background:#EEF2FF;color:#3445DB;',
                        'amber'   => 'background:#FFFBEB;color:#D97706;',
                        default   => 'background:#EFF6FF;color:#2563EB;',
                    };
                    ?>
                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <div style="width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;<?= $icStyle ?>">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        </div>
                        <div>
                            <div style="font-size:13px;font-weight:700;color:#0F172A;"><?= esc($act['title']) ?></div>
                            <div style="font-size:11.5px;color:#94A3B8;"><?= esc($act['subtitle']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
