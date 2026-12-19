
<?php
session_start();
include "koneksi.php";

// Cek login admin
if (!isset($_SESSION['id_admin'])) {
    header("Location: form.html");
    exit;
}

$pesan = "";
$edit = null;

// Fungsi untuk mengamankan tampilan data
function e($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// =========================
// TAMBAH DATA PPDB
// =========================
if (isset($_POST['tambah'])) {
    $nisn = trim($_POST['nisn']);
    $nama = trim($_POST['nama_siswa']);
    $tempat = trim($_POST['tempat_lahir']);
    $tanggal = $_POST['tanggal_lahir'] ?: null;
    $jk = $_POST['jenis_kelamin'];
    $alamat = trim($_POST['alamat']);
    $asal = trim($_POST['asal_sekolah']);
    $ortu = trim($_POST['nama_orang_tua']);
    $hp = trim($_POST['no_hp']);

    $stmt = $koneksi->prepare(
        "INSERT INTO pendaftaran_siswa
        (nisn, nama_siswa, tempat_lahir, tanggal_lahir,
        jenis_kelamin, alamat, asal_sekolah, nama_orang_tua, no_hp)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssssss",
        $nisn, $nama, $tempat, $tanggal,
        $jk, $alamat, $asal, $ortu, $hp
    );

    if ($stmt->execute()) {
        header("Location: data-ppdb.php?status=tambah");
        exit;
    } else {
        $pesan = "Gagal menambahkan data. Periksa kembali NISN.";
    }
}

// =========================
// UPDATE DATA PPDB
// =========================
if (isset($_POST['update'])) {
    $id = (int) $_POST['id_siswa'];
    $nisn = trim($_POST['nisn']);
    $nama = trim($_POST['nama_siswa']);
    $tempat = trim($_POST['tempat_lahir']);
    $tanggal = $_POST['tanggal_lahir'] ?: null;
    $jk = $_POST['jenis_kelamin'];
    $alamat = trim($_POST['alamat']);
    $asal = trim($_POST['asal_sekolah']);
    $ortu = trim($_POST['nama_orang_tua']);
    $hp = trim($_POST['no_hp']);

    $stmt = $koneksi->prepare(
        "UPDATE pendaftaran_siswa SET
        nisn=?, nama_siswa=?, tempat_lahir=?, tanggal_lahir=?,
        jenis_kelamin=?, alamat=?, asal_sekolah=?,
        nama_orang_tua=?, no_hp=?
        WHERE id_siswa=?"
    );

    $stmt->bind_param(
        "sssssssssi",
        $nisn, $nama, $tempat, $tanggal,
        $jk, $alamat, $asal, $ortu, $hp, $id
    );

    if ($stmt->execute()) {
        header("Location: data-ppdb.php?status=edit");
        exit;
    } else {
        $pesan = "Gagal memperbarui data. Periksa kembali NISN.";
    }
}

// =========================
// HAPUS DATA PPDB
// =========================
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id_siswa'];

    $stmt = $koneksi->prepare(
        "DELETE FROM pendaftaran_siswa WHERE id_siswa=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: data-ppdb.php?status=hapus");
    exit;
}

// =========================
// AMBIL DATA UNTUK DIEDIT
// =========================
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = $koneksi->prepare(
        "SELECT * FROM pendaftaran_siswa WHERE id_siswa=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $hasil_edit = $stmt->get_result();
    $edit = $hasil_edit->fetch_assoc();
}

// =========================
// PENCARIAN DATA PPDB
// =========================
$cari = trim($_GET['cari'] ?? '');
$kata = "%" . $cari . "%";

$stmt_cari = $koneksi->prepare("
    SELECT * FROM pendaftaran_siswa
    WHERE nisn LIKE ?
       OR nama_siswa LIKE ?
       OR asal_sekolah LIKE ?
       OR nama_orang_tua LIKE ?
       OR no_hp LIKE ?
    ORDER BY id_siswa DESC
");

$stmt_cari->bind_param(
    "sssss",
    $kata, $kata, $kata, $kata, $kata
);

$stmt_cari->execute();
$data = $stmt_cari->get_result();
$total = $data->num_rows;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data PPDB - MTsS Al Jamilah</title>
    <link rel="stylesheet" href="datappdb.css">
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="logo-sekolah">
        <img src="images/logo.png" alt="Logo MTsS Al Jamilah">
        <h2>ADMIN</h2>
        <p>MTs Swasta Al Jamilah</p>
    </div>

    <nav class="menu">
        <a href="admin.php">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

         <a href="data-admin.php" class="active">
            <span class="menu-icon">♙</span>
            Data Admin
        </a>

        <a href="data-ppdb.php" class="active">
            <span class="menu-icon">▤</span>
            Data PPDB
        </a>

        <a href="data-siswa.php">
            <span class="menu-icon">♟</span>
            Data Siswa
        </a>

        <a href="data-guru.php">
            <span class="menu-icon">♙</span>
            Data Guru
        </a>
        <a href="data-berita.php">
            <span class="menu-icon">▣</span>
             Data Berita</a>

        <a href="logout.php" class="logout">
            <span class="menu-icon">⇥</span>
            Keluar
        </a>
    </nav>

</aside>

<!-- KONTEN UTAMA -->
<main class="main">

    <header class="header">
        <div>
            <h2>Data Pendaftar Siswa</h2>
            <p>Panel Administrasi Sekolah</p>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">A</div>
            <div>
                <strong><?= e($_SESSION['nama_admin']) ?></strong>
                <small>Administrator</small>
            </div>
        </div>
    </header>

    <section class="content">

        <div class="page-title">
            <h1>Daftar Calon Siswa Baru</h1>
            <p>Kelola seluruh data pendaftaran calon siswa MTs Swasta Al Jamilah.</p>
        </div>

        <!-- NOTIFIKASI -->
        <?php if (isset($_GET['status'])): ?>
            <div class="alert success">
                <?php
                if ($_GET['status'] == 'tambah') {
                    echo "Data pendaftar berhasil ditambahkan!";
                } elseif ($_GET['status'] == 'edit') {
                    echo "Data pendaftar berhasil diperbarui!";
                } elseif ($_GET['status'] == 'hapus') {
                    echo "Data pendaftar berhasil dihapus!";
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if ($pesan != ""): ?>
            <div class="alert error"><?= e($pesan) ?></div>
        <?php endif; ?>

        <!-- KARTU TOTAL -->
        <div class="summary-card">
            <div class="summary-icon">S</div>
            <div>
                <p>Total Pendaftar</p>
                <h2><?= $total ?></h2>
            </div>
        </div>

        <!-- FORM PPDB -->
        <div class="form-card">

            <div class="form-heading">
                <h2><?= $edit ? "Edit Data Pendaftar" : "Tambah Data Pendaftar" ?></h2>
                <p>Lengkapi informasi calon siswa berikut.</p>
            </div>

            <form method="POST">

                <?php if ($edit): ?>
                    <input type="hidden" name="id_siswa"
                           value="<?= e($edit['id_siswa']) ?>">
                <?php endif; ?>

                <div class="form-grid">

                    <div class="field">
                        <label>NISN *</label>
                        <input type="text" name="nisn" required
                            value="<?= e($edit['nisn'] ?? '') ?>">
                    </div>

                    <div class="field">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="nama_siswa" required
                            value="<?= e($edit['nama_siswa'] ?? '') ?>">
                    </div>

                    <div class="field">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir"
                            value="<?= e($edit['tempat_lahir'] ?? '') ?>">
                    </div>

                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir"
                            value="<?= e($edit['tanggal_lahir'] ?? '') ?>">
                    </div>

                    <div class="field">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki"
                                <?= (($edit['jenis_kelamin'] ?? '') == 'Laki-laki') ? 'selected' : '' ?>>
                                Laki-laki
                            </option>
                            <option value="Perempuan"
                                <?= (($edit['jenis_kelamin'] ?? '') == 'Perempuan') ? 'selected' : '' ?>>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Asal Sekolah</label>
                        <input type="text" name="asal_sekolah"
                            value="<?= e($edit['asal_sekolah'] ?? '') ?>">
                    </div>

                    <div class="field">
                        <label>Nama Orang Tua</label>
                        <input type="text" name="nama_orang_tua"
                            value="<?= e($edit['nama_orang_tua'] ?? '') ?>">
                    </div>

                    <div class="field">
                        <label>Nomor HP</label>
                        <input type="text" name="no_hp"
                            value="<?= e($edit['no_hp'] ?? '') ?>">
                    </div>

                    <div class="field full">
                        <label>Alamat</label>
                        <textarea name="alamat" rows="3"><?= e($edit['alamat'] ?? '') ?></textarea>
                    </div>

                </div>

                <div class="form-actions">

                    <?php if ($edit): ?>
                        <button type="submit" name="update" class="btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="data-ppdb.php" class="btn-secondary">
                            Batal
                        </a>
                    <?php else: ?>
                        <button type="submit" name="tambah" class="btn-primary">
                            + Tambah Pendaftar
                        </button>
                    <?php endif; ?>

                </div>

            </form>
        </div>

        <!-- TABEL DATA -->
        <div class="table-card">

            <div class="table-heading">
    <div>
        <h2>Data Calon Siswa</h2>
        <p>Daftar calon siswa yang sesuai dengan pencarian.</p>
    </div>

    <span class="data-count"><?= $total ?> Pendaftar</span>
</div>

<form method="GET" action="data-ppdb.php" class="search-box">
    <input
        type="text"
        name="cari"
        placeholder="Cari NISN, nama siswa, asal sekolah..."
        value="<?= e($cari) ?>"
    >
    <button type="submit">Cari</button>
    <a href="data-ppdb.php">Reset</a>
</form>
            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Asal Sekolah</th>
                            <th>Nama Orang Tua</th>
                            <th>No. HP</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($total > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = $data->fetch_assoc()): ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($row['nisn']) ?></td>
                                <td class="nama-siswa"><?= e($row['nama_siswa']) ?></td>
                                <td><?= e($row['jenis_kelamin']) ?></td>
                                <td><?= e($row['asal_sekolah']) ?></td>
                                <td><?= e($row['nama_orang_tua']) ?></td>
                                <td><?= e($row['no_hp']) ?></td>
                                <td><?= e($row['tanggal_daftar']) ?></td>

                                <td>
                                    <div class="action-buttons">

                                        <a href="data-ppdb.php?edit=<?= $row['id_siswa'] ?>"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        <form method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data pendaftar ini?')">

                                            <input type="hidden" name="id_siswa"
                                                value="<?= e($row['id_siswa']) ?>">

                                            <button type="submit" name="hapus"
                                                class="btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada data pendaftar siswa.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>
        </div>

        <a href="admin.php" class="back-button">
            ← Kembali ke Dashboard
        </a>

    </section>

</main>

</body>
</html>
