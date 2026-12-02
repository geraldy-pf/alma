<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$evalStatus = $evaluation['status'] ?? 'belum_mengisi';
$isReadOnly = ($evalStatus === 'selesai') || $isPublished;
$totalCands = count($candidates);
?>

<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Penilaian Individual</h1>
        <p class="page-subtitle">Kelola proses seleksi secara objektif dan transparan.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="date-pill">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span><?= esc(indo_date()) ?></span>
        </div>
        <?php if ($evalStatus === 'selesai' && ! $isPublished): ?>
            <form action="<?= base_url('penilaian-individual/reopen') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-soft">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    <span>Revisi Penilaian</span>
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header-between">
        <div>
            <h2 class="card-title">Penilaian Anda</h2>
            <p class="card-desc">
                Skala 1 (Sangat kurang) hingga 5 (Sangat baik) · Progres terisi: <strong id="filledCounter"><?= (int) $filledCandidates ?>/<?= (int) $totalCands ?></strong> kandidat.
            </p>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <?php if (! $isReadOnly && ! empty($candidates) && ! empty($criteria)): ?>
                <button type="button" class="btn btn-outline btn-sm" onclick="autoFillDemoScores()">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    <span>Isi Cepat Contoh Nilai</span>
                </button>
            <?php endif; ?>

            <?php if ($evalStatus === 'selesai'): ?>
                <span class="badge badge-emerald">Selesai · Hanya baca</span>
            <?php elseif ($evalStatus === 'draft'): ?>
                <span class="badge badge-indigo">Draft · Belum dikirim</span>
            <?php else: ?>
                <span class="badge badge-amber">Belum mengisi</span>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($candidates) || empty($criteria)): ?>
        <div style="padding:40px 24px;text-align:center;color:#64748B;">
            Pastikan data kandidat aktif dan kriteria penilaian telah tersedia sebelum memulai penilaian individual.
        </div>
    <?php else: ?>
        <form action="<?= base_url('penilaian-individual/save') ?>" method="post" id="matrixEvalForm">
            <?= csrf_field() ?>
            <input type="hidden" name="submit_action" id="submitActionField" value="draft">

            <div class="table-responsive">
                <table class="alma-table">
                    <thead>
                        <tr>
                            <th style="min-width:190px;">Kandidat</th>
                            <?php foreach ($criteria as $c): ?>
                                <th>
                                    <div style="color:#334155;font-weight:700;"><?= esc($c['code']) ?> (<?= rtrim(rtrim(number_format((float) $c['weight'], 2, '.', ''), '0'), '.') ?>%)</div>
                                    <div style="font-weight:500;color:#94A3B8;font-size:11px;"><?= esc($c['name']) ?></div>
                                </th>
                            <?php endforeach; ?>
                            <?php if (! $isReadOnly): ?>
                                <th style="text-align:right;">Form Detail</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($candidates as $cand): ?>
                            <?php $cid = (int) $cand['id']; ?>
                            <tr data-cand-row="<?= $cid ?>">
                                <td>
                                    <div style="font-weight:700;color:#0F172A;"><?= esc($cand['full_name']) ?></div>
                                    <div style="font-size:11.5px;color:#94A3B8;"><?= esc($cand['code']) ?> · IPK <?= number_format((float) $cand['ipk'], 2) ?></div>
                                </td>

                                <?php foreach ($criteria as $c): ?>
                                    <?php
                                    $crid = (int) $c['id'];
                                    $val  = $scores[$cid][$crid] ?? null;
                                    ?>
                                    <td>
                                        <?php if ($isReadOnly): ?>
                                            <span style="font-weight:700;font-size:14px;color:#0F172A;">
                                                <?= $val !== null ? (int) round((float) $val) : '-' ?>
                                            </span>
                                        <?php else: ?>
                                            <div class="score-pill-group">
                                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                                    <label class="score-radio-label" title="Skor <?= $s ?>">
                                                        <input type="radio"
                                                            name="scores[<?= $cid ?>][<?= $crid ?>]"
                                                            value="<?= $s ?>"
                                                            data-cand="<?= $cid ?>"
                                                            data-crit="<?= $crid ?>"
                                                            <?= ($val !== null && (int) round((float) $val) === $s) ? 'checked' : '' ?>
                                                            onchange="updateFilledProgress()">
                                                        <span class="score-radio-btn"><?= $s ?></span>
                                                    </label>
                                                <?php endfor; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>

                                <?php if (! $isReadOnly): ?>
                                    <td style="text-align:right;">
                                        <button type="button" class="btn btn-outline btn-sm"
                                            onclick='openSingleEvalModal(<?= json_encode($cand, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            Nilai Detail
                                        </button>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="padding:18px 24px;border-top:1px solid var(--border-light);background:#FAFBFD;">
                <?php if (! $isReadOnly): ?>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label">Catatan Penilaian Individual (Opsional)</label>
                        <input type="text" name="eval_notes" class="form-control" value="<?= esc($evaluation['notes'] ?? '') ?>" placeholder="Tambahkan catatan evaluasi umum Anda untuk berita acara seleksi...">
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                        <div class="info-banner" style="padding:9px 14px;">
                            <span>Simpan sebagai <strong>Draft</strong> jika masih ingin meninjau ulang, atau <strong>Kirim & Finalisasi</strong> untuk menghitung peringkat MOORA Anda.</span>
                        </div>
                        <div style="display:flex;gap:10px;">
                            <button type="submit" class="btn btn-outline" onclick="document.getElementById('submitActionField').value='draft'">
                                Simpan Draft
                            </button>
                            <button type="button" class="btn btn-primary" data-modal-open="confirmFinalizeModal">
                                <span>Kirim & Hitung MOORA</span>
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="info-banner">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
                        <span>
                            Penilaian individual Anda telah terkirim pada <strong><?= esc(indo_time_ago($evaluation['submitted_at'] ?? null)) ?></strong>
                            <?= ! empty($evaluation['notes']) ? ' · Catatan: "' . esc($evaluation['notes']) . '"' : '' ?>.
                            <a href="<?= base_url('peringkat-moora') ?>" style="color:var(--primary);font-weight:700;margin-left:6px;display:inline-flex;align-items:center;gap:4px;">
                                <span>Lihat Peringkat MOORA Saya</span>
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                            </a>
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php if (! $isReadOnly && ! empty($candidates) && ! empty($criteria)): ?>
<!-- Modal 1: Form Penilaian Per Kandidat Lengkap dengan Rubrik -->
<div class="modal-backdrop" id="singleEvalModal">
    <div class="modal-dialog modal-lg">
        <form action="<?= base_url('penilaian-individual/save-single') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="candidate_id" id="seCandId">
            <div class="modal-header">
                <div>
                    <h3 class="modal-title" id="seCandTitle">Form Penilaian Kandidat</h3>
                    <div style="font-size:12px;color:#64748B;" id="seCandMeta"></div>
                </div>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            </div>
            <div class="modal-body">
                <?php foreach ($criteria as $c): ?>
                    <div style="padding:12px 14px;border:1px solid var(--border-light);border-radius:12px;margin-bottom:10px;background:#FAFBFD;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                            <div style="flex:1;min-width:220px;">
                                <div style="font-weight:700;color:#0F172A;font-size:13.5px;">
                                    <?= esc($c['code']) ?> · <?= esc($c['name']) ?>
                                    <span class="badge badge-indigo" style="margin-left:6px;"><?= rtrim(rtrim(number_format((float) $c['weight'], 2, '.', ''), '0'), '.') ?>%</span>
                                </div>
                                <div style="font-size:11.5px;color:#64748B;margin-top:2px;">
                                    1: <?= esc($c['rubric_scale_1'] ?: 'Sangat kurang') ?> &nbsp;|&nbsp; 3: <?= esc($c['rubric_scale_3'] ?: 'Cukup') ?> &nbsp;|&nbsp; 5: <?= esc($c['rubric_scale_5'] ?: 'Sangat baik') ?>
                                </div>
                            </div>
                            <select name="single_scores[<?= (int) $c['id'] ?>]" id="seCrit_<?= (int) $c['id'] ?>" class="form-control" style="width:190px;" required>
                                <option value="5">5 — Sangat Baik</option>
                                <option value="4">4 — Baik</option>
                                <option value="3">3 — Cukup</option>
                                <option value="2">2 — Kurang</option>
                                <option value="1">1 — Sangat Kurang</option>
                            </select>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Nilai Kandidat Ini</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Konfirmasi Kirim & Finalisasi Penilaian -->
<div class="modal-backdrop" id="confirmFinalizeModal">
    <div class="modal-dialog" style="max-width:460px;">
        <div class="modal-header">
            <h3 class="modal-title">Kirim Penilaian Individual?</h3>
            <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <p style="margin:0 0 10px;color:#475569;font-size:13.5px;line-height:1.6;">
                Sistem akan memvalidasi seluruh skor kandidat, melakukan normalisasi matriks keputusan, dan menghitung <strong>Peringkat Optimasi MOORA</strong> independen Anda.
            </p>
            <div class="info-banner">
                <span>Anda tetap dapat membuka kunci revisi selama keputusan akhir belum dipublikasikan oleh Kepala Laboratorium.</span>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" data-modal-close>Periksa Lagi</button>
            <button type="button" class="btn btn-primary" onclick="submitFinalEvaluation()">Ya, Kirim & Hitung MOORA</button>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
var criteriaIds = <?= json_encode(array_map(static fn($c) => (int) $c['id'], $criteria)) ?>;
var candidateIds = <?= json_encode(array_map(static fn($c) => (int) $c['id'], $candidates)) ?>;

function updateFilledProgress() {
    var complete = 0;
    candidateIds.forEach(function(cid) {
        var allChecked = criteriaIds.length > 0;
        criteriaIds.forEach(function(crid) {
            if (!document.querySelector('input[name="scores[' + cid + '][' + crid + ']"]:checked')) {
                allChecked = false;
            }
        });
        if (allChecked) complete++;
    });
    var el = document.getElementById('filledCounter');
    if (el) el.textContent = complete + '/' + candidateIds.length;
}

function openSingleEvalModal(cand) {
    document.getElementById('seCandId').value = cand.id;
    document.getElementById('seCandTitle').textContent = 'Nilai Kandidat: ' + cand.full_name + ' (' + cand.code + ')';
    document.getElementById('seCandMeta').textContent = cand.nim + ' · ' + cand.study_program + ' · IPK ' + parseFloat(cand.ipk).toFixed(2);

    criteriaIds.forEach(function(crid) {
        var checked = document.querySelector('input[name="scores[' + cand.id + '][' + crid + ']"]:checked');
        var sel = document.getElementById('seCrit_' + crid);
        if (sel) {
            sel.value = checked ? checked.value : '4';
        }
    });
    openAlmaModal('singleEvalModal');
}

function autoFillDemoScores() {
    var pattern = [
        [5, 4, 5, 5, 5, 5],
        [5, 5, 5, 4, 4, 5],
        [4, 5, 4, 5, 5, 4],
        [4, 4, 5, 5, 4, 4],
        [4, 4, 4, 4, 4, 5],
        [4, 4, 4, 4, 4, 3],
        [3, 4, 3, 4, 4, 4],
        [3, 3, 4, 3, 4, 4]
    ];
    candidateIds.forEach(function(cid, rIdx) {
        var rowVals = pattern[rIdx % pattern.length];
        criteriaIds.forEach(function(crid, cIdx) {
            var v = rowVals[cIdx % rowVals.length];
            var radio = document.querySelector('input[name="scores[' + cid + '][' + crid + ']"][value="' + v + '"]');
            if (radio) radio.checked = true;
        });
    });
    updateFilledProgress();
}

function submitFinalEvaluation() {
    document.getElementById('submitActionField').value = 'finalize';
    document.getElementById('matrixEvalForm').submit();
}
</script>
<?= $this->endSection() ?>
