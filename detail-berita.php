
<?php
include "koneksi.php";

function e($nilai) {
    return htmlspecialchars($nilai ?? "", ENT_QUOTES, "UTF-8");
}

// FUNGSI FOTO BERITA
function fotoBerita($gambar) {
    $gambar = trim(str_replace("\\", "/", $gambar ?? ""));

    if (
        $gambar === "" ||
        strpos($gambar, "..") !== false ||
        preg_match('/^(https?:)?\/\//i', $gambar)
    ) {
        return "images/logo.png";
    }

    $gambar = ltrim($gambar, "/");

    if (strpos($gambar, "/") === false) {
        $pilihan = [
            "images/berita/" . basename($gambar),
            "images/" . basename($gambar)
        ];

        foreach ($pilihan as $file) {
            if (is_file(__DIR__ . "/" . $file)) {
                return $file;
            }
        }

        return "images/logo.png";
    }

    if (is_file(__DIR__ . "/" . $gambar)) {
        return $gambar;
    }

    return "images/logo.png";
}

// FORMAT TANGGAL INDONESIA
function tanggalIndonesia($tanggal) {
    $bulan = [
        1 => "Januari", "Februari", "Maret", "April",
        "Mei", "Juni", "Juli", "Agustus",
        "September", "Oktober", "November", "Desember"
    ];

    $waktu = strtotime($tanggal);

    return date("d", $waktu) . " " .
           $bulan[(int)date("n", $waktu)] . " " .
           date("Y", $waktu);
}

// CEK ID BERITA
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: berita.php");
    exit;
}

$id = (int) $_GET['id'];

// AMBIL BERITA DARI DATABASE
$stmt = $koneksi->prepare(
    "SELECT * FROM berita WHERE id_berita = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$berita = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$berita) {
    header("Location: berita.php");
    exit;
}

// CEK APAKAH BERITA SPMB
$judulBerita = strtolower($berita['judul']);

$beritaSPMB =
    strpos($judulBerita, "spmb") !== false ||
    strpos($judulBerita, "penerimaan murid baru") !== false ||
    strpos($judulBerita, "penerimaan siswa baru") !== false;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($berita['judul']); ?> | MTs Al-Jamilah</title>

    <link rel="stylesheet" href="berita-utama.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <div class="logo-section">
        <img src="images/logo.png" alt="Logo Sekolah">
        <h2>MTS SWASTA AL-JAMILAH</h2>
    </div>

    <button class="menu-toggle" aria-label="Buka menu">
        ☰
    </button>

    <ul class="nav-links">
        <li><a href="index.html">HOME</a></li>
        <li><a href="berita.php">BERITA</a></li>
        <li><a href="form.html" class="login-btn">LOGIN</a></li>
    </ul>

</nav>

<!-- DETAIL BERITA -->
<section class="berita">

    <div class="container-berita">

        <div class="judul">
            <h1><?= e($berita['judul']); ?></h1>

            <p class="subjudul">
                <?= e(tanggalIndonesia($berita['tanggal'])); ?>
            </p>
        </div>

        <article class="detail-berita">

            <!-- FOTO BERITA -->
            <img
                src="<?= e(fotoBerita($berita['gambar'])); ?>"
                alt="<?= e($berita['judul']); ?>"
                class="detail-gambar"
            >

            <!-- ISI BERITA -->
            <div class="isi-detail">
                <?= nl2br(e($berita['isi'])); ?>
            </div>

            <!-- TOMBOL PENDAFTARAN KHUSUS SPMB -->
            <?php if ($beritaSPMB): ?>

                <div class="spmb-info">

                    <div class="spmb-teks">
                        <h3>Ingin Bergabung dengan Kami?</h3>

                        <p>
                            Segera daftarkan diri Anda menjadi bagian
                            dari keluarga besar MTs Swasta Al-Jamilah.
                        </p>
                    </div>

                    <a href="ppdb.php" class="btn-daftar">
                        DAFTAR SEKARANG
                        <span>➜</span>
                    </a>

                </div>

            <?php endif; ?>

            <!-- TOMBOL KEMBALI -->
            <div class="area-kembali">
                <a href="berita.php" class="btn-kembali">
                    ← Kembali ke Berita
                </a>
            </div>

        </article>

    </div>

</section>

<!-- FOOTER -->
<footer class="footer">
    <p>
        &copy; 2026 MTs Swasta Al-Jamilah.
        Semua Hak Dilindungi.
    </p>
</footer>

<script src="script.js"></script>

</body>
</html>
