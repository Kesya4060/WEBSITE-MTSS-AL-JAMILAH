
<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: form.html");
    exit;
}

include "koneksi.php";

// Nama admin yang sedang login
$nama_tampil = trim($_SESSION['nama_admin'] ?? 'Admin');
if ($nama_tampil === '') {
    $nama_tampil = 'Admin';
}
$nama_aman = htmlspecialchars($nama_tampil, ENT_QUOTES, 'UTF-8');
$inisial_admin = strtoupper(substr($nama_tampil, 0, 1));

// TOTAL DATA
$query_total = "SELECT COUNT(*) AS total FROM pendaftaran_siswa";
$hasil_total = $koneksi->query($query_total);
$total_ppdb = $hasil_total->fetch_assoc()['total'];

// TOTAL SISWA
$hasil_siswa = $koneksi->query("SELECT COUNT(*) AS total FROM siswa");
$total_siswa = $hasil_siswa->fetch_assoc()['total'];

// TOTAL GURU
$hasil_guru = $koneksi->query("SELECT COUNT(*) AS total FROM guru");
$total_guru = $hasil_guru->fetch_assoc()['total'];

// TOTAL ABSENSI HARI INI
$hasil_absensi = $koneksi->query("
    SELECT COUNT(*) AS total
    FROM absensi_guru
    WHERE tanggal = CURDATE()
");

$total_absensi = $hasil_absensi->fetch_assoc()['total'];

// PENDAFTAR TERBARU
$query_terbaru = "SELECT * FROM pendaftaran_siswa
                  ORDER BY id_siswa DESC LIMIT 5";
$data_terbaru = $koneksi->query($query_terbaru);

if (!$hasil_total || !$hasil_siswa || !$hasil_guru || !$data_terbaru) {
    die("Gagal mengambil data: " . $koneksi->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | MTs Al Jamilah</title>

    <link rel="stylesheet" href="min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<aside class="sidebar">

    <div class="logo-sekolah">
        <img src="images/logo.png" alt="Logo MTsS Al Jamilah">
        <h2>ADMIN</h2><br>
        <p>MTs Swasta Al Jamilah</p>
    </div>

    <nav class="menu">
        <a href="admin.php" class="active">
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
             
             <a href="data-absensi.php">
    <span class="menu-icon">▦</span>
    Data Absensi
</a>

        <a href="logout.php" class="logout">
            <span class="menu-icon">⇥</span>
            Keluar
        </a>
    </nav>

</aside>

<main class="main">

    <header class="header">

        <div>
            <h2>Dashboard Admin</h2>
            <p>Panel Administrasi MTs Swasta Al Jamilah</p>
        </div>

        <div class="admin-info">
            <div class="admin-icon"><?php echo htmlspecialchars($inisial_admin, ENT_QUOTES, 'UTF-8'); ?></div>

            <span>
                <?php echo $nama_aman; ?>
            </span>
        </div>

    </header>

    <section class="content">

        <div class="welcome">
            <h2>Selamat Datang, <?php echo $nama_aman; ?>!</h2>
            <p>
                Selamat datang di Sistem Informasi Sekolah
                MTs Swasta Al Jamilah.
            </p>
        </div>

        <!-- KARTU STATISTIK -->
        <div class="statistik">

            <div class="stat-card">
                <div class="stat-icon">PP</div>
                <div>
                    <p>Total Pendaftar PPDB</p>
                    <h2><?php echo $total_ppdb; ?></h2>
                    <span>Calon siswa baru</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">S</div>
                <div>
                    <p>Total Data Siswa</p>
                    <h2><?php echo $total_siswa; ?></h2>
                    <span>Siswa terdaftar</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">G</div>
                <div>
                    <p>Total Data Guru</p>
                    <h2><?php echo $total_guru; ?></h2>
                    <span>Guru terdaftar</span>
                </div>
            </div>
            <div class="stat-card">
    <div class="stat-icon">A</div>
    <div>
        <p>Absensi Hari Ini</p>
        <h2><?php echo $total_absensi; ?></h2>
        <span>Data absensi guru</span>
    </div>
</div>

        </div>

        <!-- GRAFIK DATA -->
        <div class="grafik-card">

            <div class="grafik-heading">
                <h3>Grafik Data Guru dan Siswa</h3>
                <p>Statistik jumlah guru dan siswa MTs Swasta Al Jamilah.</p>
            </div>

            <div class="grafik-container">
                <canvas id="grafikSekolah"></canvas>
            </div>

        </div>

        <!-- DATA TERBARU -->
        <div class="table-card">

            <div class="table-heading">
                <div>
                    <h3>Pendaftar PPDB Terbaru</h3>
                    <p>Menampilkan maksimal 5 pendaftar terakhir.</p>
                </div>

                <a href="data-ppdb.php" class="lihat-semua">
                    Lihat Semua →
                </a>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Asal Sekolah</th>
                            <th>No. HP</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $no = 1;

                    if ($data_terbaru->num_rows > 0) {
                        while ($siswa = $data_terbaru->fetch_assoc()) {
                    ?>

                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($siswa['nisn']); ?></td>
                            <td><?php echo htmlspecialchars($siswa['nama_siswa']); ?></td>
                            <td><?php echo htmlspecialchars($siswa['asal_sekolah'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($siswa['no_hp'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($siswa['tanggal_daftar']); ?></td>
                        </tr>

                    <?php
                        }
                    } else {
                    ?>

                        <tr>
                            <td colspan="6" class="empty-data">
                                Belum ada pendaftar PPDB.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <a href="data-ppdb.php" class="tombol-data">
                Lihat Data Pendaftar
            </a>

        </div>

    </section>

</main>

<!-- SCRIPT GRAFIK -->
<script>
const grafik = document.getElementById('grafikSekolah');

new Chart(grafik, {
    type: 'bar',

    data: {
        labels: ['Siswa', 'Guru'],

        datasets: [{
            label: 'Jumlah Data',
            data: [
                <?php echo (int)$total_siswa; ?>,
                <?php echo (int)$total_guru; ?>
            ],

            backgroundColor: [
                '#087f5b',
                '#d4af37'
            ],

            borderRadius: 8,
            barThickness: 75
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                display: false
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
</script>

</body>
</html>
