<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$canPublish = alma_can('can_publish_decision');
$accepted   = array_filter($bordaResults, static fn($r) => $r['decision_status'] === 'terpilih');
?>

<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Hasil Keputusan</h1>
        <p class="page-subtitle">Kelola proses seleksi secara objektif dan transparan.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="date-pill">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span><?= esc(indo_date()) ?></span>
        </div>
        <?php if ($isPublished): ?>
            <a href="<?= base_url('laporan/cetak') ?>" target="_blank" class="btn btn-outline">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <span>Cetak SK Keputusan</span>
            </a>
            <?php if ($canPublish): ?>
                <button type="button" class="btn btn-soft" data-modal-open="publishDecisionModal">Perbarui SK / Kuota</button>
                <form action="<?= base_url('hasil-keputusan/unpublish') ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger-soft">Buka Kunci Publikasi</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php if (! $isPublished): ?>
    <!-- Empty / Pre-Publication Card (Matches Screenshot 9) -->
    <div class="card card-pad" style="padding:58px 28px;text-align:center;">
        <div style="width:58px;height:58px;border-radius:16px;background:var(--primary-soft);color:var(--primary);display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px;">
            <svg width="27" height="27" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="6"/><path stroke-linecap="round" stroke-linejoin="round" d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/>
            </svg>
        </div>

        <h2 style="font-size:21px;font-weight:800;color:#0F172A;margin:0 0 8px;">Keputusan belum dipublikasikan</h2>
        <p style="font-size:13.5px;color:#64748B;max-width:520px;margin:0 auto 22px;line-height:1.6;">
            Hasil tersedia bagi ketiga pengambil keputusan setelah konsensus diterbitkan oleh Kepala Laboratorium.
        </p>

        <div style="display:inline-flex;gap:10px;flex-wrap:wrap;justify-content:center;">
            <?php if ($hasConsensus && $canPublish): ?>
                <button type="button" class="btn btn-primary" data-modal-open="publishDecisionModal" style="padding:11px 22px;">
                    <span>Terbitkan Keputusan Resmi</span>
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
                <a href="<?= base_url('konsensus-borda') ?>" class="btn btn-outline">Tinjau Poin Borda</a>
            <?php else: ?>
                <a href="<?= base_url('konsensus-borda') ?>" class="btn btn-primary" style="padding:11px 22px;">
                    <span>Lihat progres konsensus</span>
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <!-- Official Published Decision Banner -->
    <section class="hero-banner" style="background:linear-gradient(125deg,#ECFDF5 0%,#F0FDF4 60%,#EEF2FF 100%);border-color:#A7F3D0;">
        <div>
            <div class="hero-eyebrow" style="color:#059669;">
                <span class="status-dot" style="background:#059669;"></span>
                <span>KEPUTUSAN RESMI DITERBITKAN</span>
            </div>
            <h2 class="hero-title">Penetapan Asisten Laboratorium Terpilih</h2>
            <p class="hero-desc" style="max-width:620px;margin-bottom:12px;">
                <?= esc($activePeriod['decision_notes'] ?: 'Ditetapkan berdasarkan konsensus objektif metode GDSS MOORA dan Borda Voting.') ?>
            </p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;font-size:12.5px;color:#334155;">
                <span class="badge badge-emerald">Nomor SK: <?= esc($activePeriod['decision_number'] ?: '-') ?></span>
                <span class="badge badge-indigo">Kuota Terpilih: <?= count($accepted) ?> Asisten</span>
                <span class="badge badge-slate">Diterbitkan oleh: <?= esc($publisher['full_name'] ?? 'Kepala Laboratorium') ?></span>
            </div>
        </div>
    </section>

    <!-- Top Accepted Assistants Cards -->
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;margin-bottom:20px;">
        <?php foreach ($accepted as $acc): ?>
            <div class="card card-pad" style="border-color:#A7F3D0;position:relative;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                    <span class="rank-box rank-1">Peringkat #<?= (int) $acc['final_rank'] ?></span>
                    <span class="badge badge-emerald">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Lulus Terpilih</span>
                    </span>
                </div>
                <div style="font-size:16px;font-weight:800;color:#0F172A;"><?= esc($acc['full_name']) ?></div>
                <div style="font-size:12.5px;color:#64748B;margin-bottom:12px;"><?= esc($acc['nim']) ?> · <?= esc($acc['study_program']) ?></div>
                <div style="display:flex;justify-content:space-between;padding-top:10px;border-top:1px solid #F1F5F9;font-size:12px;">
                    <span style="color:#64748B;">Total Poin Borda: <strong style="color:#0F172A;"><?= number_format((float) $acc['total_borda_points'], 0) ?></strong></span>
                    <span style="color:#64748B;">IPK: <strong style="color:var(--primary);"><?= number_format((float) $acc['ipk'], 2) ?></strong></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Complete Decision Table -->
    <div class="card">
        <div class="card-header-between">
            <div>
                <h3 class="card-title">Daftar Lengkap Hasil Keputusan Seleksi</h3>
                <p class="card-desc">Periode <?= esc($activePeriod['name'] ?? '') ?> · Disahkan pada <?= esc(indo_date($activePeriod['decision_published_at'] ?? null)) ?></p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="alma-table">
                <thead>
                    <tr>
                        <th style="width:90px;">Peringkat</th>
                        <th>Kode & NIM</th>
                        <th>Nama Kandidat</th>
                        <th>Program Studi</th>
                        <th>Total Poin Borda</th>
                        <th>Rata-rata MOORA</th>
                        <th>Status Keputusan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bordaResults as $row): ?>
                        <?php $r = (int) $row['final_rank']; ?>
                        <tr>
                            <td><span class="rank-box <?= $r <= 3 ? 'rank-' . $r : 'rank-other' ?>">#<?= $r ?></span></td>
                            <td>
                                <div style="font-weight:700;"><?= esc($row['code']) ?></div>
                                <div style="font-size:11.5px;color:#94A3B8;"><?= esc($row['nim']) ?></div>
                            </td>
                            <td style="font-weight:700;color:#0F172A;"><?= esc($row['full_name']) ?></td>
                            <td><?= esc($row['study_program']) ?></td>
                            <td style="font-weight:800;color:var(--primary);"><?= number_format((float) $row['total_borda_points'], 0) ?> poin</td>
                            <td style="font-variant-numeric:tabular-nums;"><?= number_format((float) $row['avg_moora_score'], 4) ?></td>
                            <td>
                                <?php if ($row['decision_status'] === 'terpilih'): ?>
                                    <span class="badge badge-emerald">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                        <span>Diterima / Asisten Terpilih</span>
                                    </span>
                                <?php elseif ($row['decision_status'] === 'cadangan'): ?>
                                    <span class="badge badge-amber">Cadangan</span>
                                <?php else: ?>
                                    <span class="badge badge-slate">Belum Diterima</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php if ($canPublish && $hasConsensus): ?>
<!-- Modal Terbitkan Keputusan Resmi -->
<div class="modal-backdrop" id="publishDecisionModal">
    <div class="modal-dialog">
        <form action="<?= base_url('hasil-keputusan/publish') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Terbitkan Surat Keputusan Seleksi</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nomor Surat Keputusan (SK) *</label>
                        <input type="text" name="decision_number" class="form-control" value="<?= esc($activePeriod['decision_number'] ?: 'SK/LAB-SI/2025/014') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota Asisten Diterima *</label>
                        <input type="number" name="quota" min="1" max="<?= max(1, count($bordaResults)) ?>" class="form-control" value="<?= (int) ($activePeriod['quota'] ?? 4) ?>" required>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Catatan Pengesahan Kepala Laboratorium</label>
                    <textarea name="decision_notes" rows="3" class="form-control"><?= esc($activePeriod['decision_notes'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-emerald">Sah & Publikasikan Keputusan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
