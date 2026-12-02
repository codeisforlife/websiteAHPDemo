<?php
require 'config.php';
cek_login();

$jumlah = (int)$pdo->query('SELECT COUNT(*) FROM alternatif')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        if ($jumlah >= DEMO_MAX_ALTERNATIF) {
            redirect('alternatif.php', pesan_limit('alternatif', DEMO_MAX_ALTERNATIF), 'warning');
        }
        $kode = strtoupper(trim($_POST['kode']));
        $nama = trim($_POST['nama']);
        if ($kode === '' || $nama === '') {
            redirect('alternatif.php', 'Kode dan nama wajib diisi.', 'danger');
        }
        $cek = $pdo->prepare('SELECT COUNT(*) FROM alternatif WHERE kode = ?');
        $cek->execute([$kode]);
        if ($cek->fetchColumn()) {
            redirect('alternatif.php', 'Kode alternatif sudah digunakan.', 'danger');
        }
        $pdo->prepare('INSERT INTO alternatif (kode, nama) VALUES (?,?)')->execute([$kode, $nama]);
        redirect('alternatif.php', 'Alternatif ditambahkan. Isi ulang perbandingan di menu Banding Alternatif.');
    }

    if ($aksi === 'hapus') {
        $id = (int)$_POST['id'];
        $pdo->prepare('DELETE FROM banding_alternatif WHERE baris_id=? OR kolom_id=?')->execute([$id, $id]);
        $pdo->prepare('DELETE FROM alternatif WHERE id=?')->execute([$id]);
        redirect('alternatif.php', 'Alternatif berhasil dihapus.');
    }
}

$alternatif = get_alternatif($pdo);

$judul = 'Data Alternatif';
require 'layout/header.php';
?>
<div class="card">
    <div class="card-head">
        <h3>Daftar Alternatif <span class="pill"><?= count($alternatif) ?> / <?= DEMO_MAX_ALTERNATIF ?></span></h3>
        <a href="premium.php?fitur=Import+Data+Excel" class="btn btn-sm btn-locked">Import Excel 🔒</a>
    </div>
    <table>
        <thead><tr><th width="60">No</th><th>Kode</th><th>Nama Alternatif</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($alternatif as $i => $a): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><b><?= e($a['kode']) ?></b></td>
                <td><?= e($a['nama']) ?></td>
                <td class="aksi">
                    <a href="premium.php?fitur=Edit+Data" class="btn btn-sm btn-locked">Edit 🔒</a>
                    <form method="post" onsubmit="return confirm('Hapus alternatif ini beserta perbandingannya?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$alternatif): ?><tr><td colspan="4" class="center muted">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Tambah Alternatif</h3>
    <?php if (count($alternatif) >= DEMO_MAX_ALTERNATIF): ?>
        <div class="alert alert-warning"><?= pesan_limit('alternatif', DEMO_MAX_ALTERNATIF) ?></div>
    <?php else: ?>
        <form method="post" class="form-grid tiga">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tambah">
            <div><label>Kode</label><input name="kode" placeholder="A4" required></div>
            <div><label>Nama Alternatif</label><input name="nama" required></div>
            <div><button class="btn btn-primary">Simpan</button></div>
        </form>
    <?php endif; ?>
</div>
<?php require 'layout/footer.php'; ?>
