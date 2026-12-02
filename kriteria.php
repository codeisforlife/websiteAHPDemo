<?php
require 'config.php';
cek_login();

$jumlah = (int)$pdo->query('SELECT COUNT(*) FROM kriteria')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        if ($jumlah >= DEMO_MAX_KRITERIA) {
            redirect('kriteria.php', pesan_limit('kriteria', DEMO_MAX_KRITERIA), 'warning');
        }
        $kode = strtoupper(trim($_POST['kode']));
        $nama = trim($_POST['nama']);
        if ($kode === '' || $nama === '') {
            redirect('kriteria.php', 'Kode dan nama wajib diisi.', 'danger');
        }
        $cek = $pdo->prepare('SELECT COUNT(*) FROM kriteria WHERE kode = ?');
        $cek->execute([$kode]);
        if ($cek->fetchColumn()) {
            redirect('kriteria.php', 'Kode kriteria sudah digunakan.', 'danger');
        }
        $pdo->prepare('INSERT INTO kriteria (kode, nama) VALUES (?,?)')->execute([$kode, $nama]);
        redirect('kriteria.php', 'Kriteria ditambahkan. Perbandingan lama direset, isi ulang di menu Banding Kriteria.');
    }

    if ($aksi === 'hapus') {
        $id = (int)$_POST['id'];
        $pdo->prepare('DELETE FROM banding_kriteria WHERE baris_id=? OR kolom_id=?')->execute([$id, $id]);
        $pdo->prepare('DELETE FROM banding_alternatif WHERE kriteria_id=?')->execute([$id]);
        $pdo->prepare('DELETE FROM kriteria WHERE id=?')->execute([$id]);
        redirect('kriteria.php', 'Kriteria berhasil dihapus.');
    }
}

$kriteria = get_kriteria($pdo);

$judul = 'Data Kriteria';
require 'layout/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>Daftar Kriteria <span class="pill"><?= count($kriteria) ?> / <?= DEMO_MAX_KRITERIA ?></span></h3>
    </div>
    <table>
        <thead><tr><th width="60">No</th><th>Kode</th><th>Nama Kriteria</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($kriteria as $i => $k): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><b><?= e($k['kode']) ?></b></td>
                <td><?= e($k['nama']) ?></td>
                <td class="aksi">
                    <a href="premium.php?fitur=Edit+Data" class="btn btn-sm btn-locked">Edit 🔒</a>
                    <form method="post" onsubmit="return confirm('Hapus kriteria ini beserta perbandingannya?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$kriteria): ?><tr><td colspan="4" class="center muted">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Tambah Kriteria</h3>
    <?php if (count($kriteria) >= DEMO_MAX_KRITERIA): ?>
        <div class="alert alert-warning"><?= pesan_limit('kriteria', DEMO_MAX_KRITERIA) ?></div>
    <?php else: ?>
        <form method="post" class="form-grid tiga">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tambah">
            <div><label>Kode</label><input name="kode" placeholder="C4" required></div>
            <div><label>Nama Kriteria</label><input name="nama" required></div>
            <div><button class="btn btn-primary">Simpan</button></div>
        </form>
    <?php endif; ?>
</div>
<?php require 'layout/footer.php'; ?>
