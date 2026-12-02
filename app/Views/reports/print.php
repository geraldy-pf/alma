<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Seleksi Asisten Laboratorium — <?= esc($activePeriod['name'] ?? 'ALMA') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/alma-logo-v3b.svg') ?>">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0F172A;
            margin: 0;
            padding: 28px 36px;
            font-size: 12.5px;
            line-height: 1.5;
        }
        .no-print-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #EEF2FF;
            border: 1px solid #C7D2FE;
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 24px;
        }
        .print-btn {
            background: #3445DB;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .doc-header {
            text-align: center;
            border-bottom: 2.5px solid #0F172A;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .doc-header h1 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 0.03em; }
        .doc-header h2 { margin: 4px 0; font-size: 14px; font-weight: 600; color: #334155; }
        .doc-header p { margin: 2px 0 0; font-size: 11.5px; color: #64748B; }
        h3 { font-size: 13.5px; margin: 20px 0 8px; color: #0F172A; border-left: 3.5px solid #3445DB; padding-left: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #CBD5E1; padding: 7px 10px; text-align: left; }
        th { background: #F8FAFC; font-size: 11.5px; font-weight: 700; }
        .sig-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 38px;
            text-align: center;
        }
        .sig-space { height: 64px; }
        @media print {
            .no-print-bar { display: none !important; }
            body { padding: 10px; }
        }
    </style>
</head>
<body>

<div class="no-print-bar">
    <div><strong>Pratinjau Cetak Berita Acara ALMA</strong> — Gunakan dialog cetak browser untuk mencetak ke kertas A4 atau Simpan sebagai PDF.</div>
    <div style="display:flex;gap:8px;">
        <button type="button" class="print-btn" onclick="window.print()">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 6 2 18 2 18 9"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>
</div>

<div class="doc-header">
    <div style="margin-bottom:8px;">
        <img src="<?= base_url('assets/img/alma-logo-v3b.svg') ?>" alt="Logo ALMA" style="width:42px;height:42px;border-radius:9px;">
    </div>
    <h1>BERITA ACARA & RINGKASAN SELEKSI ASISTEN LABORATORIUM</h1>
    <h2><?= esc($activePeriod['laboratory_name'] ?? 'Laboratorium Sistem Informasi') ?> — <?= esc($activePeriod['name'] ?? '') ?></h2>
    <p>Sistem Pendukung Keputusan Kelompok (GDSS) Metode MOORA & Borda Voting · Dicetak pada <?= esc(indo_date()) ?></p>
    <?php if (! empty($activePeriod['decision_number'])): ?>
        <p><strong>Nomor Dokumen: <?= esc($activePeriod['decision_number']) ?></strong></p>
    <?php endif; ?>
</div>

<h3>1. Kriteria dan Bobot Penilaian</h3>
<table>
    <thead>
        <tr>
            <th style="width:65px;">Kode</th>
            <th>Nama Kriteria</th>
            <th style="width:90px;">Bobot</th>
            <th style="width:90px;">Atribut</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($criteria as $c): ?>
            <tr>
                <td><?= esc($c['code']) ?></td>
                <td><strong><?= esc($c['name']) ?></strong></td>
                <td><?= rtrim(rtrim(number_format((float) $c['weight'], 2, '.', ''), '0'), '.') ?>%</td>
                <td><?= strtoupper(esc($c['attribute'])) ?></td>
                <td><?= esc($c['description'] ?: '-') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>2. Rekapitulasi Nilai Optimasi MOORA Masing-Masing Penilai</h3>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>NIM</th>
            <th>Nama Kandidat</th>
            <?php foreach ($dms as $dm): ?>
                <th><?= esc($dm['role_name']) ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($candidates as $cand): ?>
            <?php if ($cand['status'] !== 'aktif') continue; ?>
            <?php $cid = (int) $cand['id']; ?>
            <tr>
                <td><?= esc($cand['code']) ?></td>
                <td><?= esc($cand['nim']) ?></td>
                <td><strong><?= esc($cand['full_name']) ?></strong></td>
                <?php foreach ($dms as $dm): ?>
                    <?php
                    $found = null;
                    foreach (($mooraPerDm[(int) $dm['id']]['rankings'] ?? []) as $mr) {
                        if ((int) $mr['candidate_id'] === $cid) {
                            $found = $mr;
                            break;
                        }
                    }
                    ?>
                    <td><?= $found ? number_format((float) $found['optimization_value'], 4) . ' (Rank #' . $found['rank_position'] . ')' : 'Belum menilai' ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>3. Hasil Akhir Konsensus Borda & Status Keputusan</h3>
<?php if (empty($bordaResults)): ?>
    <p><em>Konsensus Borda belum dijalankan pada saat laporan ini dicetak.</em></p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th style="width:80px;">Peringkat</th>
                <th>Kode & NIM</th>
                <th>Nama Kandidat</th>
                <th>Total Poin Borda</th>
                <th>Bobot Borda</th>
                <th>Rata-rata MOORA</th>
                <th>Status Keputusan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bordaResults as $br): ?>
                <tr>
                    <td><strong>#<?= (int) $br['final_rank'] ?></strong></td>
                    <td><?= esc($br['code']) ?> / <?= esc($br['nim']) ?></td>
                    <td><strong><?= esc($br['full_name']) ?></strong></td>
                    <td><?= number_format((float) $br['total_borda_points'], 0) ?> poin</td>
                    <td><?= number_format((float) $br['borda_weight_score'], 4) ?></td>
                    <td><?= number_format((float) $br['avg_moora_score'], 4) ?></td>
                    <td><strong><?= strtoupper(str_replace('_', ' ', esc($br['decision_status']))) ?></strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<div class="sig-grid">
    <?php foreach ($dms as $dm): ?>
        <div>
            <div><?= esc($dm['role_name']) ?></div>
            <div class="sig-space"></div>
            <div><strong><u><?= esc($dm['full_name']) ?></u></strong></div>
            <div style="font-size:11px;color:#475569;">ID/NIP: <?= esc($dm['nip_nim'] ?: '-') ?></div>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>
