<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$canManage = alma_can('can_manage_settings');
?>

<div class="page-header-row">
    <div>
        <div class="page-eyebrow">SELEKSI ASISTEN LABORATORIUM</div>
        <h1 class="page-title">Pengaturan</h1>
        <p class="page-subtitle">Kelola profil akun, matriks wewenang role, dan konfigurasi periode seleksi laboratorium.</p>
    </div>
    <div class="date-pill">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <span><?= esc(indo_date()) ?></span>
    </div>
</div>

<!-- Settings Navigation Tabs -->
<div class="tabs-bar">
    <button type="button" class="tab-btn active" data-tab-group="settings" data-tab-target="tabProfile">Profil & Kata Sandi</button>
    <button type="button" class="tab-btn" data-tab-group="settings" data-tab-target="tabRbac">Hak Akses Role (RBAC)</button>
    <?php if ($canManage): ?>
        <button type="button" class="tab-btn" data-tab-group="settings" data-tab-target="tabPeriods">Periode & Simulasi</button>
        <button type="button" class="tab-btn" data-tab-group="settings" data-tab-target="tabUsers">Manajemen Akun Penilai</button>
    <?php endif; ?>
</div>

<!-- TAB 1: Profil & Kata Sandi -->
<div class="tab-pane active" id="tabProfile" data-tab-pane-group="settings">
    <div class="dash-grid">
        <div class="card card-pad">
            <h3 class="card-title" style="margin-bottom:4px;">Informasi Profil Anda</h3>
            <p class="card-desc" style="margin-bottom:18px;">Data ini ditampilkan pada header workspace, kartu konsensus, dan lembar tanda tangan berita acara.</p>

            <form action="<?= base_url('pengaturan/profile') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap & Gelar *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= esc($currentUser['full_name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Sapaan Dashboard</label>
                        <input type="text" name="greeting_name" class="form-control" value="<?= esc($currentUser['greeting_name'] ?? '') ?>" placeholder="Contoh: Pak Ahmad">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Email Akademik *</label>
                        <input type="email" name="email" class="form-control" value="<?= esc($currentUser['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIP / NIM</label>
                        <input type="text" name="nip_nim" class="form-control" value="<?= esc($currentUser['nip_nim'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Inisial Avatar (Maks 4 Karakter)</label>
                        <input type="text" name="initials" maxlength="4" class="form-control" value="<?= esc($currentUser['initials'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Warna Tema Avatar</label>
                        <select name="avatar_color" class="form-control">
                            <?php foreach (['blue' => 'Biru Royal', 'amber' => 'Amber Hangat', 'indigo' => 'Indigo Ungu', 'emerald' => 'Hijau Emerald', 'rose' => 'Merah Rose'] as $col => $lbl): ?>
                                <option value="<?= $col ?>" <?= ($currentUser['avatar_color'] ?? 'blue') === $col ? 'selected' : '' ?>><?= $lbl ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Profil</button>
            </form>
        </div>

        <div class="card card-pad">
            <h3 class="card-title" style="margin-bottom:4px;">Ubah Kata Sandi</h3>
            <p class="card-desc" style="margin-bottom:18px;">Perbarui kata sandi secara berkala untuk menjaga keamanan keputusan seleksi.</p>

            <form action="<?= base_url('pengaturan/password') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label">Kata Sandi Saat Ini *</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kata Sandi Baru (Minimal 6 karakter) *</label>
                    <input type="password" name="new_password" minlength="6" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Kata Sandi Baru *</label>
                    <input type="password" name="confirm_password" minlength="6" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-outline">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
</div>

<!-- TAB 2: Matriks Hak Akses Role (RBAC) -->
<div class="tab-pane" id="tabRbac" data-tab-pane-group="settings">
    <div class="card">
        <div class="card-header-between">
            <div>
                <h3 class="card-title">Pembagian Wewenang 3 Role Pengambil Keputusan</h3>
                <p class="card-desc">Struktur kolaborasi Group Decision Support System (GDSS) pada laboratorium.</p>
            </div>
            <span class="badge badge-indigo">Role Anda: <?= esc($currentUser['role_name'] ?? '') ?></span>
        </div>
        <div class="table-responsive">
            <table class="alma-table">
                <thead>
                    <tr>
                        <th>Role Pengambil Keputusan</th>
                        <th>Penilaian Individual & MOORA</th>
                        <th>CRUD Kandidat</th>
                        <th>CRUD Kriteria & Bobot</th>
                        <th>Edit Rubrik Kriteria</th>
                        <th>Eksekusi Borda & Publikasi SK</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roles as $r): ?>
                        <tr>
                            <td>
                                <div style="font-weight:700;color:#0F172A;"><?= esc($r['name']) ?></div>
                                <div style="font-size:12px;color:#64748B;max-width:320px;"><?= esc($r['description']) ?></div>
                            </td>
                            <td>
                                <span class="badge badge-emerald">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span>Akses Penuh</span>
                                </span>
                            </td>
                            <td><?= $r['can_crud_candidates'] ? '<span class="badge badge-emerald"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><span>CRUD Penuh</span></span>' : '<span class="badge badge-slate">Lihat Detail</span>' ?></td>
                            <td><?= $r['can_crud_criteria'] ? '<span class="badge badge-emerald"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><span>CRUD & Bobot</span></span>' : '<span class="badge badge-slate">Baca Saja</span>' ?></td>
                            <td><?= $r['can_edit_rubric'] ? '<span class="badge badge-indigo"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><span>Kelola Rubrik</span></span>' : '<span class="badge badge-slate">Baca Acuan</span>' ?></td>
                            <td><?= $r['can_publish_decision'] ? '<span class="badge badge-emerald"><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg><span>Otoritas Penuh</span></span>' : '<span class="badge badge-slate">Lihat Hasil</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($canManage): ?>
<!-- TAB 3: Periode Seleksi & Reset Demo -->
<div class="tab-pane" id="tabPeriods" data-tab-pane-group="settings">
    <div class="dash-grid">
        <div class="card card-pad">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                <div>
                    <h3 class="card-title">Pengaturan Periode Aktif</h3>
                    <p class="card-desc">Ubah nama laboratorium, semester, atau kuota asisten diterima.</p>
                </div>
                <button type="button" class="btn btn-soft btn-sm" data-modal-open="newPeriodModal">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Buat Periode Baru</span>
                </button>
            </div>

            <form action="<?= base_url('pengaturan/period/update/' . (int) ($activePeriod['id'] ?? 1)) ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label">Nama Periode *</label>
                    <input type="text" name="name" class="form-control" value="<?= esc($activePeriod['name'] ?? '') ?>" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Tahun Akademik *</label>
                        <input type="text" name="academic_year" class="form-control" value="<?= esc($activePeriod['academic_year'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-control">
                            <option value="Ganjil" <?= ($activePeriod['semester'] ?? '') === 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
                            <option value="Genap" <?= ($activePeriod['semester'] ?? '') === 'Genap' ? 'selected' : '' ?>>Genap</option>
                        </select>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Laboratorium</label>
                        <input type="text" name="laboratory_name" class="form-control" value="<?= esc($activePeriod['laboratory_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota Asisten Terpilih</label>
                        <input type="number" min="1" max="30" name="quota" class="form-control" value="<?= (int) ($activePeriod['quota'] ?? 4) ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Konfigurasi Periode</button>
            </form>
        </div>

        <div class="card card-pad">
            <h3 class="card-title" style="margin-bottom:4px;">Daftar Periode & Utilitas Demonstrasi</h3>
            <p class="card-desc" style="margin-bottom:16px;">Kelola riwayat periode seleksi atau kembalikan data simulasi awal untuk demonstrasi praktikum.</p>

            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;">
                <?php foreach (($allPeriods ?? []) as $p): ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:11px 14px;border:1px solid var(--border-light);border-radius:11px;">
                        <div>
                            <div style="font-weight:700;font-size:13px;"><?= esc($p['name']) ?></div>
                            <div style="font-size:11.5px;color:#64748B;">Kuota <?= (int) $p['quota'] ?> · Status: <?= ucfirst(esc($p['status'])) ?></div>
                        </div>
                        <?php if ((int) $p['is_active'] === 1): ?>
                            <span class="badge badge-emerald">Utama Aktif</span>
                        <?php else: ?>
                            <form action="<?= base_url('pengaturan/period/activate/' . (int) $p['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline btn-sm">Jadikan Utama</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="padding:16px;border-radius:12px;background:#FFFBEB;border:1px solid #FDE68A;">
                <div style="font-weight:700;font-size:13px;color:#92400E;margin-bottom:4px;">Reset Data Demonstrasi ke Awal</div>
                <p style="font-size:12px;color:#B45309;margin:0 0 12px;">
                    Mengembalikan 8 kandidat, 6 kriteria, serta progres 2 dari 3 penilai selesai (sehingga siap didemonstrasikan saat presentasi tugas).
                </p>
                <button type="button" class="btn btn-outline btn-sm" data-modal-open="resetDemoModal">Reset Simulasi Awal</button>
            </div>
        </div>
    </div>
</div>

<!-- TAB 4: Manajemen Pengguna (3 Role Penilai) -->
<div class="tab-pane" id="tabUsers" data-tab-pane-group="settings">
    <div class="card">
        <div class="card-header-between">
            <div>
                <h3 class="card-title">Daftar Akun Pengambil Keputusan</h3>
                <p class="card-desc">Kelola akun penilai laboratorium serta buka kunci penilaian individual jika diperlukan.</p>
            </div>
            <button type="button" class="btn btn-primary btn-sm" data-modal-open="addUserModal">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                <span>Tambah Akun Penilai</span>
            </button>
        </div>

        <div class="table-responsive">
            <table class="alma-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Username & Email</th>
                        <th>Role</th>
                        <th>Status Penilaian</th>
                        <th>Status Akun</th>
                        <th style="text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span class="avatar-circle avatar-<?= esc($u['avatar_color'] ?: 'blue') ?>"><?= esc($u['initials']) ?></span>
                                    <div>
                                        <div style="font-weight:700;"><?= esc($u['full_name']) ?></div>
                                        <div style="font-size:11.5px;color:#94A3B8;">NIP/ID: <?= esc($u['nip_nim'] ?: '-') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight:600;">@<?= esc($u['username']) ?></div>
                                <div style="font-size:11.5px;color:#64748B;"><?= esc($u['email']) ?></div>
                            </td>
                            <td><span class="badge badge-indigo"><?= esc($u['role_name']) ?></span></td>
                            <td>
                                <?php if (($u['eval_status'] ?? '') === 'selesai'): ?>
                                    <span class="badge badge-emerald">Selesai</span>
                                <?php elseif (($u['eval_status'] ?? '') === 'draft'): ?>
                                    <span class="badge badge-indigo">Draft</span>
                                <?php else: ?>
                                    <span class="badge badge-amber">Belum mengisi</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= (int) $u['is_active'] === 1 ? '<span class="badge badge-emerald">Aktif</span>' : '<span class="badge badge-rose">Nonaktif</span>' ?>
                            </td>
                            <td style="text-align:right;">
                                <div style="display:inline-flex;gap:6px;">
                                    <?php if (($u['eval_status'] ?? '') === 'selesai'): ?>
                                        <form action="<?= base_url('pengaturan/unlock-eval/' . (int) $u['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline btn-sm">Buka Kunci Nilai</button>
                                        </form>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-soft btn-sm"
                                        onclick='openEditUser(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                        Edit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Buat Periode Baru -->
<div class="modal-backdrop" id="newPeriodModal">
    <div class="modal-dialog">
        <form action="<?= base_url('pengaturan/period/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Buat Periode Seleksi Baru</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Periode *</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Semester Genap 2025/2026" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Tahun Akademik *</label>
                        <input type="text" name="academic_year" class="form-control" value="2025/2026" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-control">
                            <option value="Genap">Genap</option>
                            <option value="Ganjil">Ganjil</option>
                        </select>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Laboratorium</label>
                        <input type="text" name="laboratory_name" class="form-control" value="<?= esc($activePeriod['laboratory_name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota Asisten</label>
                        <input type="number" name="quota" class="form-control" value="4" min="1">
                    </div>
                </div>
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                    <input type="checkbox" name="copy_criteria" value="1" checked>
                    <span>Salin 6 kriteria & bobot dari periode saat ini secara otomatis</span>
                </label>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Buat & Aktifkan Periode</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Akun User -->
<div class="modal-backdrop" id="addUserModal">
    <div class="modal-dialog">
        <form action="<?= base_url('pengaturan/users/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Tambah Akun Pengambil Keputusan</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Role Pengambil Keputusan *</label>
                    <select name="role_id" class="form-control" required>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int) $r['id'] ?>"><?= esc($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap & Gelar *</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Sapaan</label>
                        <input type="text" name="greeting_name" class="form-control" placeholder="Pak / Bu / Kak...">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">NIP / NIM</label>
                        <input type="text" name="nip_nim" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Inisial (2-3 Huruf)</label>
                        <input type="text" name="initials" maxlength="4" class="form-control" placeholder="Contoh: RK">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Password Awal *</label>
                        <input type="password" name="password" minlength="6" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Warna Avatar</label>
                        <select name="avatar_color" class="form-control">
                            <option value="blue">Biru</option>
                            <option value="amber">Amber</option>
                            <option value="indigo">Indigo</option>
                            <option value="emerald">Emerald</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Akun User -->
<div class="modal-backdrop" id="editUserModal">
    <div class="modal-dialog">
        <form id="editUserForm" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Edit Akun Pengambil Keputusan</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <select name="role_id" id="euRole" class="form-control">
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= (int) $r['id'] ?>"><?= esc($r['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" name="full_name" id="euName" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nama Sapaan</label>
                        <input type="text" name="greeting_name" id="euGreeting" class="form-control">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" id="euEmail" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIP / NIM</label>
                        <input type="text" name="nip_nim" id="euNip" class="form-control">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Inisial</label>
                        <input type="text" name="initials" id="euInit" maxlength="4" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status Akun</label>
                        <select name="is_active" id="euActive" class="form-control">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Reset Password Baru (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Minimal 6 karakter">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Reset Demo -->
<div class="modal-backdrop" id="resetDemoModal">
    <div class="modal-dialog" style="max-width:440px;">
        <form action="<?= base_url('pengaturan/reset-demo') ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h3 class="modal-title">Reset Data Demonstrasi?</h3>
                <button type="button" class="modal-close-btn" data-modal-close aria-label="Tutup">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="modal-body">
                <p style="margin:0;color:#475569;font-size:13.5px;line-height:1.6;">
                    Seluruh perubahan sementara akan dikembalikan ke data awal (8 kandidat, 6 kriteria, Kepala Lab & Dosen Pengampu selesai menilai, menunggu Koordinator Asisten).
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                <button type="submit" class="btn btn-primary">Ya, Reset Sekarang</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function openEditUser(u) {
    document.getElementById('editUserForm').action = '<?= base_url('pengaturan/users/update') ?>/' + u.id;
    document.getElementById('euRole').value = u.role_id;
    document.getElementById('euName').value = u.full_name || '';
    document.getElementById('euGreeting').value = u.greeting_name || '';
    document.getElementById('euEmail').value = u.email || '';
    document.getElementById('euNip').value = u.nip_nim || '';
    document.getElementById('euInit').value = u.initials || '';
    document.getElementById('euActive').value = u.is_active;
    openAlmaModal('editUserModal');
}
</script>
<?= $this->endSection() ?>
