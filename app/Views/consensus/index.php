<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$canRunBorda = alma_can('can_run_consensus');
$hasResults  = ! empty($bordaResults);
$isPublished = ($activePeriod['status'] ?? '') === 'dipublikasikan';
?>

<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Konsensus Borda</h1>
        <p class="page-subtitle">Kelola proses seleksi secara objektif dan transparan.</p>
    </div>
    <div class="date-pill">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span><?= esc(indo_date()) ?></span>
    </div>
</div>

<!-- Readiness & Action Card (Matches Screenshot 8) -->
<div class="card card-pad" style="margin-bottom:20px;">
    <div style="text-align:center;padding:12px 12px 6px;">
        <div style="width:56px;height:56px;border-radius:16px;background:var(--primary-soft);color:var(--primary);display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px;">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
        </div>

        <?php if ($hasResults): ?>
            <h2 style="font-size:21px;font-weight:800;margin:0 0 6px;color:#0F172A;">Konsensus Borda telah berhasil dihitung</h2>
            <p style="margin:0;color:#64748B;font-size:13.5px;">
                Agregasi poin Borda dari <?= (int) $totalDms ?> peringkat MOORA telah menghasilkan peringkat keputusan kelompok.
            </p>
        <?php elseif ($waitDms > 0): ?>
            <h2 style="font-size:21px;font-weight:800;margin:0 0 6px;color:#0F172A;">
                Konsensus menunggu <?= $waitDms === 1 ? 'satu' : (int) $waitDms ?> penilaian lagi
            </h2>
            <p style="margin:0;color:#64748B;font-size:13.5px;">
                Borda Voting menggabungkan tiga peringkat MOORA menjadi keputusan kelompok.
            </p>
        <?php else: ?>
            <h2 style="font-size:21px;font-weight:800;margin:0 0 6px;color:#0F172A;">Seluruh penilaian selesai — Siap menjalankan Konsensus</h2>
            <p style="margin:0;color:#64748B;font-size:13.5px;">
                Ketiga pengambil keputusan telah mengirimkan peringkat MOORA masing-masing.
            </p>
        <?php endif; ?>

        <!-- 3 Decision Maker Readiness Cards -->
        <div class="borda-dm-grid">
            <?php foreach ($dms as $dm): ?>
                <div class="borda-dm-card">
                    <div class="avatar-circle avatar-<?= esc($dm['avatar_color'] ?: 'blue') ?>" style="width:42px;height:42px;margin:0 auto 10px;">
                        <?= esc($dm['initials']) ?>
                    </div>
                    <div style="font-weight:700;font-size:13.5px;color:#0F172A;margin-bottom:2px;"><?= esc($dm['role_name']) ?></div>
                    <div style="font-size:11.5px;color:#94A3B8;margin-bottom:10px;"><?= esc($dm['full_name']) ?></div>
                    <?php if ($dm['eval_status'] === 'selesai'): ?>
                        <span class="badge badge-emerald"><?= (int) $activeCandidates ?> kandidat · Selesai</span>
                    <?php elseif ($dm['eval_status'] === 'draft'): ?>
                        <span class="badge badge-indigo">Draft tersimpan</span>
                    <?php else: ?>
                        <span class="badge badge-amber">Belum mengisi</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Run Borda Button -->
        <div style="margin-bottom:12px;">
            <?php if ($canRunBorda && $allEvaluated && ! $isPublished): ?>
                <button type="button" class="btn btn-primary" data-modal-open="runBordaModal" style="padding:11px 24px;">
                    <?= $hasResults ? 'Hitung Ulang Konsensus Borda' : 'Jalankan konsensus Borda' ?>
                </button>
                <?php if ($hasResults): ?>
                    <a href="<?= base_url('hasil-keputusan') ?>" class="btn btn-emerald" style="padding:11px 22px;margin-left:8px;">
                        <span>Lanjut ke Publikasi Keputusan</span>
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                <?php endif; ?>
            <?php elseif (! $allEvaluated): ?>
                <button type="button" class="btn btn-primary disabled" disabled style="background:#8DA2FB;">
                    Jalankan konsensus Borda
                </button>
                <div style="font-size:12px;color:#94A3B8;margin-top:8px;">Tersedia setelah ketiga penilaian selesai.</div>
            <?php elseif (! $canRunBorda && ! $hasResults): ?>
                <span class="badge badge-indigo" style="padding:8px 14px;">Menunggu Kepala Laboratorium menjalankan Konsensus Borda</span>
            <?php endif; ?>
        </div>
    </div>

    <details class="formula-details" <?= $hasResults ? '' : 'open' ?>>
        <summary>
            <svg class="details-chevron" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
            <span>Aturan pemberian poin Borda Voting</span>
        </summary>
        <div style="margin-top:10px;font-size:12.5px;color:#64748B;line-height:1.65;">
            Untuk <strong>M = <?= (int) $activeCandidates ?></strong> kandidat aktif, peringkat ke-<strong>r</strong> dari setiap pengambil keputusan memperoleh poin sebesar <code>Poin(r) = M − r + 1</code>
            (Peringkat #1 = <?= (int) $activeCandidates ?> poin, Peringkat #2 = <?= max(1, (int) $activeCandidates - 1) ?> poin, ..., Peringkat #<?= (int) $activeCandidates ?> = 1 poin).
            Total poin Borda dijumlahkan dari seluruh penilai. Jika terjadi nilai poin seri, <em>tie-breaker</em> ditentukan berdasarkan rata-rata nilai optimasi MOORA tertinggi.
        </div>
    </details>
</div>

<!-- Aggregated Borda Results Table (Visible after consensus is executed) -->
<?php if ($hasResults): ?>
<div class="card">
    <div class="card-header-between">
        <div>
            <h3 class="card-title">Tabel Hasil Agregasi Konsensus Borda</h3>
            <p class="card-desc">Dihitung pada <?= esc(indo_time_ago($activePeriod['consensus_calculated_at'] ?? null)) ?> · Kuota penerimaan: <?= (int) ($activePeriod['quota'] ?? 4) ?> asisten.</p>
        </div>
        <span class="badge badge-emerald">Konsensus Kelompok Terbentuk</span>
    </div>

    <div class="table-responsive">
        <table class="alma-table">
            <thead>
                <tr>
                    <th style="width:95px;">Rank Akhir</th>
                    <th>Kandidat</th>
                    <?php foreach ($dms as $dm): ?>
                        <th>Rank <?= esc($dm['initials']) ?> (Poin)</th>
                    <?php endforeach; ?>
                    <th>Total Poin Borda</th>
                    <th>Bobot Borda</th>
                    <th>Avg MOORA</th>
                    <th>Rekomendasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bordaResults as $row): ?>
                    <?php
                    $r = (int) $row['final_rank'];
                    $rClass = $r === 1 ? 'rank-1' : ($r === 2 ? 'rank-2' : ($r === 3 ? 'rank-3' : 'rank-other'));
                    $detByEval = [];
                    foreach ($row['details'] as $d) {
                        $detByEval[(int) $d['evaluator_id']] = $d;
                    }
                    ?>
                    <tr>
                        <td><span class="rank-box <?= $rClass ?>">#<?= $r ?></span></td>
                        <td>
                            <div style="font-weight:700;color:#0F172A;"><?= esc($row['full_name']) ?></div>
                            <div style="font-size:11.5px;color:#94A3B8;"><?= esc($row['code']) ?> · <?= esc($row['nim']) ?></div>
                        </td>
                        <?php foreach ($dms as $dm): ?>
                            <?php $det = $detByEval[(int) $dm['id']] ?? null; ?>
                            <td>
                                <?php if ($det): ?>
                                    <span style="font-weight:700;">#<?= (int) $det['rank'] ?></span>
                                    <span style="color:#059669;font-size:12px;font-weight:600;">(+<?= (int) $det['points'] ?>)</span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <td style="font-weight:800;font-size:15px;color:var(--primary);">
                            <?= number_format((float) $row['total_borda_points'], 0) ?> poin
                        </td>
                        <td style="font-variant-numeric:tabular-nums;"><?= number_format((float) $row['borda_weight_score'], 4) ?></td>
                        <td style="font-variant-numeric:tabular-nums;color:#64748B;"><?= number_format((float) $row['avg_moora_score'], 4) ?></td>
                        <td>
                            <?php if ($row['decision_status'] === 'terpilih'): ?>
                                <span class="badge badge-emerald">Utama (Kuota)</span>
                            <?php elseif ($row['decision_status'] === 'cadangan'): ?>
                                <span class="badge badge-amber">Cadangan</span>
                            <?php else: ?>
                                <span class="badge badge-slate">Belum Terpilih</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php if ($canRunBorda && $allEvaluated && ! $isPublished): ?>
<!-- Modal Konfirmasi Jalankan Borda -->
<div class="modal-backdrop" id="runBordaModal">
    <div class="modal-dialog" style="max-width:460px;">
        <form action="<?= base_url('konsensus-borda/run') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Jalankan Konsensus Borda</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <p style="margin:0;color:#475569;font-size:13.5px;line-height:1.6;">
                    Sistem akan menggabungkan peringkat MOORA dari seluruh pengambil keputusan menggunakan metode <strong>Borda Voting</strong> untuk menghasilkan peringkat konsensus kelompok.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Proses Agregasi Sekarang</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
