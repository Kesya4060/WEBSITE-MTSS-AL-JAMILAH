<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: form.html");
    exit;
}

$pesan = "";
$edit = null;

function e($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// TAMBAH DATA
if (isset($_POST['tambah'])) {
    $nisn = $_POST['nisn'];
    $nama = $_POST['nama_siswa'];
    $tempat = $_POST['tempat_lahir'];
    $tanggal = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $kelas = $_POST['kelas'];
    $asal = $_POST['asal_sekolah'];
    $ortu = $_POST['nama_orang_tua'];
    $hp = $_POST['no_hp'];

    $stmt = $koneksi->prepare("INSERT INTO siswa
        (nisn, nama_siswa, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, kelas, asal_sekolah, nama_orang_tua, no_hp)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", $nisn, $nama, $tempat, $tanggal, $jk, $alamat, $kelas, $asal, $ortu, $hp);

    if ($stmt->execute()) {
        header("Location: data-siswa.php?status=tambah");
        exit;
    } else {
        $pesan = "Gagal menambahkan data. Pastikan NISN belum digunakan.";
    }
}

// EDIT DATA
if (isset($_POST['update'])) {
    $id = $_POST['id_siswa'];
    $nisn = $_POST['nisn'];
    $nama = $_POST['nama_siswa'];
    $tempat = $_POST['tempat_lahir'];
    $tanggal = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $kelas = $_POST['kelas'];
    $asal = $_POST['asal_sekolah'];
    $ortu = $_POST['nama_orang_tua'];
    $hp = $_POST['no_hp'];

    $stmt = $koneksi->prepare("UPDATE siswa SET
        nisn=?, nama_siswa=?, tempat_lahir=?, tanggal_lahir=?,
        jenis_kelamin=?, alamat=?, kelas=?, asal_sekolah=?,
        nama_orang_tua=?, no_hp=? WHERE id_siswa=?");
    $stmt->bind_param("ssssssssssi", $nisn, $nama, $tempat, $tanggal, $jk, $alamat, $kelas, $asal, $ortu, $hp, $id);

    if ($stmt->execute()) {
        header("Location: data-siswa.php?status=edit");
        exit;
    } else {
        $pesan = "Gagal mengubah data. Pastikan NISN belum digunakan.";
    }
}

// HAPUS DATA
if (isset($_POST['hapus'])) {
    $id = $_POST['id_siswa'];

    $stmt = $koneksi->prepare("DELETE FROM siswa WHERE id_siswa=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: data-siswa.php?status=hapus");
    exit;
}

// AMBIL DATA UNTUK DIEDIT
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM siswa WHERE id_siswa=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $hasil_edit = $stmt->get_result();
    $edit = $hasil_edit->fetch_assoc();
}

// PENCARIAN DATA SISWA
$cari = trim($_GET['cari'] ?? '');
$kata = "%" . $cari . "%";

$stmt_cari = $koneksi->prepare("
    SELECT * FROM siswa
    WHERE nisn LIKE ?
       OR nama_siswa LIKE ?
       OR kelas LIKE ?
       OR asal_sekolah LIKE ?
       OR nama_orang_tua LIKE ?
       OR no_hp LIKE ?
    ORDER BY id_siswa DESC
");
$stmt_cari->bind_param("ssssss", $kata, $kata, $kata, $kata, $kata, $kata);
$stmt_cari->execute();
$data = $stmt_cari->get_result();
$total = $data->num_rows;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Admin</title>
    <link rel="stylesheet" href="datasiswa.css">
</head>
<body>
<aside class="sidebar">
    <div class="logo-sekolah">
        <img src="images/logo.png" alt="Logo Sekolah">
        <h2>MTsS Al Jamilah</h2>
        <p>Panel Administrator</p>
    </div>
    <nav>
        <a href="admin.php">⌂ Dashboard</a>
        <a href="data-admin.php">♙ Data Admin</a>
        <a href="data-ppdb.php">▤ Data PPDB</a>
        <a href="data-siswa.php" class="active">♟ Data Siswa</a>
        <a href="data-guru.php">♙ Data Guru</a>
        <a href="data-berita.php">▣ Data Berita</a>
        <a href="logout.php" class="logout">⇥ Keluar</a>
    </nav>
</aside>

<main class="main">
    <header class="header">
        <div>
            <h2>Data Siswa</h2>
            <p>Kelola seluruh data siswa MTsS Al Jamilah</p>
        </div>
        <div class="admin-info">
            <div class="admin-icon">A</div>
            <span><?= e($_SESSION['nama_admin']) ?></span>
        </div>
    </header>

    <section class="content">
        <div class="welcome">
            <h2>Manajemen Data Siswa</h2>
            <p>Selamat datang di halaman pengelolaan data siswa.</p>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <div class="alert">
                <?php
                if ($_GET['status'] == 'tambah') echo "Data siswa berhasil ditambahkan!";
                if ($_GET['status'] == 'edit') echo "Data siswa berhasil diperbarui!";
                if ($_GET['status'] == 'hapus') echo "Data siswa berhasil dihapus!";
                ?>
            </div>
        <?php endif; ?>

        <?php if ($pesan != ""): ?>
            <div class="alert error"><?= e($pesan) ?></div>
        <?php endif; ?>

        <div class="summary">
            <div>
                <span>Total Siswa</span>
                <h2><?= $total ?></h2>
            </div>
            <div class="summary-icon">👨‍🎓</div>
        </div>

        <div class="form-card">
            <h3><?= $edit ? "Edit Data Siswa" : "Tambah Data Siswa" ?></h3>
            <form method="POST">
                <?php if ($edit): ?>
                    <input type="hidden" name="id_siswa" value="<?= e($edit['id_siswa']) ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="field">
                        <label>NISN</label>
                        <input type="text" name="nisn" required value="<?= e($edit['nisn'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_siswa" required value="<?= e($edit['nama_siswa'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="<?= e($edit['tempat_lahir'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="<?= e($edit['tanggal_lahir'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki" <?= (($edit['jenis_kelamin'] ?? '') == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= (($edit['jenis_kelamin'] ?? '') == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Kelas</label>
                        <select name="kelas">
                            <option value="">Pilih Kelas</option>
                            <?php foreach (['VII', 'VIII', 'IX'] as $pilihanKelas): ?>
                                <option value="<?= $pilihanKelas ?>" <?= (($edit['kelas'] ?? '') == $pilihanKelas) ? 'selected' : '' ?>><?= $pilihanKelas ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>Asal Sekolah</label>
                        <input type="text" name="asal_sekolah" value="<?= e($edit['asal_sekolah'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>Nama Orang Tua</label>
                        <input type="text" name="nama_orang_tua" value="<?= e($edit['nama_orang_tua'] ?? '') ?>">
                    </div>
                    <div class="field">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" value="<?= e($edit['no_hp'] ?? '') ?>">
                    </div>
                    <div class="field full">
                        <label>Alamat</label>
                        <textarea name="alamat" rows="3"><?= e($edit['alamat'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <?php if ($edit): ?>
                        <button type="submit" name="update" class="btn-add">Simpan Perubahan</button>
                        <a href="data-siswa.php" class="btn-cancel">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah" class="btn-add">+ Tambah Siswa</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-heading">
                <h3>Daftar Siswa</h3>
                <span><?= $total ?> Data ditemukan</span>
            </div>

            <form method="GET" action="data-siswa.php" class="search-box">
                <input type="text" name="cari" placeholder="Cari NISN, nama siswa, kelas..." value="<?= e($cari) ?>">
                <button type="submit">Cari</button>
                <a href="data-siswa.php">Reset</a>
            </form>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th>Asal Sekolah</th>
                            <th>No. HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($total > 0): ?>
                        <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($row['nisn']) ?></td>
                                <td><?= e($row['nama_siswa']) ?></td>
                                <td><?= e($row['jenis_kelamin']) ?></td>
                                <td><?= e($row['kelas']) ?></td>
                                <td><?= e($row['asal_sekolah']) ?></td>
                                <td><?= e($row['no_hp']) ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="data-siswa.php?edit=<?= (int)$row['id_siswa'] ?>" class="btn-edit">Edit</a>
                                        <form method="POST" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                            <input type="hidden" name="id_siswa" value="<?= (int)$row['id_siswa'] ?>">
                                            <button type="submit" name="hapus" class="btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="empty">Data siswa tidak ditemukan.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="admin.php" class="back-button">← Kembali ke Dashboard</a>
    </section>
</main>
</body>
</html>





