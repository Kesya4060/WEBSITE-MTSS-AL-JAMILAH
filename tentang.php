<?php
include "koneksi.php";
$hasil_siswa = $koneksi->query("SELECT COUNT(*) AS total FROM siswa");
$total_siswa = $hasil_siswa ? (int)$hasil_siswa->fetch_assoc()['total'] : 0;
$hasil_total_guru = $koneksi->query("SELECT COUNT(*) AS total FROM guru");
$total_guru = $hasil_total_guru ? (int)$hasil_total_guru->fetch_assoc()['total'] : 0;
$hasil_daftar_guru = $koneksi->query("SELECT nama_guru, mata_pelajaran, foto FROM guru ORDER BY nama_guru ASC");
function e($nilai) {
    return htmlspecialchars($nilai ?? '', ENT_QUOTES, 'UTF-8');
}
$foto_guru = [
    'hamlis handayani s.ag' => 'images/Kepala sekolah.jpeg',
    'edy kurniawan s.pd' => 'images/pakedy.jpeg',
    'syafrizal s.pd' => 'images/pakizal.jpeg',
    'sri minarni s.pd' => 'images/bukminar1.jpeg',
    'dra. dewi ratna miswati s.pd' => 'images/bukdewi.jpeg',
    'azhar s.pdi' => 'images/pakazhar.jpeg',
    'surahman s.pdi' => 'images/pakrahman.jpeg',
    'farida hanum' => 'images/bukanum2.jpeg',
    'dera yustika s.si' => 'images/bukdera.jpeg',
    'selly syafitri s.sos' => 'images/bukseli.jpeg',
    'kesya soraya' => 'images/key.jpeg',
    'taufiq qurrahman nst' => 'images/paktaufik.jpeg'
];
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Website sekolah</title>
        <link rel="stylesheet" href="tentang.css">
    </head>
    <body>
        <nav class="navbar">
            <div class="logo-section">
                <img src="images/logo.png" alt="Logo sekolah">
                <h2><b>MTS SWASTA AL-JAMILAH</b></h2>
            </div>
            <button class="menu-toggle">&#9776;</button>
            <ul class="nav-links">
                <li><b><a href="index.html">HOME</a></b></li>
                <li class="dropdown">
                    <b><a href="#">Profil</a></b>
                    <div class="dropdown-menu">
                        <b><a href="Sejarah.html">Sejarah Singkat</a></b>
                        <b><a href="Visi-Misi.html">Visi & Misi</a></b>
                        <b><a href="tentang.php">Tentang Kami</a></b>
                    </div>
                     </li>
                <li class="dropdown">
                    <b><a href="#">Program</a></b>
                    <div class="dropdown-menu">
                        <b><a href="Ekstrakulikuler.html">Ekstrakurikuler</a></b>
                        <b><a href="kegiatan.html">Kegiatan</a></b>
                    </div>
                </li>
                <li><b><a href="fasilitas.html">Fasilitas</a></b></li>
                <li><b><a href="berita.php">Berita</a></b></li>
                <li><b><a href="form.html" class="login-btn">Login</a></b></li>
            </ul>
        </nav>
        <section class="tentang-header">
            <h1><b>TENTANG KAMI</b></h1>
            <p>Mengenal lebih dekat MTs Swasta Al-Jamilah</p>
        </section>
        <section class="profil-sekolah">
            <div class="profil-foto">
                <img src="images/sekolahku.jpeg" alt="gedung sekolah">
            </div>
            <div class="profil-text">
                <h2>MTs Swasta Al-Jamilah</h2>
                <p>
                    MTs Swasta Al-Jamilah merupakan lembaga pendidikan yang berkomitmen untuk
                    mencetak genersi yang beriman, berilmu, dan berakhlakul karimah.
                </p>
                <p>
                    Dengan tenaga pendidik yang mampu membuat pembelajaran menjadi seru dan nyaman.
                    Sekolah terus berupaya meningkatkan kualitas pendidikan dan prestasi peserta didiknya.
                </p>
                <p>
                    Kami percaya bahwa pendidikan bukan hanya tentang ilmu pengetahuan, tetapi juga pembentukan
                    karakter dan akhlak mulia.
                </p>
            </div>
        </section>

        <section class="statistik-sekolah">
            <div class="statistik-card">
                <span class="statistik-ikon">🎓</span>
                <div><h3><?= number_format($total_siswa, 0, ',', '.') ?></h3><p>Jumlah Siswa</p></div>
            </div>
            <div class="statistik-card">
                <span class="statistik-ikon">👩‍🏫</span>
                <div><h3><?= number_format($total_guru, 0, ',', '.') ?></h3><p>Jumlah Guru</p></div>
            </div>
        </section>

        <section id="guru">
            <div class="judul-guru">
                <span class="badge">👩‍🏫Data Guru</span>
            <h2>Data Guru MTs Swasta Al-Jamilah</h2>
            </div>
            <div class="garis">
            </div>
            <div class="guru-container">
                <?php if ($hasil_daftar_guru && $hasil_daftar_guru->num_rows > 0): ?>
                    <?php while ($guru = $hasil_daftar_guru->fetch_assoc()): ?>
                        <?php
                            $nama = $guru['nama_guru'] ?? '';
                            $kunci_foto = strtolower(trim($nama));
                            $foto = !empty($guru['foto']) ? 'images/guru/' . $guru['foto'] : ($foto_guru[$kunci_foto] ?? 'images/logo.png');
                        ?>
                        <div class="guru-card">
                            <img src="<?= e($foto) ?>" alt="Foto <?= e($nama) ?>">
                            <div class="guru-info">
                                <h3><?= e($nama) ?></h3>
                                <p><?= e($guru['mata_pelajaran'] ?? 'Tenaga Pendidik') ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Data guru belum tersedia.</p>
                <?php endif; ?>
                </div>
        </section>
       <section class="lokasi">

    <div class="container">

        <div class="lokasi-heading">
            <h2>Temukan Lokasi Kami</h2>
            <p>
                MTs Swasta Al-Jamilah berlokasi di Dusun Sei Mati,
                Desa Alur Gadung, Kecamatan Sawit Seberang,
                Kabupaten Langkat, Sumatera Utara.
            </p>
        </div>

        <div class="maps">
            <iframe
                src="https://www.google.com/maps?q=MTs+Swasta+Al-Jamilah+Alur+Gadung+Sawit+Seberang+Langkat&output=embed"
                width="100%"
                height="400"
                style="border:0;"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <div class="lokasi-footer">
            <span>🌿 MTs Swasta Al-Jamilah</span>
            <span>📍 Kabupaten Langkat, Sumatera Utara</span>
        </div>

    </div>

</section>
        <footer>
                <div class=" footer-container">
                    <div class="footer-kiri">
                        <h3>MTs Swasta Al-Jamilah</h3>
					<p>&#128205; Alur Gadung, Kecamatan Sawit Seberang, Kabupaten Langkat</p>
					<p>&#9742; Kontak: 0853 7387 0257(Syafrizal S.Pd)</p>
					<p>&#9993; Email: mtsaljamlah.gmail.com</p>
                </div>
                <div class="footer-kanan">
                    <h3>Ikuti Kami</h3>
                     <p>
                        Ikuti media sosial resmi sekolah untuk
                        mendapatkan informasi terbaru.
                    </p>
                    <div class="sosmed">
                        <a href="#">👍 Facebook</a>
                        <a href="#">📸 Instagram</a>
                        <a href="#">💬 WhatsApp</a>
                    </div>
                    </div>
                    </div>
                    <hr>
                    <p class="copyright">
                        © 2026 MTs Swasta Al-Jamilah. All Rights Reserved | Design by: Kesya_Soraya
                    </p>
            </footer>
            <script src="script.js"></script>
        </body>
        </html>