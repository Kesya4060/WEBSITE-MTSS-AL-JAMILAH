<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: form.html");
    exit;
}

$pesan = "";
$edit = null;
$folder_foto = __DIR__ . "/images/guru/";

function e($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}

// Upload foto guru: JPG, JPEG, PNG, atau WEBP maksimal 2 MB.
function simpanFotoGuru($file, &$pesan) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $pesan = "Foto gagal diunggah. Silakan coba kembali.";
        return false;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $pesan = "Ukuran foto maksimal 2 MB.";
        return false;
    }

    $tipe = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ekstensi_valid = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($ekstensi_valid[$tipe])) {
        $pesan = "Format foto harus JPG, PNG, atau WEBP.";
        return false;
    }

    global $folder_foto;
    if (!is_dir($folder_foto) && !mkdir($folder_foto, 0755, true)) {
        $pesan = "Folder images/guru tidak dapat dibuat.";
        return false;
    }

    $nama_file = "guru_" . bin2hex(random_bytes(12)) . "." . $ekstensi_valid[$tipe];

    if (!move_uploaded_file($file['tmp_name'], $folder_foto . $nama_file)) {
        $pesan = "Foto tidak berhasil disimpan ke folder images/guru.";
        return false;
    }

    return $nama_file;
}

function hapusFileFotoGuru($nama_file) {
    if (!$nama_file) return;
    // Nama file dibuat oleh sistem, basename mencegah akses ke folder lain.
    $nama_file = basename($nama_file);
    $path = __DIR__ . "/images/guru/" . $nama_file;
    if (is_file($path)) {
        unlink($path);
    }
}

// TAMBAH DATA GURU
if (isset($_POST['tambah'])) {
    $nip = trim($_POST['nip']) !== '' ? trim($_POST['nip']) : null;
    $nama = trim($_POST['nama_guru']);
    $jk = $_POST['jenis_kelamin'];
    $tempat = $_POST['tempat_lahir'];
    $tanggal = $_POST['tanggal_lahir'] ?: null;
    $alamat = $_POST['alamat'];
    $mapel = $_POST['mata_pelajaran'];
    $hp = $_POST['no_hp'];
    $email = $_POST['email'];

    $foto = simpanFotoGuru($_FILES['foto'] ?? null, $pesan);

    if ($foto !== false) {
        $stmt = $koneksi->prepare("INSERT INTO guru
            (nip, nama_guru, jenis_kelamin, tempat_lahir, tanggal_lahir,
             alamat, mata_pelajaran, no_hp, email, foto)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "ssssssssss",
            $nip, $nama, $jk, $tempat, $tanggal,
            $alamat, $mapel, $hp, $email, $foto
        );

        if ($stmt->execute()) {
            header("Location: data-guru.php?status=tambah");
            exit;
        } else {
            if ($foto) hapusFileFotoGuru($foto);
            $pesan = "Gagal menambahkan data. Periksa kembali NIP guru.";
        }
    }
}

// EDIT DATA GURU
if (isset($_POST['update'])) {
    $id = (int) $_POST['id_guru'];
    $nip = trim($_POST['nip']) !== '' ? trim($_POST['nip']) : null;
    $nama = trim($_POST['nama_guru']);
    $jk = $_POST['jenis_kelamin'];
    $tempat = $_POST['tempat_lahir'];
    $tanggal = $_POST['tanggal_lahir'] ?: null;
    $alamat = $_POST['alamat'];
    $mapel = $_POST['mata_pelajaran'];
    $hp = $_POST['no_hp'];
    $email = $_POST['email'];

    $cek = $koneksi->prepare("SELECT foto FROM guru WHERE id_guru=?");
    $cek->bind_param("i", $id);
    $cek->execute();
    $data_lama = $cek->get_result()->fetch_assoc();
    $foto_lama = $data_lama['foto'] ?? null;

    $foto_baru = simpanFotoGuru($_FILES['foto'] ?? null, $pesan);

    if ($foto_baru !== false && $data_lama) {
        $foto_simpan = $foto_baru ?: $foto_lama;

        $stmt = $koneksi->prepare("UPDATE guru SET
            nip=?, nama_guru=?, jenis_kelamin=?, tempat_lahir=?,
            tanggal_lahir=?, alamat=?, mata_pelajaran=?,
            no_hp=?, email=?, foto=?
            WHERE id_guru=?");

        $stmt->bind_param(
            "ssssssssssi",
            $nip, $nama, $jk, $tempat, $tanggal,
            $alamat, $mapel, $hp, $email, $foto_simpan, $id
        );

        if ($stmt->execute()) {
            if ($foto_baru && $foto_lama && $foto_baru !== $foto_lama) {
                hapusFileFotoGuru($foto_lama);
            }
            header("Location: data-guru.php?status=edit");
            exit;
        } else {
            if ($foto_baru) hapusFileFotoGuru($foto_baru);
            $pesan = "Gagal mengubah data. Periksa kembali NIP guru.";
        }
    } elseif (!$data_lama && $pesan === "") {
        $pesan = "Data guru tidak ditemukan.";
    }
}

// HAPUS DATA GURU
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id_guru'];

    $cek = $koneksi->prepare("SELECT foto FROM guru WHERE id_guru=?");
    $cek->bind_param("i", $id);
    $cek->execute();
    $data_lama = $cek->get_result()->fetch_assoc();

    $stmt = $koneksi->prepare("DELETE FROM guru WHERE id_guru=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($data_lama && !empty($data_lama['foto'])) {
            hapusFileFotoGuru($data_lama['foto']);
        }
        header("Location: data-guru.php?status=hapus");
        exit;
    } else {
        $pesan = "Gagal menghapus data guru.";
    }
}

// AMBIL DATA UNTUK DIEDIT
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM guru WHERE id_guru=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $hasil_edit = $stmt->get_result();
    $edit = $hasil_edit->fetch_assoc();

    if (!$edit) {
        header("Location: data-guru.php");
        exit;
    }
}
// PENCARIAN DATA GURU
$cari = trim($_GET['cari'] ?? '');
$kata = "%" . $cari . "%";

$stmt_cari = $koneksi->prepare("
    SELECT * FROM guru
    WHERE nip LIKE ?
       OR nama_guru LIKE ?
       OR mata_pelajaran LIKE ?
       OR no_hp LIKE ?
       OR email LIKE ?
    ORDER BY id_guru DESC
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

    <title>Data Guru - Admin</title>

    <link rel="stylesheet" href="dataguru.css">
</head>

<body>

<!-- SIDEBAR -->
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
        <a href="data-siswa.php"> ♟Data Siswa</a>
        <a href="data-guru.php" class="active">♙ Data Guru</a>
        <a href="data-berita.php" class="active"><span>▣</span> Data Berita</a>
        <a href="logout.php" class="logout">⇥ Keluar</a>
    </nav>

</aside>


<!-- AREA UTAMA -->
<main class="main">

    <!-- HEADER -->
    <header class="header">

        <div>
            <h2>Data Guru</h2>
            <p>Kelola seluruh data guru MTsS Al Jamilah</p>
        </div>

        <div class="admin-info">
            <div class="admin-icon">A</div>
            <span><?= e($_SESSION['nama_admin']) ?></span>
        </div>

    </header>


    <!-- KONTEN -->
    <section class="content">

        <div class="welcome">
            <h2>Manajemen Data Guru</h2>
            <p>Selamat datang di halaman pengelolaan data guru.</p>
        </div>


        <!-- NOTIFIKASI -->
        <?php if (isset($_GET['status'])): ?>

            <div class="alert">
                <?php
                if ($_GET['status'] == 'tambah') {
                    echo "Data guru berhasil ditambahkan!";
                }

                if ($_GET['status'] == 'edit') {
                    echo "Data guru berhasil diperbarui!";
                }

                if ($_GET['status'] == 'hapus') {
                    echo "Data guru berhasil dihapus!";
                }
                ?>
            </div>

        <?php endif; ?>


        <?php if ($pesan != ""): ?>
            <div class="alert error">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>


        <!-- TOTAL GURU -->
        <div class="summary">

            <div>
                <span>Total Guru</span>
                <h2><?= $total ?></h2>
            </div>

            <div class="summary-icon">👨‍🏫</div>

        </div>


        <!-- FORM DATA GURU -->
        <div class="form-card">

            <h3>
                <?= $edit ? "Edit Data Guru" : "Tambah Data Guru" ?>
            </h3>

            <form method="POST" enctype="multipart/form-data">

                <?php if ($edit): ?>
                    <input type="hidden"
                           name="id_guru"
                           value="<?= e($edit['id_guru']) ?>">
                <?php endif; ?>


                <div class="form-grid">

                    <div class="field full">
                        <label>Foto Guru (JPG, PNG, WEBP — maksimal 2 MB)</label>
                        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <?php if ($edit && !empty($edit['foto'])): ?>
                            <div class="preview-foto">
                                <img src="images/guru/<?= e($edit['foto']) ?>" alt="Foto guru saat ini">

                                <span>Foto saat ini. Kosongkan pilihan file jika tidak ingin menggantinya.</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label>NIP</label>
                        <input type="text"
                               name="nip"
                               value="<?= e($edit['nip'] ?? '') ?>"
                               placeholder="Masukkan NIP">
                    </div>


                    <div class="field">
                        <label>Nama Lengkap Guru</label>
                        <input type="text"
                               name="nama_guru"
                               required
                               value="<?= e($edit['nama_guru'] ?? '') ?>"
                               placeholder="Masukkan nama guru">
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
                        <label>Tempat Lahir</label>
                        <input type="text"
                               name="tempat_lahir"
                               value="<?= e($edit['tempat_lahir'] ?? '') ?>"
                               placeholder="Tempat lahir">
                    </div>


                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <input type="date"
                               name="tanggal_lahir"
                               value="<?= e($edit['tanggal_lahir'] ?? '') ?>">
                    </div>


                    <div class="field">
                        <label>Mata Pelajaran</label>
                        <input type="text"
                               name="mata_pelajaran"
                               value="<?= e($edit['mata_pelajaran'] ?? '') ?>"
                               placeholder="Contoh: Matematika">
                    </div>


                    <div class="field">
                        <label>Nomor HP</label>
                        <input type="text"
                               name="no_hp"
                               value="<?= e($edit['no_hp'] ?? '') ?>"
                               placeholder="Masukkan nomor HP">
                    </div>


                    <div class="field">
                        <label>Email</label>
                        <input type="email"
                               name="email"
                               value="<?= e($edit['email'] ?? '') ?>"
                               placeholder="Masukkan email">
                    </div>


                    <div class="field full">
                        <label>Alamat</label>
                        <textarea name="alamat"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap"><?= e($edit['alamat'] ?? '') ?></textarea>
                    </div>

                </div>


                <!-- TOMBOL -->
                <div class="form-actions">

                    <?php if ($edit): ?>

                        <button type="submit"
                                name="update"
                                class="btn-add">
                            Simpan Perubahan
                        </button>

                        <a href="data-guru.php" class="btn-cancel">
                            Batal
                        </a>

                    <?php else: ?>

                        <button type="submit"
                                name="tambah"
                                class="btn-add">
                            + Tambah Guru
                        </button>

                    <?php endif; ?>

                </div>

            </form>

        </div>


        <!-- TABEL DATA GURU -->
        <div class="table-card">

            <div class="table-heading">
    <h3>Daftar Guru</h3>
    <span><?= $total ?> Data ditemukan</span>
</div>

<form method="GET" action="data-guru.php" class="search-box">
    <input
        type="text"
        name="cari"
        placeholder="Cari NIP, nama guru, mata pelajaran..."
        value="<?= e($cari) ?>"
    >
    <button type="submit">Cari</button>
    <a href="data-guru.php">Reset</a>
</form>


            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIP</th>
                            <th>Foto</th>                           <th>Nama Guru</th>
                            <th>Jenis Kelamin</th>
                            <th>Mata Pelajaran</th>
                            <th>No. HP</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>


                    <tbody>

                    <?php if ($total > 0): ?>

                        <?php
                        $no = 1;

                        while ($row = $data->fetch_assoc()):
                        ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td>
                                    <?= e($row['nip'] ?: '-') ?>
                                </td>

                                <td>
                                    <?php if (!empty($row['foto'])): ?>
                                        <img
    src="images/guru/<?= e($row['foto']) ?>"
    alt="Foto Guru"
    style="
        width: 55px !important;
        height: 55px !important;
        max-width: 55px !important;
        max-height: 55px !important;
        object-fit: cover;
        display: block;
        border-radius: 8px;
        border: 2px solid #d4af37;
    "
>
                                    <?php else: ?>
                                        <span class="tanpa-foto">Belum ada</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= e($row['nama_guru']) ?>
                                </td>

                                <td>
                                    <?= e($row['jenis_kelamin']) ?>
                                </td>

                                <td>
                                    <?= e($row['mata_pelajaran']) ?>
                                </td>

                                <td>
                                    <?= e($row['no_hp']) ?>
                                </td>

                                <td>
                                    <?= e($row['email']) ?>
                                </td>

                                <td>

                                    <div class="actions">

                                        <a href="data-guru.php?edit=<?= $row['id_guru'] ?>"
                                           class="btn-edit">
                                            Edit
                                        </a>


                                        <form method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">

                                            <input type="hidden"
                                                   name="id_guru"
                                                   value="<?= $row['id_guru'] ?>">

                                            <button type="submit"
                                                    name="hapus"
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
                                Belum ada data guru.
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
