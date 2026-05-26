<?php
require("./config/db.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = "SELECT * FROM t_admin WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {

        $ambildata = mysqli_fetch_assoc($result);

        //Cek validasi password — coba hash dulu, kalau gagal coba plain text
        $cek_password = password_verify($password, $ambildata['password']);

        // kalau password di database belum di-hash (akun lama), cek langsung
        if (!$cek_password && $password === $ambildata['password']) {
            $cek_password = true;
        }

        if ($cek_password) {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $ambildata['username'];
            $_SESSION['id_hak'] = $ambildata['id_hak'];

            // Validasi hak akses — semua masuk ke dashboard-layout
            // hak akses diatur di dalam layout berdasarkan id_hak
            if ($ambildata['id_hak'] == 1) {
                header("Location: ./layout/dashboard-layout.php");
            } else if ($ambildata['id_hak'] == 2) {
                header("Location: ./layout/dashboard-layout.php?page=pembayaran");
            }

        } else {
            echo '<script>
                alert("Password salah!");
                window.location = "../index.php";
            </script>';
        }

    } else {
        echo '<script>
            alert("Akun belum terdaftar sama sekali!");
            window.location = "../index.php";
        </script>';
    }

    exit;
}
?>