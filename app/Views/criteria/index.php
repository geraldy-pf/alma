<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$canCrudCriteria = alma_can('can_crud_criteria') && ! $isLocked;
$canEditRubric   = (alma_can('can_crud_criteria') || alma_can('can_edit_rubric')) && ! $isLocked;
$isWeightValid   = abs($totalWeight - 100.0) < 0.05;
?>

<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Kriteria Penilaian</h1>
        <p class="page-subtitle">Kelola proses seleksi secara objektif dan transparan.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="date-pill">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span><?= esc(indo_date()) ?></span>
        </div>
        <?php if ($canCrudCriteria): ?>
            <button type="button" class="btn btn-primary" data-modal-open="addCriteriaModal">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Tambah Kriteria</span>
            </button>
        <?php endif; ?>
    </div>
</div>

<?php if (! $isWeightValid): ?>
<div style="padding:13px 18px;border-radius:13px;background:#FFFBEB;border:1px solid #FDE68A;color:#B45309;font-size:13px;font-weight:600;margin-bottom:18px;display:flex;align-items:center;gap:10px;">
    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
    <span>Perhatian: Total bobot seluruh kriteria saat ini adalah <strong><?= number_format($totalWeight, 0) ?>%</strong>. Sesuaikan bobot agar berjumlah tepat <strong>100%</strong> sebelum penilaian difinalisasi.</span>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header-between">
        <div>
            <h2 class="card-title">Bobot Kriteria</h2>
            <p class="card-desc">Benefit: semakin tinggi semakin baik. Cost: semakin rendah semakin baik.</p>
        </div>
        <span class="badge <?= $isWeightValid ? 'badge-emerald' : 'badge-amber' ?>">
            Total bobot <?= rtrim(rtrim(number_format($totalWeight, 2, '.', ''), '0'), '.') ?>%
        </span>
    </div>

    <div class="table-responsive">
        <table class="alma-table">
            <thead>
                <tr>
                    <th style="width:90px;">Kode</th>
                    <th>Kriteria</th>
                    <th style="width:140px;">Bobot</th>
                    <th style="width:140px;">Atribut</th>
                    <th style="text-align:right;">Rubrik & Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($criteria)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center;padding:36px;color:#94A3B8;">Belum ada kriteria penilaian.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($criteria as $c): ?>
                        <tr>
                            <td style="font-weight:700;color:#334155;"><?= esc($c['code']) ?></td>
                            <td>
                                <div style="font-weight:700;color:#0F172A;"><?= esc($c['name']) ?></div>
                                <?php if (! empty($c['description'])): ?>
                                    <div style="font-size:12px;color:#94A3B8;margin-top:2px;"><?= esc($c['description']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight:700;font-variant-numeric:tabular-nums;">
                                <?= rtrim(rtrim(number_format((float) $c['weight'], 2, '.', ''), '0'), '.') ?>%
                            </td>
                            <td>
                                <?php if ($c['attribute'] === 'cost'): ?>
                                    <span class="badge badge-rose">Cost</span>
                                <?php else: ?>
                                    <span class="badge badge-indigo">Benefit</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex;gap:6px;">
                                    <button type="button" class="btn btn-outline btn-sm"
                                        onclick='showRubricModal(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                        Indikator 1–5
                                    </button>
                                    <?php if ($canEditRubric): ?>
                                        <button type="button" class="btn btn-soft btn-sm"
                                            onclick='openEditCriteria(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            <?= $canCrudCriteria ? 'Edit' : 'Edit Rubrik' ?>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($canCrudCriteria): ?>
                                        <button type="button" class="btn btn-danger-soft btn-sm"
                                            onclick='openDeleteCriteria(<?= (int) $c["id"] ?>, <?= json_encode($c["code"] . " - " . $c["name"]) ?>)'>
                                            Hapus
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="padding:14px 24px;border-top:1px solid var(--border-light);">
        <div class="info-banner">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
            <span>
                <?php if ($canCrudCriteria): ?>
                    Sebagai <strong>Kepala Laboratorium</strong>, Anda dapat menambah, mengubah bobot & atribut Benefit/Cost, maupun menghapus kriteria penilaian.
                <?php elseif ($canEditRubric): ?>
                    Sebagai <strong>Dosen Pengampu Praktikum</strong>, Anda dapat menyempurnakan deskripsi & rubrik penilaian skala 1–5 pada setiap kriteria. Penetapan bobot dikelola oleh Kepala Laboratorium.
                <?php else: ?>
                    Klik tombol <strong>Indikator 1–5</strong> untuk melihat acuan rubrik penilaian objektif sebelum mengisi skor kandidat.
                <?php endif; ?>
            </span>
        </div>
    </div>
</div>

<!-- Modal 1: Lihat Indikator Rubrik Skala 1-5 -->
<div class="modal-backdrop" id="rubricViewModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title" id="rubricModalTitle">Indikator Rubrik Kriteria</h3>
            <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <p id="rubricModalDesc" style="margin:0 0 14px;color:#64748B;font-size:13px;"></p>
            <div style="display:flex;flex-direction:column;gap:8px;" id="rubricScaleContainer"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" data-modal-close>Tutup</button>
        </div>
    </div>
</div>

<?php if ($canCrudCriteria): ?>
<!-- Modal 2: Tambah Kriteria Baru (Kepala Lab) -->
<div class="modal-backdrop" id="addCriteriaModal">
    <div class="modal-dialog modal-lg">
        <form action="<?= base_url('kriteria/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Tambah Kriteria Penilaian</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            </div>
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Kode Kriteria *</label>
                        <input type="text" name="code" class="form-control" value="<?= esc($nextCode) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" name="sort_order" class="form-control" value="<?= (int) $nextOrder ?>" min="1">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Kriteria *</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Penguasaan Bahasa Inggris Teknis" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Bobot (%) *</label>
                        <input type="number" step="0.5" min="1" max="100" name="weight" class="form-control" placeholder="Contoh: 10" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Atribut MOORA *</label>
                        <select name="attribute" class="form-control">
                            <option value="benefit">Benefit (Semakin tinggi semakin baik)</option>
                            <option value="cost">Cost (Semakin rendah semakin baik)</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi Kriteria</label>
                    <textarea name="description" rows="2" class="form-control" placeholder="Penjelasan singkat aspek yang dinilai..."></textarea>
                </div>
                <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:8px;">Indikator Rubrik Skala 1 – 5</div>
                <div class="form-grid-2">
                    <div class="form-group"><input type="text" name="rubric_scale_1" class="form-control" placeholder="Skala 1 (Sangat kurang)"></div>
                    <div class="form-group"><input type="text" name="rubric_scale_2" class="form-control" placeholder="Skala 2 (Kurang)"></div>
                    <div class="form-group"><input type="text" name="rubric_scale_3" class="form-control" placeholder="Skala 3 (Cukup)"></div>
                    <div class="form-group"><input type="text" name="rubric_scale_4" class="form-control" placeholder="Skala 4 (Baik)"></div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <input type="text" name="rubric_scale_5" class="form-control" placeholder="Skala 5 (Sangat baik)">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Kriteria</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 4: Hapus Kriteria -->
<div class="modal-backdrop" id="deleteCriteriaModal">
    <div class="modal-dialog" style="max-width:440px;">
        <form id="deleteCriteriaForm" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Hapus Kriteria</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            </div>
            <div class="modal-body">
                <p style="margin:0;color:#475569;font-size:13.5px;line-height:1.6;">
                    Hapus kriteria <strong id="delCritLabel" style="color:#0F172A;"></strong>? Pastikan Anda menyesuaikan kembali total bobot kriteria lainnya menjadi 100%.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-danger-soft" style="background:#E11D48;color:#fff;border-color:#E11D48;">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if ($canEditRubric): ?>
<!-- Modal 3: Edit Kriteria / Rubrik -->
<div class="modal-backdrop" id="editCriteriaModal">
    <div class="modal-dialog modal-lg">
        <form id="editCriteriaForm" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title"><?= $canCrudCriteria ? 'Edit Kriteria & Bobot' : 'Edit Deskripsi & Rubrik Indikator' ?></h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            </div>
            <div class="modal-body">
                <?php if ($canCrudCriteria): ?>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Kode Kriteria *</label>
                        <input type="text" name="code" id="ecCode" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" name="sort_order" id="ecOrder" class="form-control" min="1">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Kriteria *</label>
                    <input type="text" name="name" id="ecName" class="form-control" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Bobot (%) *</label>
                        <input type="number" step="0.5" min="1" max="100" name="weight" id="ecWeight" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Atribut MOORA *</label>
                        <select name="attribute" id="ecAttr" class="form-control">
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                    </div>
                </div>
                <?php else: ?>
                <div style="padding:10px 14px;background:#F8FAFC;border-radius:10px;margin-bottom:14px;font-size:13px;">
                    Kriteria: <strong id="ecReadOnlyLabel"></strong>
                </div>
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Deskripsi Kriteria</label>
                    <textarea name="description" id="ecDesc" rows="2" class="form-control"></textarea>
                </div>
                <div style="font-size:12px;font-weight:700;color:#475569;margin-bottom:8px;">Rubrik Penilaian Skala 1 – 5</div>
                <div class="form-group"><label class="form-label">Skala 1 (Sangat Kurang)</label><input type="text" name="rubric_scale_1" id="ecR1" class="form-control"></div>
                <div class="form-group"><label class="form-label">Skala 2 (Kurang)</label><input type="text" name="rubric_scale_2" id="ecR2" class="form-control"></div>
                <div class="form-group"><label class="form-label">Skala 3 (Cukup)</label><input type="text" name="rubric_scale_3" id="ecR3" class="form-control"></div>
                <div class="form-group"><label class="form-label">Skala 4 (Baik)</label><input type="text" name="rubric_scale_4" id="ecR4" class="form-control"></div>
                <div class="form-group" style="margin-bottom:0;"><label class="form-label">Skala 5 (Sangat Baik)</label><input type="text" name="rubric_scale_5" id="ecR5" class="form-control"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function showRubricModal(c) {
    document.getElementById('rubricModalTitle').textContent = c.code + ' — ' + c.name + ' (' + parseFloat(c.weight) + '%)';
    document.getElementById('rubricModalDesc').textContent = c.description || 'Panduan pemberian skor skala 1 hingga 5.';
    var scales = [
        { s: 5, label: 'Sangat Baik', text: c.rubric_scale_5 || 'Sangat baik' },
        { s: 4, label: 'Baik', text: c.rubric_scale_4 || 'Baik' },
        { s: 3, label: 'Cukup', text: c.rubric_scale_3 || 'Cukup' },
        { s: 2, label: 'Kurang', text: c.rubric_scale_2 || 'Kurang' },
        { s: 1, label: 'Sangat Kurang', text: c.rubric_scale_1 || 'Sangat kurang' }
    ];
    var html = '';
    scales.forEach(function(item) {
        html += '<div style="display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:10px;background:#F8FAFC;border:1px solid #E8ECF4;">'
              + '<span class="rank-box rank-2" style="background:#EEF2FF;color:#3445DB;">' + item.s + '</span>'
              + '<div><strong style="font-size:12.5px;color:#0F172A;display:block;">Skor ' + item.s + ' · ' + item.label + '</strong>'
              + '<span style="font-size:12.5px;color:#475569;">' + item.text + '</span></div></div>';
    });
    document.getElementById('rubricScaleContainer').innerHTML = html;
    openAlmaModal('rubricViewModal');
}

function openEditCriteria(c) {
    document.getElementById('editCriteriaForm').action = '<?= base_url('kriteria/update') ?>/' + c.id;
    var codeEl = document.getElementById('ecCode');
    if (codeEl) {
        codeEl.value = c.code || '';
        document.getElementById('ecName').value = c.name || '';
        document.getElementById('ecWeight').value = parseFloat(c.weight);
        document.getElementById('ecAttr').value = c.attribute || 'benefit';
        document.getElementById('ecOrder').value = c.sort_order || 1;
    } else {
        document.getElementById('ecReadOnlyLabel').textContent = c.code + ' - ' + c.name + ' (' + parseFloat(c.weight) + '% · ' + c.attribute.toUpperCase() + ')';
    }
    document.getElementById('ecDesc').value = c.description || '';
    document.getElementById('ecR1').value = c.rubric_scale_1 || '';
    document.getElementById('ecR2').value = c.rubric_scale_2 || '';
    document.getElementById('ecR3').value = c.rubric_scale_3 || '';
    document.getElementById('ecR4').value = c.rubric_scale_4 || '';
    document.getElementById('ecR5').value = c.rubric_scale_5 || '';
    openAlmaModal('editCriteriaModal');
}

function openDeleteCriteria(id, label) {
    document.getElementById('deleteCriteriaForm').action = '<?= base_url('kriteria/delete') ?>/' + id;
    document.getElementById('delCritLabel').textContent = label;
    openAlmaModal('deleteCriteriaModal');
}
</script>
<?= $this->endSection() ?>
