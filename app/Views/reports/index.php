<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Laporan</h1>
        <p class="page-subtitle">Kelola proses seleksi secara objektif dan transparan.</p>
    </div>
    <div class="date-pill">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span><?= esc(indo_date()) ?></span>
    </div>
</div>

<!-- Main Summary Card (Matches Screenshot 10) -->
<div class="card" style="margin-bottom:20px;">
    <div class="card-header-between">
        <div>
            <h2 class="card-title">Ringkasan Seleksi</h2>
            <p class="card-desc"><?= esc($activePeriod['name'] ?? '') ?> · Berita acara & rekapitulasi GDSS</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="<?= base_url('laporan/export-csv') ?>" class="btn btn-outline">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span>Export CSV</span>
            </a>
            <a href="<?= base_url('laporan/cetak') ?>" target="_blank" class="btn btn-primary">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>Cetak ringkasan</span>
            </a>
        </div>
    </div>

    <div>
        <?php
        $summaryRows = [
            count($candidates) . ' kandidat terdaftar (' . $activeCandidatesCount . ' kandidat aktif)',
            count($criteria) . ' kriteria penilaian · Total bobot ' . rtrim(rtrim(number_format($totalWeight, 2, '.', ''), '0'), '.') . '%',
            $doneDms . ' dari ' . $totalDms . ' penilaian individual selesai',
            $hasConsensus
                ? 'Konsensus Borda telah dijalankan (' . indo_time_ago($activePeriod['consensus_calculated_at'] ?? null) . ')'
                : 'Konsensus Borda belum dijalankan',
            $isPublished
                ? 'Keputusan akhir telah diterbitkan (' . ($activePeriod['decision_number'] ?: 'SK Resmi') . ' · Kuota ' . (int) ($activePeriod['quota'] ?? 4) . ' asisten)'
                : 'Keputusan akhir belum diterbitkan',
        ];
        ?>
        <?php foreach ($summaryRows as $line): ?>
            <div style="display:flex;align-items:center;gap:14px;padding:16px 24px;border-bottom:1px solid #F1F4FA;font-size:13.5px;font-weight:500;color:#1E293B;">
                <span style="color:#64748B;display:inline-flex;">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </span>
                <span><?= esc($line) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Detailed Preview Tables per Decision Maker -->
<div class="card card-pad">
    <h3 class="card-title" style="margin-bottom:4px;">Rekapitulasi Nilai Optimasi MOORA per Penilai</h3>
    <p class="card-desc" style="margin-bottom:16px;">Perbandingan objektif nilai optimasi (Yi) dan peringkat masing-masing pengambil keputusan.</p>

    <div class="table-responsive">
        <table class="alma-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kandidat</th>
                    <?php foreach ($dms as $dm): ?>
                        <th><?= esc($dm['role_name']) ?> (<?= esc($dm['initials']) ?>)</th>
                    <?php endforeach; ?>
                    <?php if ($hasConsensus): ?>
                        <th>Poin Borda</th>
                        <th>Rank Akhir</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                $bordaMap = [];
                foreach ($bordaResults as $br) {
                    $bordaMap[(int) $br['candidate_id']] = $br;
                }
                ?>
                <?php foreach ($candidates as $c): ?>
                    <?php if ($c['status'] !== 'aktif') continue; ?>
                    <?php $cid = (int) $c['id']; ?>
                    <tr>
                        <td style="font-weight:700;"><?= esc($c['code']) ?></td>
                        <td style="font-weight:700;color:#0F172A;"><?= esc($c['full_name']) ?></td>
                        <?php foreach ($dms as $dm): ?>
                            <?php
                            $found = null;
                            if (! empty($mooraPerDm[(int) $dm['id']]['rankings'])) {
                                foreach ($mooraPerDm[(int) $dm['id']]['rankings'] as $mr) {
                                    if ((int) $mr['candidate_id'] === $cid) {
                                        $found = $mr;
                                        break;
                                    }
                                }
                            }
                            ?>
                            <td>
                                <?php if ($found): ?>
                                    <span style="font-weight:700;"><?= number_format((float) $found['optimization_value'], 4) ?></span>
                                    <span class="badge badge-slate" style="margin-left:4px;">#<?= (int) $found['rank_position'] ?></span>
                                <?php else: ?>
                                    <span style="color:#94A3B8;">Belum menilai</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <?php if ($hasConsensus): ?>
                            <?php $bRow = $bordaMap[$cid] ?? null; ?>
                            <td style="font-weight:800;color:var(--primary);font-variant-numeric:tabular-nums;"><?= $bRow ? number_format((float) $bRow['total_borda_points'], 4) : '-' ?></td>
                            <td>
                                <?php if ($bRow): ?>
                                    <span class="badge <?= $bRow['decision_status'] === 'terpilih' ? 'badge-emerald' : 'badge-slate' ?>">
                                        #<?= (int) $bRow['final_rank'] ?> · <?= ucfirst(str_replace('_', ' ', $bRow['decision_status'])) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
