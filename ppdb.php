
<?php
include "koneksi.php";

$berhasil = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nisn = trim($_POST['nisn']);
    $nama = trim($_POST['nama_siswa']);
    $tempat = trim($_POST['tempat_lahir']);
    $tanggal = !empty($_POST['tanggal_lahir'])
        ? $_POST['tanggal_lahir'] : null;
    $jk = $_POST['jenis_kelamin'];
    $alamat = trim($_POST['alamat']);
    $asal = trim($_POST['asal_sekolah']);
    $ortu = trim($_POST['nama_orang_tua']);
    $hp = trim($_POST['no_hp']);

    if ($nisn == "" || $nama == "") {
        $error = "NISN dan nama siswa wajib diisi.";
    } else {
        $sql = "INSERT INTO pendaftaran_siswa
        (nisn, nama_siswa, tempat_lahir, tanggal_lahir,
        jenis_kelamin, alamat, asal_sekolah,
        nama_orang_tua, no_hp)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param(
            "sssssssss",
            $nisn, $nama, $tempat, $tanggal,
            $jk, $alamat, $asal, $ortu, $hp
        );

        if ($stmt->execute()) {
            $berhasil = true;
        } else {
            $error = "Pendaftaran gagal dikirim. Silakan coba lagi.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB - MTsS Al Jamilah</title>
    <link rel="stylesheet" href="ppdb.css">
</head>
<body>

<div class="container">

    <div class="form-box">

        <h1>Formulir Pendaftaran</h1>
        <h3>MTsS Al Jamilah</h3>

        <p class="deskripsi">
            Silakan lengkapi formulir pendaftaran peserta didik baru
            dengan data yang benar.
        </p>

        <?php if ($berhasil): ?>

            <div class="kotak-sukses">
                <div class="ikon">✓</div>
                <h2>Pendaftaran Berhasil!</h2>
                <p>
                    Data pendaftaran Anda sudah masuk ke sistem kami.
                    Terima kasih telah mendaftar di MTsS Al Jamilah.
                </p>
                <a href="index.html">Kembali ke Beranda</a>
            </div>

        <?php else: ?>

            <?php if ($error != ""): ?>
                <div class="pesan-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="ppdb.php">

                <label>NISN *</label>
                <input type="text" name="nisn" required>

                <label>Nama Lengkap *</label>
                <input type="text" name="nama_siswa" required>

                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir">

                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir">

                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>

                <label>Alamat</label>
                <textarea name="alamat" rows="3"></textarea>

                <label>Asal Sekolah</label>
                <input type="text" name="asal_sekolah">

                <label>Nama Orang Tua</label>
                <input type="text" name="nama_orang_tua">

                <label>Nomor HP</label>
                <input type="text" name="no_hp">

                <button type="submit">Kirim Pendaftaran</button>

                <a href="index.html" class="btn-kembali">
                    Kembali
                </a>

            </form>

        <?php endif; ?>

    </div>
</div>

</body>
</html>
