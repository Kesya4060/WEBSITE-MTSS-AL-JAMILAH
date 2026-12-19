
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: form.html");
    exit;
}

include "koneksi.php";

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

$pesan = "";
$jenis_pesan = "";

// PROSES TAMBAH, EDIT, DAN HAPUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    // TAMBAH ADMIN
    if ($aksi === 'tambah') {
        $nama = trim($_POST['nama_admin'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $username === '' || $password === '') {
            $pesan = "Semua kolom wajib diisi!";
            $jenis_pesan = "error";
        } else {
            $stmt = $koneksi->prepare(
                "INSERT INTO admin (nama_admin, username, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param("sss", $nama, $username, $password);

            if ($stmt->execute()) {
                header("Location: data-admin.php?status=tambah");
                exit;
            } else {
                $pesan = "Gagal menambahkan admin. Pastikan username belum digunakan.";
                $jenis_pesan = "error";
            }

            $stmt->close();
        }
    }

    // EDIT ADMIN
    elseif ($aksi === 'edit') {
        $id = (int)($_POST['id_admin'] ?? 0);
        $nama = trim($_POST['nama_admin'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($id <= 0 || $nama === '' || $username === '') {
            $pesan = "Nama dan username wajib diisi!";
            $jenis_pesan = "error";
        } else {
            if ($password !== '') {
                $stmt = $koneksi->prepare(
                    "UPDATE admin
                     SET nama_admin = ?, username = ?, password = ?
                     WHERE id_admin = ?"
                );
                $stmt->bind_param("sssi", $nama, $username, $password, $id);
            } else {
                $stmt = $koneksi->prepare(
                    "UPDATE admin
                     SET nama_admin = ?, username = ?
                     WHERE id_admin = ?"
                );
                $stmt->bind_param("ssi", $nama, $username, $id);
            }

            if ($stmt->execute()) {
                // Perbarui nama sesi jika admin mengedit akunnya sendiri
                if ($id === (int)$_SESSION['id_admin']) {
                    $_SESSION['nama_admin'] = $nama;
                }

                header("Location: data-admin.php?status=edit");
                exit;
            } else {
                $pesan = "Gagal mengubah data. Pastikan username belum digunakan.";
                $jenis_pesan = "error";
            }

            $stmt->close();
        }
    }

    // HAPUS ADMIN
    elseif ($aksi === 'hapus') {
        $id = (int)($_POST['id_admin'] ?? 0);

        if ($id === (int)$_SESSION['id_admin']) {
            $pesan = "Akun yang sedang digunakan tidak boleh dihapus!";
            $jenis_pesan = "error";
        } elseif ($id <= 0) {
            $pesan = "ID admin tidak valid.";
            $jenis_pesan = "error";
        } else {
            $stmt = $koneksi->prepare(
                "DELETE FROM admin WHERE id_admin = ?"
            );
            $stmt->bind_param("i", $id);

            if ($stmt->execute() && $stmt->affected_rows > 0) {
                header("Location: data-admin.php?status=hapus");
                exit;
            } else {
                $pesan = "Gagal menghapus admin atau data tidak ditemukan.";
                $jenis_pesan = "error";
            }

            $stmt->close();
        }
    }
}

// PESAN BERHASIL
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'tambah') {
        $pesan = "Admin berhasil ditambahkan!";
    } elseif ($_GET['status'] === 'edit') {
        $pesan = "Data admin berhasil diperbarui!";
    } elseif ($_GET['status'] === 'hapus') {
        $pesan = "Admin berhasil dihapus!";
    }

    if ($pesan !== '') {
        $jenis_pesan = "success";
    }
}

// AMBIL DATA ADMIN UNTUK FORM EDIT
$edit_admin = null;

if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];

    $stmt = $koneksi->prepare(
        "SELECT id_admin, nama_admin, username
         FROM admin WHERE id_admin = ?"
    );
    $stmt->bind_param("i", $id_edit);
    $stmt->execute();

    $hasil_edit = $stmt->get_result();
    $edit_admin = $hasil_edit->fetch_assoc();

    $stmt->close();
}

// AMBIL SEMUA DATA ADMIN
$data_admin = $koneksi->query(
    "SELECT id_admin, nama_admin, username
     FROM admin ORDER BY id_admin ASC"
);

if (!$data_admin) {
    die("Gagal mengambil data admin: " . e($koneksi->error));
}

$nama_tampil = $_SESSION['nama_admin'] ?? 'Admin';
$inisial = strtoupper(substr($nama_tampil, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Admin | MTs Al Jamilah</title>
    <link rel="stylesheet" href="data-admin.css">
</head>
<body>

<aside class="sidebar">
    <div class="logo-sekolah">
        <img src="images/logo.png" alt="Logo Sekolah">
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

        <a href="data-ppdb.php">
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

<main class="main">

    <header class="header">
        <div>
            <h2>Data Admin</h2>
            <p>Pengelolaan akun administrator sekolah</p>
        </div>

        <div class="admin-info">
            <div class="admin-icon"><?= e($inisial) ?></div>
            <span><?= e($nama_tampil) ?></span>
        </div>
    </header>

    <section class="content">

        <div class="welcome">
            <h2>Pengelolaan Data Admin</h2>
            <p>
                Halaman ini digunakan untuk mengatur akun administrator
                MTs Swasta Al Jamilah.
            </p>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert <?= e($jenis_pesan) ?>">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        <!-- FORM TAMBAH / EDIT -->
        <div class="form-card">

            <h3>
                <?= $edit_admin ? 'Edit Data Admin' : 'Tambah Admin Baru' ?>
            </h3>

            <form method="POST" action="data-admin.php">

                <input type="hidden" name="aksi"
                    value="<?= $edit_admin ? 'edit' : 'tambah' ?>">

                <?php if ($edit_admin): ?>
                    <input type="hidden" name="id_admin"
                        value="<?= e($edit_admin['id_admin']) ?>">
                <?php endif; ?>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Admin</label>
                        <input type="text" name="nama_admin"
                            placeholder="Masukkan nama admin"
                            value="<?= e($edit_admin['nama_admin'] ?? '') ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username"
                            placeholder="Masukkan username"
                            value="<?= e($edit_admin['username'] ?? '') ?>"
                            required>
                    </div>

                    <div class="form-group full">
                        <label>
                            Password
                            <?php if ($edit_admin): ?>
                                <small>(Kosongkan jika tidak ingin mengganti password)</small>
                            <?php endif; ?>
                        </label>

                        <input type="password" name="password"
                            placeholder="<?= $edit_admin ? 'Masukkan password baru jika ingin mengganti' : 'Masukkan password' ?>"
                            <?= $edit_admin ? '' : 'required' ?>>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-simpan">
                        <?= $edit_admin ? 'Simpan Perubahan' : 'Tambah Admin' ?>
                    </button>

                    <?php if ($edit_admin): ?>
                        <a href="data-admin.php" class="btn-batal">Batal</a>
                    <?php endif; ?>
                </div>

            </form>
        </div>

        <!-- TABEL DATA ADMIN -->
        <div class="table-card">

            <div class="table-heading">
                <div>
                    <h3>Daftar Administrator</h3>
                    <p>Daftar akun yang memiliki akses ke dashboard.</p>
                </div>

                <div class="total-admin">
                    Total Admin: <?= $data_admin->num_rows ?>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Admin</th>
                            <th>Username</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                    $no = 1;

                    if ($data_admin->num_rows > 0):
                        while ($admin = $data_admin->fetch_assoc()):
                            $admin_aktif =
                                ((int)$admin['id_admin'] === (int)$_SESSION['id_admin']);
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($admin['nama_admin']) ?></td>
                            <td><?= e($admin['username']) ?></td>
                            <td>
                                <?php if ($admin_aktif): ?>
                                    <span class="status aktif">Sedang Login</span>
                                <?php else: ?>
                                    <span class="status biasa">Administrator</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="aksi">
                                    <a class="btn-edit"
                                       href="data-admin.php?edit=<?= (int)$admin['id_admin'] ?>">
                                        Edit
                                    </a>

                                    <?php if (!$admin_aktif): ?>
                                        <form method="POST" action="data-admin.php"
                                            onsubmit="return confirm('Yakin ingin menghapus admin ini?');">
                                            <input type="hidden" name="aksi" value="hapus">
                                            <input type="hidden" name="id_admin"
                                                value="<?= (int)$admin['id_admin'] ?>">
                                            <button type="submit" class="btn-hapus">
                                                Hapus
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="tidak-bisa">Akun Anda</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada data admin.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>

    </section>
</main>

</body>
</html>
