<?php
require 'config.php';
cek_login();

$kriteria = get_kriteria($pdo);
$alternatif = get_alternatif($pdo);
$sin = ahp_sintesis($pdo);
$terbaik = $sin['lengkap'] ? $sin['ranking'][0] : null;
$crk = $sin['kriteria']['cr'] ?? null;

$judul = 'Dashboard';
require 'layout/header.php';
?>
<div class="cards">
    <div class="card stat">
        <span>Kriteria</span>
        <b><?= count($kriteria) ?> <small>/ <?= DEMO_MAX_KRITERIA ?></small></b>
    </div>
    <div class="card stat">
        <span>Alternatif</span>
        <b><?= count($alternatif) ?> <small>/ <?= DEMO_MAX_ALTERNATIF ?></small></b>
    </div>
    <div class="card stat">
        <span>Peringkat 1</span>
        <b class="sm"><?= $terbaik ? e($terbaik['nama']) : '-' ?></b>
    </div>
    <div class="card stat">
        <span>CR Kriteria</span>
        <b><?= $crk !== null ? angka($crk) : '-' ?>
            <?php if ($crk !== null): ?><small class="<?= $crk <= 0.1 ? 'ok' : 'bad' ?>"><?= $crk <= 0.1 ? 'konsisten' : 'tidak' ?></small><?php endif; ?></b>
    </div>
</div>

<div class="card">
    <h3>Tentang Metode AHP</h3>
    <p><b>Analytical Hierarchy Process (AHP)</b> adalah metode SPK yang memecah masalah ke dalam hirarki
        tujuan, kriteria, dan alternatif, lalu menentukan prioritas lewat <b>perbandingan berpasangan</b>.</p>
    <ol>
        <li>Menyusun kriteria dan alternatif.</li>
        <li>Membandingkan kriteria satu sama lain (skala Saaty 1–9) → bobot prioritas kriteria.</li>
        <li>Membandingkan alternatif pada tiap kriteria → prioritas alternatif.</li>
        <li>Uji konsistensi: <code>CI = (λmax − n) / (n − 1)</code>, <code>CR = CI / RI</code>. Valid jika <b>CR ≤ 0,1</b>.</li>
        <li>Sintesis: skor = Σ (bobot kriteria × prioritas alternatif). Skor terbesar = terbaik.</li>
    </ol>
</div>

<div class="card promo">
    <h3>⭐ Batasan Versi Demo</h3>
    <ul>
        <li>Maksimal <b><?= DEMO_MAX_KRITERIA ?> kriteria</b> dan <b><?= DEMO_MAX_ALTERNATIF ?> alternatif</b>.</li>
        <li>Edit data, cetak PDF, export Excel, grafik, manajemen user &amp; riwayat periode <b>dikunci</b>.</li>
    </ul>
    <a class="btn btn-wa" href="<?= link_wa() ?>" target="_blank">💬 Unlock Versi Full via WhatsApp</a>
    <a class="btn btn-outline" href="premium.php">Lihat Perbandingan Fitur</a>
</div>
<?php require 'layout/footer.php'; ?>
