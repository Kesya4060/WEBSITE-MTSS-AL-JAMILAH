<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: form.html");
    exit;
}

include "koneksi.php";

function e($nilai) {
    return htmlspecialchars($nilai ?? "", ENT_QUOTES, "UTF-8");
}

$folder = "images/berita/";
$folderAbsolut = __DIR__ . "/" . $folder;

if (!is_dir($folderAbsolut)) {
    mkdir($folderAbsolut, 0775, true);
}

function fotoBerita($gambar) {
    $gambar = trim(str_replace("\\", "/", $gambar ?? ""));
    if ($gambar === "") return "images/logo.png";

    if (strpos($gambar, "..") !== false || preg_match('/^(https?:)?\/\//i', $gambar)) {
        return "images/logo.png";
    }

    $gambar = ltrim($gambar, "/");

    if (strpos($gambar, "/") === false) {
        $pilihan = ["images/berita/" . basename($gambar), "images/" . basename($gambar)];
        foreach ($pilihan as $file) {
            if (is_file(__DIR__ . "/" . $file)) return $file;
        }
        return "images/logo.png";
    }

    if (is_file(__DIR__ . "/" . $gambar)) return $gambar;
    return "images/logo.png";
}

function hapusFotoUpload($gambar) {
    $gambar = trim(str_replace("\\", "/", $gambar ?? ""));
    if (strpos($gambar, "images/berita/") !== 0) return;

    $namaFile = basename($gambar);
    $lokasi = __DIR__ . "/images/berita/" . $namaFile;
    if (is_file($lokasi)) unlink($lokasi);
}

function uploadFoto($namaInput) {
    global $folderAbsolut;

    if (!isset($_FILES[$namaInput]) || $_FILES[$namaInput]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$namaInput]['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Foto gagal diunggah.");
    }

    if ($_FILES[$namaInput]['size'] > 2 * 1024 * 1024) {
        throw new Exception("Ukuran foto maksimal 2 MB.");
    }

    $info = getimagesize($_FILES[$namaInput]['tmp_name']);
    if ($info === false) throw new Exception("File yang dipilih bukan gambar.");

    $jenis = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    $mime = $info['mime'];
    if (!isset($jenis[$mime])) throw new Exception("Gunakan foto JPG, PNG, atau WEBP.");

    $namaFile = bin2hex(random_bytes(12)) . "." . $jenis[$mime];
    $tujuan = $folderAbsolut . $namaFile;

    if (!move_uploaded_file($_FILES[$namaInput]['tmp_name'], $tujuan)) {
        throw new Exception("Foto tidak berhasil disimpan.");
    }

    return "images/berita/" . $namaFile;
}

$error = "";

// TAMBAH BERITA
if (isset($_POST['tambah'])) {
    try {
        $judul = trim($_POST['judul']);
        $tanggal = $_POST['tanggal'];
        $isi = trim($_POST['isi']);

        if ($judul === "" || $tanggal === "" || $isi === "") {
            throw new Exception("Judul, tanggal, dan isi wajib diisi.");
        }

        $gambar = uploadFoto("gambar");
        $stmt = $koneksi->prepare("INSERT INTO berita (judul, tanggal, isi, gambar) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $tanggal, $isi, $gambar);
        $stmt->execute();
        $stmt->close();

        header("Location: data-berita.php?status=tambah");
        exit;
    } catch (Exception $ex) {
        $error = $ex->getMessage();
    }
}

// EDIT BERITA
if (isset($_POST['edit'])) {
    try {
        $id = (int) $_POST['id_berita'];
        $judul = trim($_POST['judul']);
        $tanggal = $_POST['tanggal'];
        $isi = trim($_POST['isi']);

        if ($judul === "" || $tanggal === "" || $isi === "") {
            throw new Exception("Judul, tanggal, dan isi wajib diisi.");
        }

        $stmt = $koneksi->prepare("SELECT gambar FROM berita WHERE id_berita = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $lama = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$lama) throw new Exception("Berita tidak ditemukan.");

        $gambarBaru = uploadFoto("gambar");
        $gambar = $gambarBaru ?? $lama['gambar'];

        $stmt = $koneksi->prepare("UPDATE berita SET judul = ?, tanggal = ?, isi = ?, gambar = ? WHERE id_berita = ?");
        $stmt->bind_param("ssssi", $judul, $tanggal, $isi, $gambar, $id);
        $stmt->execute();
        $stmt->close();

        if ($gambarBaru !== null) hapusFotoUpload($lama['gambar']);

        header("Location: data-berita.php?status=edit");
        exit;
    } catch (Exception $ex) {
        $error = $ex->getMessage();
    }
}

// HAPUS BERITA
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id_berita'];

    $stmt = $koneksi->prepare("SELECT gambar FROM berita WHERE id_berita = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $dataHapus = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($dataHapus) {
        $stmt = $koneksi->prepare("DELETE FROM berita WHERE id_berita = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        hapusFotoUpload($dataHapus['gambar']);
    }

    header("Location: data-berita.php?status=hapus");
    exit;
}

// AMBIL DATA EDIT
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $koneksi->prepare("SELECT * FROM berita WHERE id_berita = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// PENCARIAN BERITA
$cari = trim($_GET['cari'] ?? '');
$kata = "%" . $cari . "%";

$stmt_cari = $koneksi->prepare("
    SELECT * FROM berita
    WHERE judul LIKE ?
       OR isi LIKE ?
    ORDER BY tanggal DESC, id_berita DESC
");
$stmt_cari->bind_param("ss", $kata, $kata);
$stmt_cari->execute();
$result = $stmt_cari->get_result();
$total = $result->num_rows;

$pesan = "";
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    if ($status == "tambah") $pesan = "Berita berhasil ditambahkan!";
    elseif ($status == "edit") $pesan = "Berita berhasil diperbarui!";
    elseif ($status == "hapus") $pesan = "Berita berhasil dihapus!";
}

$namaAdmin = $_SESSION['nama_admin'] ?? "Admin";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Berita | MTs Al-Jamilah</title>
    <link rel="stylesheet" href="databerita.css">
</head>
<body>
<aside class="sidebar">
    <div class="logo">
        <img src="images/logo.png" alt="Logo Sekolah">
        <h2>MTs AL-JAMILAH</h2>
        <p>ADMINISTRATOR PANEL</p>
    </div>
    <nav class="menu">
        <a href="admin.php">⌂ Dashboard</a>
        <a href="data-admin.php">♙ Data Admin</a>
        <a href="data-ppdb.php">▤ Data PPDB</a>
        <a href="data-siswa.php">♙ Data Siswa</a>
        <a href="data-guru.php">♙ Data Guru</a>
        <a href="data-berita.php" class="active">▣ Data Berita</a>
        <a href="logout.php" class="logout">⇥ Keluar</a>
    </nav>
</aside>

<main class="main">
    <header class="header">
        <div>
            <h1>Data Berita</h1>
            <p>Kelola informasi dan berita sekolah</p>
        </div>
        <div class="admin-info">
            <div class="avatar">A</div>
            <span><?= e($namaAdmin); ?></span>
        </div>
    </header>

    <section class="content">
        <div class="welcome">
            <h2>Manajemen Berita Sekolah</h2>
            <p>Tambahkan informasi terbaru agar dapat dibaca oleh pengunjung website MTs Swasta Al-Jamilah.</p>
        </div>

        <?php if ($pesan): ?>
            <div class="alert success"><?= e($pesan); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error); ?></div>
        <?php endif; ?>

        <div class="form-card">
            <h3><?= $editData ? "Edit Berita" : "Tambah Berita Baru"; ?></h3>

            <form method="POST" enctype="multipart/form-data">
                <?php if ($editData): ?>
                    <input type="hidden" name="id_berita" value="<?= (int)$editData['id_berita']; ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group full">
                        <label>Judul Berita</label>
                        <input type="text" name="judul" value="<?= e($editData['judul'] ?? ''); ?>" placeholder="Masukkan judul berita" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Berita</label>
                        <input type="date" name="tanggal" value="<?= e($editData['tanggal'] ?? date('Y-m-d')); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Foto Berita</label>
                        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
                        <small>JPG, PNG, WEBP. Maksimal 2 MB.</small>
                        <?php if (!empty($editData['gambar'])): ?>
                            <div class="preview">
                                <img src="<?= e(fotoBerita($editData['gambar'])); ?>" alt="Foto saat ini">
                                <span>Foto saat ini. Kosongkan pilihan foto jika tidak ingin mengganti.</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group full">
                        <label>Isi Berita</label>
                        <textarea name="isi" rows="7" placeholder="Tuliskan isi berita..." required><?= e($editData['isi'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <?php if ($editData): ?>
                        <button type="submit" name="edit" class="btn-primary">Simpan Perubahan</button>
                        <a href="data-berita.php" class="btn-secondary">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah" class="btn-primary">Tambah Berita</button>
                        <button type="reset" class="btn-secondary">Reset</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-title">
                <div>
                    <h3>Daftar Berita</h3>
                    <p>Jumlah berita ditemukan: <?= $total; ?></p>
                </div>
            </div>

            <form method="GET" action="data-berita.php" class="search-box">
                <input type="text" name="cari" placeholder="Cari judul atau isi berita..." value="<?= e($cari); ?>">
                <button type="submit">Cari</button>
                <a href="data-berita.php">Reset</a>
            </form>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Judul Berita</th>
                            <th>Tanggal</th>
                            <th>Isi Berita</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($total > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <img class="foto-tabel" src="<?= e(fotoBerita($row['gambar'])); ?>" alt="Foto berita">
                                </td>
                                <td class="judul-tabel"><?= e($row['judul']); ?></td>
                                <td><?= e(date("d-m-Y", strtotime($row['tanggal']))); ?></td>
                                <td class="isi-tabel"><?= e(substr(strip_tags($row['isi']), 0, 90)); ?>...</td>
                                <td>
                                    <div class="aksi">
                                        <a class="btn-edit" href="data-berita.php?edit=<?= (int)$row['id_berita']; ?>">Edit</a>
                                        <form method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                                            <input type="hidden" name="id_berita" value="<?= (int)$row['id_berita']; ?>">
                                            <button type="submit" name="hapus" class="btn-hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="kosong">Berita tidak ditemukan.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
</body>
</html>
