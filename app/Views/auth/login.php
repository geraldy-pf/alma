<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke ALMA — Sistem Pemilihan Asisten Laboratorium (GDSS MOORA)</title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/alma-logo-v3b.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/alma.css') ?>">
</head>
<body>
<?php
$flashSuccess = session()->getFlashdata('success');
$flashError   = session()->getFlashdata('error');
?>
<div class="login-page">
    <!-- Left Side: Vector Character Illustration & GDSS Overview -->
    <section class="login-visual-side">
        <div style="display:flex;align-items:center;gap:12px;position:relative;z-index:2;">
            <img src="<?= base_url('assets/img/alma-logo-v3b.svg') ?>" alt="Logo ALMA" style="width:42px;height:42px;border-radius:10px;display:block;box-shadow:0 6px 16px rgba(15,23,42,0.24);border:1.5px solid rgba(255,255,255,0.28);">
            <div>
                <div style="font-size:21px;font-weight:800;letter-spacing:-0.02em;line-height:1.1;display:flex;align-items:center;gap:4px;">
                    <span>ALMA</span><span style="width:6px;height:6px;border-radius:50%;background:#FB923C;display:inline-block;"></span>
                </div>
                <div style="font-size:11.5px;color:rgba(255,255,255,0.75);">Pemilihan Asisten Laboratorium</div>
            </div>
        </div>

        <!-- Custom Academic Laboratory Character Vector Illustration (Inline SVG) -->
        <div class="login-vector-wrap">
            <svg viewBox="0 0 540 390" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:auto;filter:drop-shadow(0 20px 35px rgba(10, 18, 70, 0.28));">
                <!-- Soft Background Card Glass -->
                <rect x="35" y="25" width="470" height="310" rx="26" fill="white" fill-opacity="0.1" stroke="white" stroke-opacity="0.22"/>
                
                <!-- Floating Analytics Board -->
                <rect x="125" y="48" width="290" height="175" rx="16" fill="#FFFFFF"/>
                <rect x="145" y="66" width="95" height="10" rx="5" fill="#E0E7FF"/>
                <circle cx="385" cy="71" r="6" fill="#10B981"/>
                <circle cx="368" cy="71" r="6" fill="#F59E0B"/>

                <!-- MOORA Ranking Bars inside Analytics Board -->
                <rect x="145" y="92" width="38" height="22" rx="6" fill="#FEF3C7"/>
                <text x="157" y="107" fill="#B45309" font-size="11" font-weight="bold" font-family="sans-serif">#1</text>
                <rect x="192" y="97" width="145" height="12" rx="6" fill="#3445DB"/>
                <text x="348" y="107" fill="#0F172A" font-size="11" font-weight="bold" font-family="sans-serif">0.4286</text>

                <rect x="145" y="124" width="38" height="22" rx="6" fill="#EEF2FF"/>
                <text x="157" y="139" fill="#3445DB" font-size="11" font-weight="bold" font-family="sans-serif">#2</text>
                <rect x="192" y="129" width="122" height="12" rx="6" fill="#6366F1"/>
                <text x="348" y="139" fill="#0F172A" font-size="11" font-weight="bold" font-family="sans-serif">0.4123</text>

                <rect x="145" y="156" width="38" height="22" rx="6" fill="#FFEDD5"/>
                <text x="157" y="171" fill="#C2410C" font-size="11" font-weight="bold" font-family="sans-serif">#3</text>
                <rect x="192" y="161" width="102" height="12" rx="6" fill="#818CF8"/>
                <text x="348" y="171" fill="#0F172A" font-size="11" font-weight="bold" font-family="sans-serif">0.3981</text>

                <!-- Borda Consensus Badge Floating Top Right -->
                <g transform="translate(360, 18)">
                    <rect x="0" y="0" width="152" height="46" rx="13" fill="#FFFFFF"/>
                    <circle cx="23" cy="23" r="13" fill="#ECFDF5"/>
                    <path d="M18 23.5L21.5 27L28.5 19.5" stroke="#059669" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <text x="43" y="20" fill="#0F172A" font-size="10.5" font-weight="bold" font-family="sans-serif">Konsensus Borda</text>
                    <text x="43" y="33" fill="#64748B" font-size="9.5" font-family="sans-serif">3 Penilai Teragregasi</text>
                </g>

                <!-- Left Character Vector (Kepala Lab / Lecturer holding tablet) -->
                <g transform="translate(48, 138)">
                    <!-- Body / Lab Blazer -->
                    <path d="M24 128C24 102 42 90 66 90C90 90 108 102 108 128L114 205H18L24 128Z" fill="#1E293B"/>
                    <path d="M52 90L66 135L80 90Z" fill="#F8FAFC"/>
                    <path d="M63 102L66 134L69 102Z" fill="#3445DB"/>
                    <!-- Neck & Head -->
                    <rect x="58" y="72" width="16" height="20" rx="7" fill="#FDBA74"/>
                    <circle cx="66" cy="54" r="24" fill="#FDBA74"/>
                    <!-- Hair & Glasses -->
                    <path d="M42 50C42 32 54 24 68 24C84 24 92 34 90 50C85 41 75 38 64 39C53 40 46 44 42 50Z" fill="#0F172A"/>
                    <rect x="52" y="49" width="11" height="8" rx="3" stroke="#1E293B" stroke-width="2" fill="white" fill-opacity="0.4"/>
                    <rect x="68" y="49" width="11" height="8" rx="3" stroke="#1E293B" stroke-width="2" fill="white" fill-opacity="0.4"/>
                    <line x1="63" y1="53" x2="68" y2="53" stroke="#1E293B" stroke-width="2"/>
                    <path d="M61 65C64 68 69 68 72 65" stroke="#9A3412" stroke-width="2" stroke-linecap="round"/>
                    <!-- Arm pointing to MOORA chart -->
                    <path d="M98 106L138 78" stroke="#1E293B" stroke-width="16" stroke-linecap="round"/>
                    <circle cx="143" cy="74" r="8" fill="#FDBA74"/>
                    <!-- Tablet in left hand -->
                    <rect x="34" y="128" width="44" height="54" rx="7" fill="#38BDF8" stroke="#FFFFFF" stroke-width="2"/>
                </g>

                <!-- Right Character Vector (Dosen / Koordinator Asisten with Laptop) -->
                <g transform="translate(362, 144)">
                    <!-- Body / Academic Cardigan -->
                    <path d="M22 122C22 98 38 86 60 86C82 86 98 98 98 122L104 198H16L22 122Z" fill="#F97316"/>
                    <path d="M47 86L60 120L73 86Z" fill="#FFFFFF"/>
                    <!-- Head & Hijab/Hair -->
                    <path d="M34 54C34 31 46 20 60 20C75 20 87 31 87 54C87 72 79 86 60 86C41 86 34 72 34 54Z" fill="#312E81"/>
                    <circle cx="60" cy="53" r="20" fill="#FED7AA"/>
                    <circle cx="53" cy="51" r="2.3" fill="#1E293B"/>
                    <circle cx="67" cy="51" r="2.3" fill="#1E293B"/>
                    <path d="M55 61C58 64 62 64 65 61" stroke="#9A3412" stroke-width="2" stroke-linecap="round"/>
                    <!-- Laptop -->
                    <rect x="8" y="138" width="68" height="42" rx="6" fill="#E2E8F0" stroke="#FFFFFF" stroke-width="2"/>
                    <circle cx="42" cy="159" r="5" fill="#3445DB"/>
                    <rect x="0" y="180" width="84" height="6" rx="3" fill="#94A3B8"/>
                </g>

                <!-- Bottom Desk Bar -->
                <rect x="24" y="334" width="492" height="12" rx="6" fill="white" fill-opacity="0.28"/>
            </svg>
        </div>

        <div style="position:relative;z-index:2;">
            <div style="display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:999px;background:rgba(255,255,255,0.14);font-size:11.5px;font-weight:600;margin-bottom:12px;">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Multi-Objective Optimization (MOORA)</span>
                <span style="width:4px;height:4px;border-radius:50%;background:rgba(255,255,255,0.7);display:inline-block;"></span>
                <span>Borda Group Voting</span>
            </div>
            <h2 style="font-size:26px;font-weight:800;margin:0 0 8px;letter-spacing:-0.02em;">Asisten terbaik, dari keputusan bersama.</h2>
            <p style="margin:0;font-size:13.5px;color:rgba(255,255,255,0.82);max-width:490px;line-height:1.6;">
                Sistem Pendukung Keputusan Kelompok (GDSS) yang menggabungkan penilaian independen Kepala Laboratorium, Dosen Pengampu Praktikum, dan Koordinator Asisten secara transparan dan akuntabel.
            </p>
        </div>
    </section>

    <!-- Right Side: Login Form & Role Quick-Access -->
    <section class="login-form-side">
        <div class="login-card">
            <div style="margin-bottom:24px;">
                <div class="page-eyebrow" style="color:var(--primary);">WORKSPACE SELEKSI ASISTEN</div>
                <h1 style="font-size:26px;font-weight:800;color:#0F172A;margin:4px 0 6px;letter-spacing:-0.02em;">Selamat datang di ALMA</h1>
                <p style="margin:0;color:#64748B;font-size:13.5px;">Masuk menggunakan akun pengambil keputusan untuk melanjutkan proses seleksi.</p>
            </div>

            <?php if ($flashError): ?>
                <div style="padding:12px 14px;border-radius:11px;background:#FFF1F2;border:1px solid #FECDD3;color:#BE123C;font-size:12.5px;font-weight:500;margin-bottom:16px;">
                    <?= esc($flashError) ?>
                </div>
            <?php endif; ?>

            <?php if ($flashSuccess): ?>
                <div style="padding:12px 14px;border-radius:11px;background:#ECFDF5;border:1px solid #A7F3D0;color:#047857;font-size:12.5px;font-weight:500;margin-bottom:16px;">
                    <?= esc($flashSuccess) ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="post" class="card card-pad" style="margin-bottom:18px;">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label class="form-label" for="identityInput">Username atau Email</label>
                    <input type="text" id="identityInput" name="identity" class="form-control" value="<?= esc(old('identity')) ?>" placeholder="Contoh: kepalalab atau ahmad.rizki@alma.ac.id" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom:18px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <label class="form-label" for="passwordInput" style="margin:0;">Kata Sandi</label>
                        <button type="button" id="togglePassBtn" style="border:none;background:none;color:var(--primary);font-size:11.5px;font-weight:600;cursor:pointer;padding:0;">Tampilkan</button>
                    </div>
                    <input type="password" id="passwordInput" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;padding:11px 18px;font-size:14px;">
                    <span>Masuk ke Workspace</span>
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>

            <!-- Quick Role Fill Helper for Practicum Testing -->
            <?php if (! empty($demoAccounts)): ?>
            <div style="background:#fff;border:1px solid var(--border-light);border-radius:15px;padding:15px 16px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                    <span style="font-size:11.5px;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.05em;">Akses Cepat 3 Role Pengambil Keputusan</span>
                    <span class="badge badge-slate" style="font-size:10.5px;">Klik untuk isi otomatis</span>
                </div>
                <div class="quick-role-grid">
                    <?php foreach ($demoAccounts as $acc): ?>
                        <button type="button" class="quick-role-btn" onclick="fillRoleLogin('<?= esc($acc['username']) ?>', this)">
                            <span style="display:flex;align-items:center;gap:10px;">
                                <span class="avatar-circle avatar-<?= esc($acc['avatar_color'] ?: 'blue') ?>" style="width:32px;height:32px;font-size:11.5px;"><?= esc($acc['initials']) ?></span>
                                <span>
                                    <strong style="display:block;font-size:12.5px;color:#0F172A;"><?= esc($acc['full_name']) ?></strong>
                                    <span style="font-size:11.5px;color:#64748B;"><?= esc($acc['role_name']) ?></span>
                                </span>
                            </span>
                            <span class="badge badge-indigo">@<?= esc($acc['username']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div style="margin-top:8px;font-size:11px;color:#94A3B8;text-align:center;">
                    Password default pengujian: <code>password123</code>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script>
function fillRoleLogin(username, btnEl) {
    document.getElementById('identityInput').value = username;
    document.getElementById('passwordInput').value = 'password123';
    document.querySelectorAll('.quick-role-btn').forEach(function(b) { b.classList.remove('selected'); });
    if (btnEl) btnEl.classList.add('selected');
}

document.getElementById('togglePassBtn').addEventListener('click', function() {
    var input = document.getElementById('passwordInput');
    var isPass = input.type === 'password';
    input.type = isPass ? 'text' : 'password';
    this.textContent = isPass ? 'Sembunyikan' : 'Tampilkan';
});
</script>
</body>
</html>
