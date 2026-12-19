<?php
session_start();
include "koneksi.php";

if (isset($_POST['username']) && isset($_POST['password'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT id_admin, nama_admin, username, password FROM admin WHERE username= ?";
    $stmt = $koneksi->prepare($query);

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $stmt->bind_result($id_admin, $nama_admin, $user_db, $pass_db);

    if ($stmt->fetch()) {

        if ($password == $pass_db) {

            $_SESSION['id_admin'] = $id_admin;
            $_SESSION['nama_admin'] = $nama_admin;

            header("Location: admin.php");
            exit;

        } else {
            echo "<script>
                alert('Password salah!');
                window.location='form.html';
            </script>";
        }

    } else {
        echo "<script>
            alert('Username tidak ditemukan!');
            window.location='form.html';
        </script>";
    }
    $stmt->close();

} else {
    header("Location: form.html");
    exit;
}
?>
