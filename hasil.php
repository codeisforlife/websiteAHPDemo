<?php
require 'config.php';
cek_login();

$sin = ahp_sintesis($pdo);

$judul = 'Hasil Perangkingan';
require 'layout/header.php';

if (!$sin['lengkap']): ?>
    <div class="alert alert-warning">Data belum lengkap. Lengkapi perbandingan di menu
        <a href="banding-kriteria.php">Banding Kriteria</a> dan <a href="banding-alternatif.php">Banding Alternatif</a>.</div>
<?php else: $top = $sin['ranking'][0]; $maks = $top['skor'] ?: 1; ?>

<div class="card winner">
    <div class="trophy">🏆</div>
    <div>
        <span class="muted">Rekomendasi Terbaik</span>
        <h2><?= e($top['kode']) ?> — <?= e($top['nama']) ?></h2>
        <span>Skor akhir = <b><?= angka($top['skor']) ?></b></span>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <h3>Tabel Ranking</h3>
        <div>
            <a href="premium.php?fitur=Cetak+Laporan+PDF" class="btn btn-sm btn-locked">🖨️ Cetak PDF 🔒</a>
            <a href="premium.php?fitur=Export+Excel" class="btn btn-sm btn-locked">📊 Export Excel 🔒</a>
            <a href="premium.php?fitur=Grafik+Hasil" class="btn btn-sm btn-locked">📈 Grafik 🔒</a>
        </div>
    </div>
    <table>
        <thead><tr><th width="80">Ranking</th><th>Kode</th><th>Nama Alternatif</th><th>Skor</th><th>Keterangan</th></tr></thead>
        <tbody>
        <?php foreach ($sin['ranking'] as $i => $r): ?>
            <tr class="<?= $i == 0 ? 'row-top' : '' ?>">
                <td class="center"><span class="rank">#<?= $i + 1 ?></span></td>
                <td><?= e($r['kode']) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><b><?= angka($r['skor']) ?></b>
                    <div class="bar"><span style="width:<?= round($r['skor'] / $maks * 100, 1) ?>%"></span></div></td>
                <td><?= $i == 0 ? '<span class="badge-cr ok">Direkomendasikan</span>' : '-' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p class="muted small">Catatan: hasil hanya valid bila seluruh CR ≤ 0,1. Cek konsistensi di menu Perhitungan.</p>
</div>
<?php endif;
require 'layout/footer.php'; ?>
