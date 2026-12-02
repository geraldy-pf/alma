<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$canManageCandidates = alma_can('can_crud_candidates') && ! $isLocked;
$activeCount = count(array_filter($candidates, static fn($c) => $c['status'] === 'aktif'));
?>

<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Data Kandidat</h1>
        <p class="page-subtitle">Kelola proses seleksi secara objektif dan transparan.</p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="date-pill">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span><?= esc(indo_date()) ?></span>
        </div>
        <?php if ($canManageCandidates): ?>
            <button type="button" class="btn btn-primary" data-modal-open="addCandidateModal">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Tambah Kandidat</span>
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header-between">
        <div>
            <h2 class="card-title">Daftar Kandidat</h2>
            <p class="card-desc"><?= (int) $activeCount ?> calon asisten aktif · <?= esc($activePeriod['name'] ?? '') ?></p>
        </div>

        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <div class="search-input-wrap">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" class="form-control" placeholder="Cari nama kandidat atau NIM..." data-table-search="candidatesTable">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="alma-table" id="candidatesTable">
            <thead>
                <tr>
                    <th style="width:90px;">ID</th>
                    <th>Nama Kandidat</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>IPK / Sem</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($candidates)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:36px;color:#94A3B8;">Belum ada data kandidat pada periode ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($candidates as $cand): ?>
                        <tr data-searchable>
                            <td style="font-weight:600;color:#475569;"><?= esc($cand['code']) ?></td>
                            <td>
                                <div style="font-weight:700;color:#0F172A;"><?= esc($cand['full_name']) ?></div>
                                <?php if (! empty($cand['preferred_courses'])): ?>
                                    <div style="font-size:11.5px;color:#94A3B8;"><?= esc($cand['preferred_courses']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td style="font-variant-numeric:tabular-nums;color:#334155;"><?= esc($cand['nim']) ?></td>
                            <td><?= esc($cand['study_program']) ?></td>
                            <td>
                                <span style="font-weight:700;"><?= number_format((float) $cand['ipk'], 2) ?></span>
                                <span style="color:#94A3B8;font-size:12px;">· Sem <?= (int) $cand['semester'] ?></span>
                            </td>
                            <td>
                                <?php if ($cand['status'] === 'aktif'): ?>
                                    <span class="badge badge-emerald">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-slate">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex;gap:6px;">
                                    <button type="button" class="btn btn-outline btn-sm"
                                        onclick='showCandidateDetail(<?= json_encode($cand, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                        Detail
                                    </button>
                                    <?php if ($canManageCandidates): ?>
                                        <button type="button" class="btn btn-soft btn-sm"
                                            onclick='openEditCandidate(<?= json_encode($cand, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            Edit
                                        </button>
                                        <button type="button" class="btn btn-danger-soft btn-sm"
                                            onclick='openDeleteCandidate(<?= (int) $cand["id"] ?>, <?= json_encode($cand["full_name"] . " (" . $cand["code"] . ")") ?>)'>
                                            Hapus
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="empty-search-row" style="display:none;">
                        <td colspan="7" style="text-align:center;padding:28px;color:#94A3B8;">Tidak ada kandidat yang cocok dengan kata kunci pencarian.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (! alma_can('can_crud_candidates')): ?>
        <div style="padding:14px 24px;border-top:1px solid var(--border-light);">
            <div class="info-banner">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M12 16v-4m0-4h.01"/></svg>
                <span>Role Anda (<strong><?= esc($currentUser['role_name'] ?? '') ?></strong>) memiliki akses tinjau profil akademik kandidat. Pengelolaan CRUD daftar kandidat dilakukan oleh <strong>Koordinator Asisten Laboratorium</strong> dan <strong>Kepala Laboratorium</strong>.</span>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal 1: Detail Kandidat -->
<div class="modal-backdrop" id="detailCandidateModal">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 class="modal-title" id="detCandTitle">Profil Kandidat</h3>
            <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <div style="display:flex;align-items:center;gap:14px;padding-bottom:16px;margin-bottom:16px;border-bottom:1px solid var(--border-light);">
                <div class="avatar-circle avatar-blue" style="width:48px;height:48px;font-size:15px;" id="detCandCode">K01</div>
                <div>
                    <div style="font-size:16px;font-weight:800;color:#0F172A;" id="detCandName">-</div>
                    <div style="font-size:12.5px;color:#64748B;" id="detCandSub">-</div>
                </div>
            </div>
            <div class="form-grid-2" style="margin-bottom:12px;">
                <div style="background:#F8FAFC;padding:12px;border-radius:10px;">
                    <div style="font-size:11px;color:#94A3B8;font-weight:600;">IPK KUMULATIF</div>
                    <div style="font-size:18px;font-weight:800;color:var(--primary);" id="detCandIpk">-</div>
                </div>
                <div style="background:#F8FAFC;padding:12px;border-radius:10px;">
                    <div style="font-size:11px;color:#94A3B8;font-weight:600;">SEMESTER / STATUS</div>
                    <div style="font-size:15px;font-weight:700;color:#0F172A;" id="detCandSem">-</div>
                </div>
            </div>
            <div class="form-group">
                <div class="form-label">Kontak Kandidat</div>
                <div style="font-size:13px;color:#475569;" id="detCandContact">-</div>
            </div>
            <div class="form-group">
                <div class="form-label">Mata Kuliah Praktikum Diminati</div>
                <div style="font-size:13px;color:#475569;" id="detCandCourses">-</div>
            </div>
            <div class="form-group" style="margin-bottom:0;">
                <div class="form-label">Catatan Portofolio & Wawancara Awal</div>
                <div style="font-size:13px;color:#475569;background:#F8FAFC;padding:12px;border-radius:10px;" id="detCandNotes">-</div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="<?= base_url('penilaian-individual') ?>" class="btn btn-soft">Buka Penilaian Individual</a>
            <button type="button" class="btn btn-outline" data-modal-close>Tutup</button>
        </div>
    </div>
</div>

<?php if ($canManageCandidates): ?>
<!-- Modal 2: Tambah Kandidat -->
<div class="modal-backdrop" id="addCandidateModal">
    <div class="modal-dialog modal-lg">
        <form action="<?= base_url('kandidat/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Tambah Kandidat Asisten Baru</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            </div>
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Kode Kandidat *</label>
                        <input type="text" name="code" class="form-control" value="<?= esc($nextCode) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIM *</label>
                        <input type="text" name="nim" class="form-control" placeholder="Contoh: 2210511018" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap Kandidat *</label>
                        <input type="text" name="full_name" class="form-control" placeholder="Nama lengkap mahasiswa" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Program Studi *</label>
                        <select name="study_program" class="form-control">
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Ilmu Komputer">Ilmu Komputer</option>
                            <option value="Sains Data">Sains Data</option>
                        </select>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">IPK Terakhir (Skala 4.00) *</label>
                        <input type="number" step="0.01" min="0" max="4" name="ipk" class="form-control" value="3.75" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Semester Saat Ini *</label>
                        <input type="number" min="1" max="14" name="semester" class="form-control" value="5" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Email Mahasiswa</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@student.ac.id">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. WhatsApp / Telepon</label>
                        <input type="text" name="phone" class="form-control" placeholder="0812xxxxxxxx">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Mata Kuliah Praktikum Pilihan</label>
                        <input type="text" name="preferred_courses" class="form-control" placeholder="Contoh: Praktikum SI, Basis Data">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status Seleksi</label>
                        <select name="status" class="form-control">
                            <option value="aktif">Aktif (Diikutkan perhitungan MOORA)</option>
                            <option value="nonaktif">Nonaktif / Gugur Berkas</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Catatan Pengalaman / Verifikasi Administrasi</label>
                    <textarea name="experience_notes" rows="2" class="form-control" placeholder="Ringkasan prestasi atau catatan berkas kandidat..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Kandidat</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Edit Kandidat -->
<div class="modal-backdrop" id="editCandidateModal">
    <div class="modal-dialog modal-lg">
        <form id="editCandidateForm" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Edit Data Kandidat</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            </div>
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Kode Kandidat *</label>
                        <input type="text" name="code" id="edCode" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIM *</label>
                        <input type="text" name="nim" id="edNim" class="form-control" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap Kandidat *</label>
                        <input type="text" name="full_name" id="edName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Program Studi *</label>
                        <select name="study_program" id="edProdi" class="form-control">
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Ilmu Komputer">Ilmu Komputer</option>
                            <option value="Sains Data">Sains Data</option>
                        </select>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">IPK Terakhir *</label>
                        <input type="number" step="0.01" min="0" max="4" name="ipk" id="edIpk" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Semester *</label>
                        <input type="number" min="1" max="14" name="semester" id="edSemester" class="form-control" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edEmail" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" id="edPhone" class="form-control">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Mata Kuliah Praktikum Pilihan</label>
                        <input type="text" name="preferred_courses" id="edCourses" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status Seleksi</label>
                        <select name="status" id="edStatus" class="form-control">
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Catatan Pengalaman / Administrasi</label>
                    <textarea name="experience_notes" id="edNotes" rows="2" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 4: Konfirmasi Hapus Kandidat -->
<div class="modal-backdrop" id="deleteCandidateModal">
    <div class="modal-dialog" style="max-width:440px;">
        <form id="deleteCandidateForm" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Hapus Kandidat</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            </div>
            <div class="modal-body">
                <p style="margin:0;color:#475569;font-size:13.5px;line-height:1.6;">
                    Apakah Anda yakin ingin menghapus kandidat <strong id="delCandLabel" style="color:#0F172A;"></strong>? Seluruh skor penilaian terkait kandidat ini juga akan dihapus secara otomatis.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-danger-soft" style="background:#E11D48;color:#fff;border-color:#E11D48;">Ya, Hapus Kandidat</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function showCandidateDetail(c) {
    document.getElementById('detCandCode').textContent = c.code;
    document.getElementById('detCandName').textContent = c.full_name;
    document.getElementById('detCandSub').textContent = c.nim + ' · ' + c.study_program;
    document.getElementById('detCandIpk').textContent = parseFloat(c.ipk).toFixed(2);
    document.getElementById('detCandSem').textContent = 'Semester ' + c.semester + ' · ' + (c.status === 'aktif' ? 'Aktif' : 'Nonaktif');
    document.getElementById('detCandContact').textContent = (c.email || '-') + '  |  ' + (c.phone || '-');
    document.getElementById('detCandCourses').textContent = c.preferred_courses || '-';
    document.getElementById('detCandNotes').textContent = c.experience_notes || 'Belum ada catatan tambahan.';
    openAlmaModal('detailCandidateModal');
}

function openEditCandidate(c) {
    document.getElementById('editCandidateForm').action = '<?= base_url('kandidat/update') ?>/' + c.id;
    document.getElementById('edCode').value = c.code || '';
    document.getElementById('edNim').value = c.nim || '';
    document.getElementById('edName').value = c.full_name || '';
    document.getElementById('edProdi').value = c.study_program || '';
    document.getElementById('edIpk').value = c.ipk || '3.75';
    document.getElementById('edSemester').value = c.semester || '5';
    document.getElementById('edEmail').value = c.email || '';
    document.getElementById('edPhone').value = c.phone || '';
    document.getElementById('edCourses').value = c.preferred_courses || '';
    document.getElementById('edStatus').value = c.status || 'aktif';
    document.getElementById('edNotes').value = c.experience_notes || '';
    openAlmaModal('editCandidateModal');
}

function openDeleteCandidate(id, label) {
    document.getElementById('deleteCandidateForm').action = '<?= base_url('kandidat/delete') ?>/' + id;
    document.getElementById('delCandLabel').textContent = label;
    openAlmaModal('deleteCandidateModal');
}
</script>
<?= $this->endSection() ?>
