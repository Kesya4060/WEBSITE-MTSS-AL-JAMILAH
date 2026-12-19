
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: form.html");
    exit;
}

include "koneksi.php";
date_default_timezone_set('Asia/Jakarta');

// Fungsi keamanan tampilan
function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

// Filter
$filter_nama = trim($_GET['nama_guru'] ?? '');
$filter_tanggal = trim($_GET['tanggal'] ?? '');

// Validasi tanggal
if (
    $filter_tanggal !== '' &&
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $filter_tanggal)
) {
    $filter_tanggal = '';
}

// Mengambil daftar guru
$query_guru = $koneksi->query("
    SELECT DISTINCT nama_guru
    FROM absensi_guru
    ORDER BY nama_guru ASC
");

if (!$query_guru) {
    die("Gagal mengambil data guru: " . e($koneksi->error));
}

// Mengambil data absensi
$stmt = $koneksi->prepare("
    SELECT *
    FROM absensi_guru
    WHERE (? = '' OR nama_guru = ?)
    AND (? = '' OR tanggal = ?)
    ORDER BY tanggal DESC, jam DESC
");

if (!$stmt) {
    die("Gagal mengambil data absensi: " . e($koneksi->error));
}

$stmt->bind_param(
    "ssss",
    $filter_nama,
    $filter_nama,
    $filter_tanggal,
    $filter_tanggal
);

$stmt->execute();
$hasil_absensi = $stmt->get_result();

$data_absensi = [];

while ($baris = $hasil_absensi->fetch_assoc()) {
    $data_absensi[] = $baris;
}

$stmt->close();

// Menghitung jumlah absensi
$total_absensi = count($data_absensi);
$total_masuk = 0;
$total_pulang = 0;

foreach ($data_absensi as $data) {
    if ($data['jenis_absensi'] === 'Masuk') {
        $total_masuk++;
    } elseif ($data['jenis_absensi'] === 'Pulang') {
        $total_pulang++;
    }
}

$nama_admin = e($_SESSION['nama_admin'] ?? 'Admin');
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Absensi Guru | MTs Al-Jamilah</title>

    <link rel="stylesheet" href="data-absensi.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <img src="images/logo.png" alt="Logo Sekolah">
        <h3>MTs AL-JAMILAH</h3>
    </div>

    <div class="menu">

        <a href="admin.php">
            <span>⌂</span> Dashboard
        </a>

        <a href="data-admin.php">
            <span>♙</span> Data Admin
        </a>

        <a href="data-ppdb.php">
            <span>▤</span> Data PPDB
        </a>

        <a href="data-siswa.php">
            <span>♟</span> Data Siswa
        </a>

        <a href="data-guru.php">
            <span>♙</span> Data Guru
        </a>

        <a href="data-berita.php">
            <span>▣</span> Data Berita
        </a>

        <a href="data-absensi.php" class="active">
            <span>▦</span> Data Absensi
        </a>

        <a href="logout.php" class="logout">
            <span>⇥</span> Keluar
        </a>

    </div>
</div>

<!-- KONTEN UTAMA -->
<main class="main-content">

    <!-- HEADER -->
    <header class="header">

        <div>
            <h2>Data Absensi Guru</h2>
            <p>Panel pengelolaan absensi guru MTs Al-Jamilah</p>
        </div>

        <div class="admin-info">
            <div class="admin-icon">
                <?php echo strtoupper(substr($nama_admin, 0, 1)); ?>
            </div>

            <span><?php echo $nama_admin; ?></span>
        </div>

    </header>

    <!-- WELCOME -->
    <section class="welcome">

        <h2>Data Kehadiran Guru</h2>

        <p>
            Halaman ini digunakan untuk melihat seluruh data
            kehadiran guru, foto bukti absensi, serta lokasi
            absensi melalui Google Maps.
        </p>

    </section>

    <!-- STATISTIK -->
    <section class="statistik">

        <div class="stat-card">

            <div class="stat-icon">▦</div>

            <div>
                <p>Total Data</p>
                <h2><?php echo $total_absensi; ?></h2>
                <span>Data sesuai filter</span>
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-icon">↗</div>

            <div>
                <p>Absensi Masuk</p>
                <h2><?php echo $total_masuk; ?></h2>
                <span>Catatan masuk</span>
            </div>

        </div>

        <div class="stat-card">

            <div class="stat-icon">↙</div>

            <div>
                <p>Absensi Pulang</p>
                <h2><?php echo $total_pulang; ?></h2>
                <span>Catatan pulang</span>
            </div>

        </div>

    </section>

    <!-- FILTER -->
    <section class="filter-card">

        <div class="section-heading">

            <div>
                <h3>Filter Absensi</h3>
                <p>Cari data berdasarkan nama guru atau tanggal.</p>
            </div>

        </div>

        <form method="GET" action="data-absensi.php" class="filter-form">

            <div class="filter-input">

                <label>Nama Guru</label>

                <select name="nama_guru">

                    <option value="">Semua Guru</option>

                    <?php while ($guru = $query_guru->fetch_assoc()) { ?>

                        <option
                            value="<?php echo e($guru['nama_guru']); ?>"
                            <?php echo ($filter_nama === $guru['nama_guru']) ? 'selected' : ''; ?>
                        >
                            <?php echo e($guru['nama_guru']); ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="filter-input">

                <label>Tanggal Absensi</label>

                <input
                    type="date"
                    name="tanggal"
                    value="<?php echo e($filter_tanggal); ?>"
                >

            </div>

            <button type="submit" class="btn-filter">
                Cari Data
            </button>

            <a href="data-absensi.php" class="btn-reset">
                Reset
            </a>

        </form>

    </section>

    <!-- TABEL DATA -->
    <section class="table-card">

        <div class="section-heading">

            <div>
                <h3>Riwayat Absensi Guru</h3>
                <p>Daftar seluruh data absensi yang masuk.</p>
            </div>

        </div>

        <div class="table-responsive">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Jenis Absensi</th>
                        <th>Foto</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($total_absensi > 0) { ?>

                    <?php $no = 1; ?>

                    <?php foreach ($data_absensi as $data) { ?>

                        <tr>

                            <td><?php echo $no++; ?></td>

                            <td class="nama-guru">
                                <?php echo e($data['nama_guru']); ?>
                            </td>

                            <td>
                                <?php echo e($data['mata_pelajaran']); ?>
                            </td>

                            <td>
                                <?php
                                echo date(
                                    'd-m-Y',
                                    strtotime($data['tanggal'])
                                );
                                ?>
                            </td>

                            <td>
                                <?php echo e($data['jam']); ?>
                            </td>

                            <td>

                                <?php if ($data['jenis_absensi'] === 'Masuk') { ?>

                                    <span class="badge-masuk">
                                        Masuk
                                    </span>

                                <?php } else { ?>

                                    <span class="badge-pulang">
                                        Pulang
                                    </span>

                                <?php } ?>

                            </td>

                            <!-- FOTO -->
                            <td>

                                <?php if (!empty($data['foto'])) { ?>

                                    <a
                                        href="<?php echo e($data['foto']); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-foto"
                                    >
                                        Lihat Foto
                                    </a>

                                <?php } else { ?>

                                    <span class="tidak-ada">
                                        Tidak ada
                                    </span>

                                <?php } ?>

                            </td>

                            <!-- GOOGLE MAPS -->
                            <td>

                                <?php
                                $lat = $data['latitude'];
                                $lng = $data['longitude'];

                                $koordinat_valid =
                                    is_numeric($lat) &&
                                    is_numeric($lng) &&
                                    $lat >= -90 &&
                                    $lat <= 90 &&
                                    $lng >= -180 &&
                                    $lng <= 180;
                                ?>

                                <?php if ($koordinat_valid) { ?>

                                    <a
                                        href="https://www.google.com/maps/search/?api=1&query=<?php echo rawurlencode($lat . ',' . $lng); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-lokasi"
                                    >
                                        <span>📍</span> Google Maps
                                    </a>

                                <?php } else { ?>

                                    <span class="tidak-ada">
                                        Tidak tersedia
                                    </span>

                                <?php } ?>

                            </td>

                            <!-- STATUS -->
                            <td>
                                <span class="badge-status">
                                    <?php echo e($data['status']); ?>
                                </span>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="9" class="kosong">
                            Belum ada data absensi guru.
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
