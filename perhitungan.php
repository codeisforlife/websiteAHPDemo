<?php
require 'config.php';
cek_login();

$kriteria = get_kriteria($pdo);
$alternatif = get_alternatif($pdo);
$sin = ahp_sintesis($pdo);

$judul = 'Perhitungan Metode AHP';
require 'layout/header.php';

if (!$sin['lengkap']): ?>
    <div class="alert alert-warning">Data belum lengkap. Pastikan semua perbandingan
        <a href="banding-kriteria.php">kriteria</a> dan <a href="banding-alternatif.php">alternatif</a> sudah diisi.</div>
<?php else: $hk = $sin['kriteria']; ?>

<div class="card">
    <h3>Langkah 1 — Prioritas Kriteria</h3>
    <table>
        <thead><tr><th>Kriteria</th><th>Prioritas (Bobot)</th></tr></thead>
        <tbody>
        <?php foreach ($kriteria as $k): ?>
            <tr><td><?= e($k['kode']) ?> — <?= e($k['nama']) ?></td><td><b><?= angka($hk['prioritas'][$k['id']]) ?></b></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="konsistensi">
        <span>CR Kriteria = <b><?= angka($hk['cr']) ?></b></span>
        <span class="badge-cr <?= $hk['konsisten'] ? 'ok' : 'bad' ?>"><?= $hk['konsisten'] ? '✔ Konsisten' : '✖ Tidak konsisten' ?></span>
    </div>
</div>

<div class="card">
    <h3>Langkah 2 — Prioritas Alternatif pada Tiap Kriteria</h3>
    <div class="table-scroll">
    <table>
        <thead><tr><th>Alternatif</th><?php foreach ($kriteria as $k): ?><th><?= e($k['kode']) ?><br><small><?= e($k['nama']) ?></small></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($alternatif as $a): ?>
            <tr><td><?= e($a['kode']) ?> — <?= e($a['nama']) ?></td>
                <?php foreach ($kriteria as $k): ?>
                    <td><?= angka($sin['per_kriteria'][$k['id']]['prioritas'][$a['id']]) ?></td>
                <?php endforeach; ?></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr><th>CR</th>
            <?php foreach ($kriteria as $k): $h = $sin['per_kriteria'][$k['id']]; ?>
                <th class="<?= $h['konsisten'] ? 'ok' : 'bad' ?>"><?= angka($h['cr']) ?></th>
            <?php endforeach; ?></tr></tfoot>
    </table>
    </div>
</div>

<div class="card">
    <h3>Langkah 3 — Sintesis (Skor Akhir)</h3>
    <p class="muted">Skor = Σ (bobot kriteria × prioritas alternatif pada kriteria)</p>
    <table>
        <thead><tr><th>Alternatif</th><th>Perhitungan</th><th>Skor</th></tr></thead>
        <tbody>
        <?php foreach ($alternatif as $a):
            $bagian = [];
            foreach ($kriteria as $k) {
                $bagian[] = '(' . angka($hk['prioritas'][$k['id']]) . '×' . angka($sin['per_kriteria'][$k['id']]['prioritas'][$a['id']]) . ')';
            } ?>
            <tr><td><?= e($a['kode']) ?> — <?= e($a['nama']) ?></td>
                <td class="small"><?= implode(' + ', $bagian) ?></td>
                <td><b><?= angka($sin['skor'][$a['id']]) ?></b></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <a href="hasil.php" class="btn btn-primary">🏆 Lihat Hasil Ranking</a>
    <a href="premium.php?fitur=Cetak+Laporan+PDF" class="btn btn-locked">🖨️ Cetak Perhitungan 🔒</a>
</div>
<?php endif;
require 'layout/footer.php'; ?>
