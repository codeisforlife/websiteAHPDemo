<?php
require 'config.php';
cek_login();

$kriteria = get_kriteria($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $pdo->exec('DELETE FROM banding_kriteria');
    $ins = $pdo->prepare('INSERT INTO banding_kriteria (baris_id, kolom_id, nilai) VALUES (?,?,?)');
    foreach ($_POST['b'] ?? [] as $baris => $kolomArr) {
        foreach ($kolomArr as $kolom => $nilai) {
            $ins->execute([(int)$baris, (int)$kolom, (float)$nilai]);
        }
    }
    redirect('banding-kriteria.php', 'Perbandingan kriteria disimpan.');
}

$banding = get_banding_kriteria($pdo);
$hasil = ahp_hitung($kriteria, $banding);
$pairs = pasangan($kriteria);

$judul = 'Perbandingan Berpasangan Kriteria';
require 'layout/header.php';
?>
<div class="card">
    <h3>Input Perbandingan</h3>
    <p class="muted">Bandingkan tiap pasang kriteria memakai skala Saaty (1–9).
        <b>KIRI</b> = kriteria kiri, <b>KANAN</b> = kriteria kanan.</p>
    <?php if (count($kriteria) < 2): ?>
        <div class="alert alert-warning">Tambahkan minimal 2 kriteria dulu.</div>
    <?php else: ?>
        <form method="post">
            <?= csrf_field() ?>
            <table>
                <thead><tr><th>Kiri</th><th>Perbandingan</th><th>Kanan</th></tr></thead>
                <tbody>
                <?php foreach ($pairs as [$a, $b]):
                    $val = $banding[$a['id']][$b['id']] ?? 1; ?>
                    <tr>
                        <td><b><?= e($a['kode']) ?></b> <?= e($a['nama']) ?></td>
                        <td><?= skala_select("b[{$a['id']}][{$b['id']}]", $val) ?></td>
                        <td><b><?= e($b['kode']) ?></b> <?= e($b['nama']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button class="btn btn-primary">💾 Simpan &amp; Hitung</button>
        </form>
    <?php endif; ?>
</div>

<?php if ($hasil['lengkap'] && $hasil['n'] >= 2): ?>
<div class="card">
    <h3>Matriks Perbandingan &amp; Prioritas Kriteria</h3>
    <div class="table-scroll">
    <table class="matrix">
        <thead><tr><th></th><?php foreach ($kriteria as $k): ?><th><?= e($k['kode']) ?></th><?php endforeach; ?><th class="hl">Prioritas</th></tr></thead>
        <tbody>
        <?php foreach ($kriteria as $i): ?>
            <tr><th><?= e($i['kode']) ?></th>
                <?php foreach ($kriteria as $j): ?><td><?= angka($hasil['matriks'][$i['id']][$j['id']], 3) ?></td><?php endforeach; ?>
                <td class="hl"><b><?= angka($hasil['prioritas'][$i['id']]) ?></b></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr><th>Σ</th><?php foreach ($kriteria as $j): ?><th><?= angka($hasil['kolom_sum'][$j['id']], 3) ?></th><?php endforeach; ?><th class="hl">1</th></tr></tfoot>
    </table>
    </div>
    <div class="konsistensi">
        <span>λmax = <b><?= angka($hasil['lambda'], 3) ?></b></span>
        <span>CI = <b><?= angka($hasil['ci']) ?></b></span>
        <span>RI = <b><?= angka($hasil['ri'], 2) ?></b></span>
        <span>CR = <b><?= angka($hasil['cr']) ?></b></span>
        <span class="badge-cr <?= $hasil['konsisten'] ? 'ok' : 'bad' ?>">
            <?= $hasil['konsisten'] ? '✔ Konsisten (CR ≤ 0,1)' : '✖ Tidak konsisten (CR > 0,1)' ?></span>
    </div>
    <?php if (!$hasil['konsisten']): ?>
        <div class="alert alert-warning" style="margin-top:12px">Perbandingan belum konsisten. Perbaiki nilai perbandingan agar CR ≤ 0,1.</div>
    <?php endif; ?>
</div>
<?php endif;
require 'layout/footer.php'; ?>
