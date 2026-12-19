
<?php
include "koneksi.php";

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

$pesan = "";
$jenisPesan = "";

// Mengambil daftar guru dari database
$daftarGuru = [];

$queryGuru = $koneksi->query(
    "SELECT nama_guru, mata_pelajaran FROM guru ORDER BY nama_guru ASC"
);

if ($queryGuru) {
    while ($guru = $queryGuru->fetch_assoc()) {
        $daftarGuru[] = $guru;
    }
}

// Memproses pengiriman absensi
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $namaGuru = trim($_POST["nama_guru"] ?? "");
    $mataPelajaran = trim($_POST["mata_pelajaran"] ?? "");
    $jenisAbsensi = $_POST["jenis_absensi"] ?? "";
    $latitude = $_POST["latitude"] ?? "";
    $longitude = $_POST["longitude"] ?? "";

    $tanggal = date("Y-m-d");
    $jam = date("H:i:s");

    // Validasi data guru
    $guruValid = false;

    foreach ($daftarGuru as $guru) {
        if (
            $guru["nama_guru"] === $namaGuru &&
            $guru["mata_pelajaran"] === $mataPelajaran
        ) {
            $guruValid = true;
            break;
        }
    }

    if (!$guruValid) {
        $pesan = "Nama guru atau mata pelajaran tidak valid.";
        $jenisPesan = "error";

    } elseif (!in_array($jenisAbsensi, ["Masuk", "Pulang"], true)) {
        $pesan = "Jenis absensi tidak valid.";
        $jenisPesan = "error";

    } elseif (
        !is_numeric($latitude) ||
        !is_numeric($longitude) ||
        abs((float)$latitude) > 90 ||
        abs((float)$longitude) > 180
    ) {
        $pesan = "Lokasi GPS belum berhasil diperoleh.";
        $jenisPesan = "error";

    } elseif (
        !isset($_FILES["foto"]) ||
        $_FILES["foto"]["error"] !== UPLOAD_ERR_OK
    ) {
        $pesan = "Silakan ambil foto bukti absensi terlebih dahulu.";
        $jenisPesan = "error";

    } else {

        // Memeriksa apakah guru sudah absen
        $cek = $koneksi->prepare(
            "SELECT id_absensi FROM absensi_guru
             WHERE nama_guru = ? AND tanggal = ? AND jenis_absensi = ?"
        );

        $cek->bind_param(
            "sss",
            $namaGuru,
            $tanggal,
            $jenisAbsensi
        );

        $cek->execute();
        $hasilCek = $cek->get_result();

        if ($hasilCek->num_rows > 0) {

            $pesan = "Absensi " . $jenisAbsensi .
                     " hari ini sudah pernah dikirim.";
            $jenisPesan = "error";

        } else {

            // Validasi ukuran dan jenis foto
            $foto = $_FILES["foto"];
            $ukuranMaksimal = 2 * 1024 * 1024;

            if ($foto["size"] > $ukuranMaksimal) {

                $pesan = "Ukuran foto maksimal 2 MB.";
                $jenisPesan = "error";

            } else {

                $infoFoto = getimagesize($foto["tmp_name"]);
                $mime = $infoFoto["mime"] ?? "";

                $tipeDiizinkan = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (!$infoFoto || !isset($tipeDiizinkan[$mime])) {

                    $pesan = "Format foto harus JPG, PNG, atau WEBP.";
                    $jenisPesan = "error";

                } else {

                    // Membuat folder penyimpanan foto
                    $folder = "images/absensi/";

                    if (!is_dir($folder)) {
                        mkdir($folder, 0775, true);
                    }

                    $namaFile = "absensi_" .
                                bin2hex(random_bytes(12)) .
                                "." . $tipeDiizinkan[$mime];

                    $lokasiFoto = $folder . $namaFile;

                    if (move_uploaded_file(
                        $foto["tmp_name"],
                        $lokasiFoto
                    )) {

                        // Menyimpan data ke database
                        $simpan = $koneksi->prepare(
                            "INSERT INTO absensi_guru
                            (nama_guru, mata_pelajaran, tanggal, jam,
                            jenis_absensi, foto, latitude, longitude)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                        );

                        $lat = (float)$latitude;
                        $lng = (float)$longitude;

                        $simpan->bind_param(
                            "ssssssdd",
                            $namaGuru,
                            $mataPelajaran,
                            $tanggal,
                            $jam,
                            $jenisAbsensi,
                            $lokasiFoto,
                            $lat,
                            $lng
                        );

                        if ($simpan->execute()) {

                            $pesan = "Absensi berhasil dikirim! Terima kasih.";
                            $jenisPesan = "success";

                        } else {

                            if (file_exists($lokasiFoto)) {
                                unlink($lokasiFoto);
                            }

                            $pesan = "Gagal menyimpan absensi ke database.";
                            $jenisPesan = "error";
                        }

                    } else {

                        $pesan = "Foto gagal diunggah.";
                        $jenisPesan = "error";
                    }
                }
            }
        }

        $cek->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Absensi Guru | MTs Al-Jamilah</title>

    <link rel="stylesheet" href="absensi.css">

    <!-- Leaflet untuk peta -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >
</head>

<body>

<div class="halaman-absensi">

    <header class="header-absensi">
        <img src="images/logo.png" alt="Logo Sekolah">

        <div>
            <h2>MTs SWASTA AL-JAMILAH</h2>
            <p>Sistem Absensi Guru</p>
        </div>
    </header>

    <main class="container-absensi">

        <div class="judul-absensi">
            <span>ABSENSI DIGITAL</span>
            <h1>Absensi Guru</h1>
            <p>Silakan isi data kehadiran dengan benar.</p>
        </div>

        <?php if ($pesan !== ""): ?>
            <div class="pesan <?= e($jenisPesan); ?>">
                <?= e($pesan); ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data"
              id="formAbsensi">

            <div class="form-group">
                <label>Nama Guru</label>

                <select name="nama_guru" id="nama_guru" required>
                    <option value="">-- Pilih Nama Guru --</option>

                    <?php foreach ($daftarGuru as $guru): ?>
                        <option
                            value="<?= e($guru['nama_guru']); ?>"
                            data-mapel="<?= e($guru['mata_pelajaran']); ?>"
                        >
                            <?= e($guru['nama_guru']); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label>Mata Pelajaran</label>

                <input
                    type="text"
                    name="mata_pelajaran"
                    id="mata_pelajaran"
                    placeholder="Otomatis muncul"
                    readonly
                    required
                >
            </div>

            <div class="form-group">
                <label>Jenis Absensi</label>

                <select name="jenis_absensi" required>
                    <option value="">-- Pilih Absensi --</option>
                    <option value="Masuk">Absen Masuk</option>
                    <option value="Pulang">Absen Pulang</option>
                </select>
            </div>

            <div class="garis-pemisah"></div>

            <div class="form-group">
                <label>Foto Bukti Kehadiran</label>

                <div class="kamera-box">
                    <div class="ikon-kamera">📷</div>

                    <p>Ambil foto sebagai bukti kehadiran.</p>

                    <input
                        type="file"
                        name="foto"
                        id="foto"
                        accept="image/*"
                        capture="environment"
                        required
                    >

                    <img id="previewFoto" alt="Preview foto">
                </div>
            </div>

            <div class="garis-pemisah"></div>

            <div class="form-group">
                <label>Lokasi Kehadiran</label>

                <button
                    type="button"
                    class="btn-lokasi"
                    id="btnLokasi"
                >
                    📍 Ambil Lokasi Saya
                </button>

                <p id="statusLokasi">
                    Lokasi belum diambil.
                </p>

                <div id="peta"></div>

                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
            </div>

            <button type="submit" class="btn-kirim">
                KIRIM ABSENSI
            </button>

        </form>

        <a href="index.html" class="btn-kembali">
            ← Kembali ke Website
        </a>

    </main>

    <footer>
        © <?= date("Y"); ?> MTs Swasta Al-Jamilah
    </footer>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const pilihanGuru = document.getElementById("nama_guru");
const mapel = document.getElementById("mata_pelajaran");

pilihanGuru.addEventListener("change", function() {
    const opsi = this.options[this.selectedIndex];
    mapel.value = opsi.dataset.mapel || "";
});

// Preview foto
document.getElementById("foto").addEventListener("change", function() {
    const file = this.files[0];
    const preview = document.getElementById("previewFoto");

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";
    } else {
        preview.style.display = "none";
    }
});

// Peta
const peta = L.map("peta").setView([-1.0, 100.0], 5);

L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "&copy; OpenStreetMap"
}).addTo(peta);

let penanda = null;
let lokasiDidapat = false;

// Ambil GPS
document.getElementById("btnLokasi").addEventListener("click", function() {

    const status = document.getElementById("statusLokasi");

    if (!navigator.geolocation) {
        status.textContent = "Browser tidak mendukung GPS.";
        return;
    }

    status.textContent = "Sedang mengambil lokasi...";

    navigator.geolocation.getCurrentPosition(
        function(posisi) {

            const lat = posisi.coords.latitude;
            const lng = posisi.coords.longitude;

            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;

            lokasiDidapat = true;

            if (penanda) {
                peta.removeLayer(penanda);
            }

            penanda = L.marker([lat, lng])
                .addTo(peta)
                .bindPopup("Lokasi absensi Anda")
                .openPopup();

            peta.setView([lat, lng], 17);

            status.textContent =
                "Lokasi berhasil ditemukan: " +
                lat.toFixed(6) + ", " + lng.toFixed(6);
        },

        function(error) {

            lokasiDidapat = false;

            const pesanError = {
                1: "Izin lokasi ditolak. Aktifkan izin GPS.",
                2: "Lokasi tidak berhasil ditemukan.",
                3: "Pengambilan lokasi terlalu lama."
            };

            status.textContent =
                pesanError[error.code] || "Terjadi kesalahan GPS.";
        },

        {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0
        }
    );
});

// Validasi sebelum dikirim
document.getElementById("formAbsensi").addEventListener("submit", function(event) {

    if (!lokasiDidapat ||
        !document.getElementById("latitude").value ||
        !document.getElementById("longitude").value) {

        event.preventDefault();
        alert("Silakan ambil lokasi GPS terlebih dahulu.");
    }

});
</script>

</body>
</html>
