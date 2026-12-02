<?php
require 'config.php';
cek_login();

$kriteria = get_kriteria($pdo);
$alternatif = get_alternatif($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $pdo->exec('DELETE FROM banding_alternatif');
    $ins = $pdo->prepare('INSERT INTO banding_alternatif (kriteria_id, baris_id, kolom_id, nilai) VALUES (?,?,?,?)');
    foreach ($_POST['b'] ?? [] as $kritId => $barisArr) {
        foreach ($barisArr as $baris => $kolomArr) {
            foreach ($kolomArr as $kolom => $nilai) {
                $ins->execute([(int)$kritId, (int)$baris, (int)$kolom, (float)$nilai]);
            }
        }
    }
    redirect('banding-alternatif.php', 'Perbandingan alternatif disimpan.');
}

$bAll = get_banding_alternatif($pdo);
$pairs = pasangan($alternatif);

$judul = 'Perbandingan Alternatif per Kriteria';
require 'layout/header.php';
?>
<?php if (count($alternatif) < 2 || count($kriteria) < 1): ?>
    <div class="card"><div class="alert alert-warning">Butuh minimal 1 kriteria dan 2 alternatif.</div></div>
<?php else: ?>
<form method="post">
    <?= csrf_field() ?>
    <?php foreach ($kriteria as $k):
        $b = $bAll[$k['id']] ?? [];
        $h = ahp_hitung($alternatif, $b); ?>
        <div class="card">
            <div class="card-head">
                <h3>Kriteria: <?= e($k['kode']) ?> — <?= e($k['nama']) ?></h3>
                <?php if ($h['lengkap']): ?>
                    <span class="badge-cr <?= $h['konsisten'] ? 'ok' : 'bad' ?>">CR = <?= angka($h['cr']) ?></span>
                <?php endif; ?>
            </div>
            <table>
                <thead><tr><th>Kiri</th><th>Perbandingan</th><th>Kanan</th></tr></thead>
                <tbody>
                <?php foreach ($pairs as [$x, $y]):
                    $val = $b[$x['id']][$y['id']] ?? 1; ?>
                    <tr>
                        <td><b><?= e($x['kode']) ?></b> <?= e($x['nama']) ?></td>
                        <td><?= skala_select("b[{$k['id']}][{$x['id']}][{$y['id']}]", $val) ?></td>
                        <td><b><?= e($y['kode']) ?></b> <?= e($y['nama']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>
    <button class="btn btn-primary">💾 Simpan Semua &amp; Hitung</button>
</form>
<?php endif;
require 'layout/footer.php'; ?>
