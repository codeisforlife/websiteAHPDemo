<?php

function e($str)
{
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function cek_login()
{
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function redirect($url, $pesan = null, $tipe = 'success')
{
    if ($pesan) {
        $_SESSION['flash'] = ['pesan' => $pesan, 'tipe' => $tipe];
    }
    header('Location: ' . $url);
    exit;
}

function flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="alert alert-' . e($f['tipe']) . '">' . $f['pesan'] . '</div>';
    }
    return '';
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function cek_csrf()
{
    if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? null)) {
        die('Token tidak valid. Silakan muat ulang halaman.');
    }
}

function link_wa($pesan = 'Halo SUKIDEV, saya mau unlock versi full aplikasi SPK Metode AHP')
{
    return 'https://wa.me/' . SUKIDEV_WA . '?text=' . rawurlencode($pesan);
}

function menu_terkunci($label, $fitur)
{
    return '<a href="premium.php?fitur=' . urlencode($fitur) . '" class="locked">' . e($label) . ' <span class="lock">🔒</span></a>';
}

function pesan_limit($jenis, $max)
{
    return "Versi DEMO hanya bisa menyimpan maksimal <b>$max $jenis</b>. " .
        '<a href="' . link_wa() . '" target="_blank">Hubungi SUKIDEV</a> untuk unlock tanpa batas.';
}

function angka($n, $d = 4)
{
    return rtrim(rtrim(number_format((float)$n, $d, ',', '.'), '0'), ',');
}

/* ================== DATA ================== */

function get_kriteria($pdo)
{
    return $pdo->query('SELECT * FROM kriteria ORDER BY kode')->fetchAll();
}

function get_alternatif($pdo)
{
    return $pdo->query('SELECT * FROM alternatif ORDER BY kode')->fetchAll();
}

/** Perbandingan kriteria => [baris_id][kolom_id] = nilai */
function get_banding_kriteria($pdo)
{
    $b = [];
    foreach ($pdo->query('SELECT * FROM banding_kriteria') as $r) {
        $b[$r['baris_id']][$r['kolom_id']] = (float)$r['nilai'];
    }
    return $b;
}

/** Perbandingan alternatif per kriteria => [kriteria_id][baris_id][kolom_id] = nilai */
function get_banding_alternatif($pdo)
{
    $b = [];
    foreach ($pdo->query('SELECT * FROM banding_alternatif') as $r) {
        $b[$r['kriteria_id']][$r['baris_id']][$r['kolom_id']] = (float)$r['nilai'];
    }
    return $b;
}

/* ================== SKALA SAATY ================== */

function skala_opsi()
{
    // nilai => label (dari sudut pandang item KIRI vs KANAN)
    return [
        '9'        => 'KIRI mutlak lebih penting (9)',
        '7'        => 'KIRI sangat lebih penting (7)',
        '5'        => 'KIRI lebih penting (5)',
        '3'        => 'KIRI sedikit lebih penting (3)',
        '2'        => 'KIRI sedikit di atas (2)',
        '1'        => 'Sama penting (1)',
        '0.5'      => 'KANAN sedikit di atas (2)',
        '0.333333' => 'KANAN sedikit lebih penting (1/3)',
        '0.2'      => 'KANAN lebih penting (1/5)',
        '0.142857' => 'KANAN sangat lebih penting (1/7)',
        '0.111111' => 'KANAN mutlak lebih penting (1/9)',
    ];
}

function skala_select($name, $selected = 1)
{
    $h = '<select name="' . e($name) . '">';
    foreach (skala_opsi() as $val => $label) {
        $sel = abs((float)$val - (float)$selected) < 0.001 ? ' selected' : '';
        $h .= '<option value="' . $val . '"' . $sel . '>' . e($label) . '</option>';
    }
    return $h . '</select>';
}

/* ================== PERHITUNGAN AHP ================== */

function ahp_ri($n)
{
    $ri = [1 => 0, 2 => 0, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49];
    return $ri[$n] ?? 1.49;
}

/**
 * Hitung prioritas (eigenvector) dari matriks perbandingan berpasangan.
 * Metode: normalisasi kolom lalu rata-rata baris.
 * Mengembalikan matriks penuh, jumlah kolom, prioritas, lambda max, CI, CR, konsisten.
 */
function ahp_hitung($items, $banding)
{
    $ids = array_column($items, 'id');
    $n = count($ids);
    $out = ['n' => $n, 'matriks' => [], 'kolom_sum' => [], 'prioritas' => [],
        'lambda' => 0, 'ci' => 0, 'ri' => ahp_ri($n), 'cr' => 0, 'konsisten' => true, 'lengkap' => true];

    if ($n === 0) {
        $out['lengkap'] = false;
        return $out;
    }

    // Bangun matriks penuh
    foreach ($ids as $i) {
        foreach ($ids as $j) {
            if ($i == $j) {
                $out['matriks'][$i][$j] = 1.0;
            } elseif (isset($banding[$i][$j])) {
                $out['matriks'][$i][$j] = $banding[$i][$j];
            } elseif (isset($banding[$j][$i]) && $banding[$j][$i] != 0) {
                $out['matriks'][$i][$j] = 1 / $banding[$j][$i];
            } else {
                $out['lengkap'] = false;
                $out['matriks'][$i][$j] = 1.0;
            }
        }
    }

    // Jumlah tiap kolom
    foreach ($ids as $j) {
        $s = 0;
        foreach ($ids as $i) $s += $out['matriks'][$i][$j];
        $out['kolom_sum'][$j] = $s;
    }

    // Prioritas = rata-rata baris dari matriks ternormalisasi
    foreach ($ids as $i) {
        $s = 0;
        foreach ($ids as $j) {
            $s += $out['kolom_sum'][$j] > 0 ? $out['matriks'][$i][$j] / $out['kolom_sum'][$j] : 0;
        }
        $out['prioritas'][$i] = $s / $n;
    }

    // Lambda max, CI, CR
    $lambda = 0;
    foreach ($ids as $j) $lambda += $out['kolom_sum'][$j] * $out['prioritas'][$j];
    $out['lambda'] = $lambda;
    $out['ci'] = $n > 1 ? ($lambda - $n) / ($n - 1) : 0;
    $out['cr'] = $out['ri'] > 0 ? $out['ci'] / $out['ri'] : 0;
    $out['konsisten'] = $out['cr'] <= 0.1;

    return $out;
}

/** Sintesis akhir: skor alternatif = Σ (prioritas kriteria × prioritas alternatif pd kriteria itu) */
function ahp_sintesis($pdo)
{
    $kriteria = get_kriteria($pdo);
    $alternatif = get_alternatif($pdo);

    $res = ['lengkap' => true, 'kriteria' => null, 'per_kriteria' => [], 'skor' => [], 'ranking' => []];

    if (!$kriteria || !$alternatif) {
        $res['lengkap'] = false;
        return $res;
    }

    $res['kriteria'] = ahp_hitung($kriteria, get_banding_kriteria($pdo));
    if (!$res['kriteria']['lengkap']) $res['lengkap'] = false;

    $bAlt = get_banding_alternatif($pdo);
    foreach ($kriteria as $k) {
        $h = ahp_hitung($alternatif, $bAlt[$k['id']] ?? []);
        if (!$h['lengkap']) $res['lengkap'] = false;
        $res['per_kriteria'][$k['id']] = $h;
    }

    foreach ($alternatif as $a) {
        $skor = 0;
        foreach ($kriteria as $k) {
            $wk = $res['kriteria']['prioritas'][$k['id']] ?? 0;
            $wa = $res['per_kriteria'][$k['id']]['prioritas'][$a['id']] ?? 0;
            $skor += $wk * $wa;
        }
        $res['skor'][$a['id']] = $skor;
    }

    $rank = [];
    foreach ($alternatif as $a) $rank[] = $a + ['skor' => $res['skor'][$a['id']]];
    usort($rank, fn($x, $y) => $y['skor'] <=> $x['skor']);
    $res['ranking'] = $rank;

    return $res;
}

/** Pasangan i<j berdasarkan urutan tampil */
function pasangan($items)
{
    $pairs = [];
    $n = count($items);
    for ($i = 0; $i < $n; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            $pairs[] = [$items[$i], $items[$j]];
        }
    }
    return $pairs;
}
