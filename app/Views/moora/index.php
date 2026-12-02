<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$hasData   = ! empty($mooraData['has_data']);
$rankings  = $mooraData['rankings'] ?? [];
$criteria  = $mooraData['criteria'] ?? [];
$cands     = $mooraData['candidates'] ?? [];
$rawMatrix = $mooraData['raw_matrix'] ?? [];
$denoms    = $mooraData['denominators'] ?? [];
$normMat   = $mooraData['norm_matrix'] ?? [];
$weightMat = $mooraData['weight_matrix'] ?? [];
$evalRole  = $selectedDm['role_name'] ?? ($currentUser['role_name'] ?? '');
?>

<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Peringkat MOORA</h1>
        <p class="page-subtitle">Kelola proses seleksi secara objektif dan transparan.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="date-pill">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span><?= esc(indo_date()) ?></span>
        </div>
        <?php if ($hasData): ?>
            <button type="button" class="btn btn-soft" data-modal-open="mooraStepsModal">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                <span>Lihat Matriks Perhitungan Lengkap</span>
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Evaluator Perspective Selector -->
<div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
    <span style="font-size:12px;font-weight:700;color:#64748B;margin-right:4px;">Perspektif Penilai:</span>
    <?php foreach ($dms as $dm): ?>
        <?php
        $canViewDm = ((int) $dm['id'] === (int) ($currentUser['id'] ?? 0)) || $dm['eval_status'] === 'selesai' || alma_can('can_run_consensus');
        $isSelected = (int) ($selectedDm['id'] ?? 0) === (int) $dm['id'];
        ?>
        <?php if ($canViewDm): ?>
            <a href="<?= base_url('peringkat-moora?evaluator=' . (int) $dm['id']) ?>"
               class="btn btn-sm <?= $isSelected ? 'btn-primary' : 'btn-outline' ?>">
                <span><?= esc($dm['initials']) ?> · <?= esc($dm['role_name']) ?></span>
                <?php if ((int) $dm['id'] === (int) ($currentUser['id'] ?? 0)): ?>
                    <span>(Anda)</span>
                <?php endif; ?>
            </a>
        <?php else: ?>
            <span class="btn btn-sm btn-outline disabled" title="Penilai ini belum menyelesaikan penilaian">
                <?= esc($dm['initials']) ?> · <?= esc($dm['role_name']) ?> (Menunggu)
            </span>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header-between">
        <div>
            <h2 class="card-title">Peringkat Individual</h2>
            <p class="card-desc">MOORA menormalisasi nilai, menerapkan bobot, lalu mengurangi cost dari benefit.</p>
        </div>
        <span class="badge <?= ($selectedDm['eval_status'] ?? '') === 'selesai' ? 'badge-indigo' : 'badge-amber' ?>">
            <?= ($selectedDm['eval_status'] ?? '') === 'selesai' ? 'Perhitungan Terverifikasi' : 'Pratinjau Draft' ?>
        </span>
    </div>

    <div style="padding:16px 24px 0;">
        <div class="info-banner">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
            <span>
                Menampilkan hasil perhitungan metode MOORA berdasarkan skor dari <strong><?= esc($selectedDm['full_name'] ?? '') ?></strong> (<?= esc($evalRole) ?>).
            </span>
        </div>
    </div>

    <?php if (! $hasData): ?>
        <div style="padding:44px 24px;text-align:center;">
            <div style="font-size:16px;font-weight:800;color:#0F172A;margin-bottom:6px;">Belum ada skor penilaian untuk dihitung</div>
            <p style="font-size:13.5px;color:#64748B;max-width:440px;margin:0 auto 18px;">
                Penilai ini belum mengisi matriks penilaian individual. Silakan lengkapi skor kandidat terlebih dahulu.
            </p>
            <?php if ((int) ($selectedDm['id'] ?? 0) === (int) ($currentUser['id'] ?? 0)): ?>
                <a href="<?= base_url('penilaian-individual') ?>" class="btn btn-primary">
                    <span>Isi Penilaian Individual</span>
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive" style="margin-top:14px;">
            <table class="alma-table">
                <thead>
                    <tr>
                        <th style="width:100px;">Peringkat</th>
                        <th>Kandidat</th>
                        <th>Sigma Benefit</th>
                        <th>Sigma Cost</th>
                        <th>Nilai Optimasi (Yi)</th>
                        <th>Penilai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rankings as $row): ?>
                        <?php
                        $r = (int) $row['rank_position'];
                        $rClass = $r === 1 ? 'rank-1' : ($r === 2 ? 'rank-2' : ($r === 3 ? 'rank-3' : 'rank-other'));
                        ?>
                        <tr>
                            <td><span class="rank-box <?= $rClass ?>"><?= $r ?></span></td>
                            <td>
                                <div style="font-weight:700;color:#0F172A;"><?= esc($row['full_name']) ?></div>
                                <div style="font-size:11.5px;color:#94A3B8;"><?= esc($row['code']) ?> · <?= esc($row['nim']) ?></div>
                            </td>
                            <td style="font-variant-numeric:tabular-nums;color:#059669;font-weight:600;">
                                <?= number_format((float) $row['benefit_value'], 4) ?>
                            </td>
                            <td style="font-variant-numeric:tabular-nums;color:#64748B;">
                                <?= number_format((float) $row['cost_value'], 4) ?>
                            </td>
                            <td style="font-weight:800;font-variant-numeric:tabular-nums;color:#0F172A;">
                                <?= number_format((float) $row['optimization_value'], 4) ?>
                            </td>
                            <td style="color:#475569;"><?= esc($evalRole) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div style="padding:0 24px 20px;">
        <details class="formula-details" open>
            <summary>
                <svg class="details-chevron" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                <span>Penjelasan perhitungan MOORA</span>
            </summary>
            <p style="margin:10px 0 0;font-size:12.5px;color:#64748B;line-height:1.6;">
                Normalisasi vektor: <code>x*ij = xij / √(Σ xij²)</code>. Nilai terbobot: <code>vij = wj × x*ij</code>. Nilai Optimasi: <code>yi = Σ Benefit − Σ Cost</code>. Setiap pengambil keputusan menghasilkan peringkat MOORA yang independen sebelum diagregasi melalui Konsensus Borda.
            </p>
        </details>
    </div>
</div>

<?php if ($hasData): ?>
<!-- Modal Detail Langkah-langkah Matriks MOORA -->
<div class="modal-backdrop" id="mooraStepsModal">
    <div class="modal-dialog modal-lg" style="max-width:920px;">
        <div class="modal-header">
            <div>
                <h3 class="modal-title">Rincian Matriks Perhitungan MOORA</h3>
                <div style="font-size:12px;color:#64748B;">Penilai: <?= esc($selectedDm['full_name'] ?? '') ?> (<?= esc($evalRole) ?>)</div>
            </div>
            <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="tabs-bar">
                <button type="button" class="tab-btn active" data-tab-group="mooraMat" data-tab-target="matRaw">1. Matriks Keputusan (X)</button>
                <button type="button" class="tab-btn" data-tab-group="mooraMat" data-tab-target="matNorm">2. Matriks Normalisasi (X*)</button>
                <button type="button" class="tab-btn" data-tab-group="mooraMat" data-tab-target="matWeight">3. Matriks Terbobot (V)</button>
            </div>

            <!-- Step 1: Raw Matrix & Denominator -->
            <div class="tab-pane active" id="matRaw" data-tab-pane-group="mooraMat">
                <div class="table-responsive">
                    <table class="alma-table">
                        <thead>
                            <tr>
                                <th>Kandidat</th>
                                <?php foreach ($criteria as $c): ?>
                                    <th><?= esc($c['code']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cands as $cand): ?>
                                <tr>
                                    <td style="font-weight:600;"><?= esc($cand['code']) ?> · <?= esc($cand['full_name']) ?></td>
                                    <?php foreach ($criteria as $c): ?>
                                        <td><?= number_format((float) ($rawMatrix[(int) $cand['id']][(int) $c['id']] ?? 0), 0) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                            <tr style="background:#EEF2FF;font-weight:700;">
                                <td>Pembagi √(Σ Xij²)</td>
                                <?php foreach ($criteria as $c): ?>
                                    <td style="color:var(--primary);"><?= number_format((float) ($denoms[(int) $c['id']] ?? 0), 4) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 2: Normalized Matrix -->
            <div class="tab-pane" id="matNorm" data-tab-pane-group="mooraMat">
                <div class="table-responsive">
                    <table class="alma-table">
                        <thead>
                            <tr>
                                <th>Kandidat</th>
                                <?php foreach ($criteria as $c): ?>
                                    <th><?= esc($c['code']) ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cands as $cand): ?>
                                <tr>
                                    <td style="font-weight:600;"><?= esc($cand['code']) ?> · <?= esc($cand['full_name']) ?></td>
                                    <?php foreach ($criteria as $c): ?>
                                        <td style="font-variant-numeric:tabular-nums;"><?= number_format((float) ($normMat[(int) $cand['id']][(int) $c['id']] ?? 0), 4) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Step 3: Weighted Matrix -->
            <div class="tab-pane" id="matWeight" data-tab-pane-group="mooraMat">
                <div class="table-responsive">
                    <table class="alma-table">
                        <thead>
                            <tr>
                                <th>Kandidat</th>
                                <?php foreach ($criteria as $c): ?>
                                    <th><?= esc($c['code']) ?> (<?= rtrim(rtrim(number_format((float) $c['weight'], 2, '.', ''), '0'), '.') ?>%)</th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cands as $cand): ?>
                                <tr>
                                    <td style="font-weight:600;"><?= esc($cand['code']) ?> · <?= esc($cand['full_name']) ?></td>
                                    <?php foreach ($criteria as $c): ?>
                                        <td style="font-variant-numeric:tabular-nums;"><?= number_format((float) ($weightMat[(int) $cand['id']][(int) $c['id']] ?? 0), 4) ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" data-modal-close>Tutup</button>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
