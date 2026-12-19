
<?php
include "koneksi.php";

function e($nilai) {
    return htmlspecialchars($nilai ?? "", ENT_QUOTES, "UTF-8");
}

function fotoBerita($gambar) {
    $gambar = trim(str_replace("\\", "/", $gambar ?? ""));

    if ($gambar === "" || strpos($gambar, "..") !== false ||
        preg_match('/^(https?:)?\/\//i', $gambar)) {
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

function ringkasan($isi) {
    $isi = trim(strip_tags($isi));

    if (function_exists("mb_strimwidth")) {
        return mb_strimwidth($isi, 0, 150, "...");
    }

    return strlen($isi) > 150
        ? substr($isi, 0, 147) . "..."
        : $isi;
}

$result = $koneksi->query(
    "SELECT * FROM berita ORDER BY tanggal DESC, id_berita DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Berita | MTs Swasta Al-Jamilah</title>

    <link rel="stylesheet" href="berita-utama.css">
</head>

<body>

<nav class="navbar">

    <div class="logo-section">
        <img src="images/logo.png" alt="Logo Sekolah">
        <h2>MTS SWASTA AL-JAMILAH</h2>
    </div>

    <button class="menu-toggle" aria-label="Buka menu">☰</button>

    <ul class="nav-links">

        <li><a href="index.html"><b>HOME</b></a></li>

        <li class="dropdown">
            <a href="#"><b>PROFIL</b></a>
            <div class="dropdown-menu">
                <a href="Sejarah.html"><b>Sejarah Singkat</b></a>
                <a href="Visi-Misi.html"><b>Visi & Misi</b></a>
                <a href="Tentang.php"><b>Tentang</b></a>
            </div>
        </li>

        <li class="dropdown">
            <a href="#"><b>PROGRAM</b></a>
            <div class="dropdown-menu">
                <a href="Ekstrakulikuler.html"><b>Ekstrakurikuler</b></a>
                <a href="kegiatan.html"><b>Kegiatan</b></a>
            </div>
        </li>

        <li><a href="fasilitas.html"><b>FASILITAS</b></a></li>
        <li><a href="berita.php"><b>BERITA</b></a></li>
        <li><a href="form.html" class="login-btn"><b>LOGIN</b></a></li>

    </ul>

</nav>


<section class="berita">

    <div class="container-berita">

        <div class="judul">
            <h1>BERITA SEKOLAH</h1>
            <p class="subjudul">
                Informasi dan kegiatan terbaru MTs Swasta Al-Jamilah
            </p>
        </div>

        <div class="berita-grid">

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <div class="berita-card">

                        <div class="gambar-wrapper">

                            <img
                                src="<?= e(fotoBerita($row['gambar'])); ?>"
                                alt="<?= e($row['judul']); ?>"
                                class="gambar-berita"
                            >

                        </div>

                        <div class="isi">

                            <span class="tanggal-berita">
                                <?= e(tanggalIndonesia($row['tanggal'])); ?>
                            </span>

                            <h3><?= e($row['judul']); ?></h3>

                            <p><?= e(ringkasan($row['isi'])); ?></p>

                            <a
                                href="detail-berita.php?id=<?= (int)$row['id_berita']; ?>"
                                class="btn-baca"
                            >
                                Baca Selengkapnya
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="berita-kosong">
                    <h3>Belum Ada Berita</h3>
                    <p>Berita sekolah akan ditampilkan di sini.</p>
                </div>

            <?php endif; ?>

        </div>

    </div>

</section>


<footer class="footer">
    <p>
        &copy; 2026 MTs Swasta Al-Jamilah.
        Semua Hak Dilindungi.
    </p>
</footer>

<script src="script.js"></script>

</body>
</html>
