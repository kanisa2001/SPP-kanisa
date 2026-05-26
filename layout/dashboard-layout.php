<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Ambil data akun yang sedang login dari database
$username_login = $_SESSION['username'] ?? 'Unknown';
$id_hak_login   = $_SESSION['id_hak'] ?? 0;

// id_hak = 1 → Admin (hayang mengakses semua selain pembayaran)
// id_hak = 2 → Petugas (hanya pembayaran dan riwayat-transaksi)
$is_admin   = ($id_hak_login == 1);
$is_petugas = ($id_hak_login == 2);

// Halaman yang boleh diakses petugas
$halaman_petugas = ['data-siswa', 'data-siswa-dua', 'pembayaran', 'riwayat-transaksi'];

// Kalau petugas coba akses halaman yang tidak boleh, redirect ke pembayaran
if ($is_petugas && !in_array($page, $halaman_petugas)) {
    $page = 'pembayaran';
}

// Kalau admin coba akses halaman pembayaran, redirect ke dashboard
if ($is_admin && $page == 'pembayaran') {
    $page = 'dashboard';
}

$result_akun = $conn->query("SELECT t_admin.username, t_hak.jenis_hak FROM t_admin JOIN t_hak ON t_admin.id_hak = t_hak.id_hak WHERE t_admin.username = '$username_login'");
$hak = $result_akun->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Layout</title>
    <link href="../dashboard/sidebar.css" rel="stylesheet">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar ps-3 pe-5">
        <a class="navbar-brand" href="#">
            <img src="../image/smkti.png" width="25" height="25">
            <span class="text-logo">SMK TI PEMBANGUNAN</span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-3"></i>
            <label class="fw-bold fs-5"><?= $username_login ?></label>
            <label class="badge bg-success mt-1" style=" font-size: 8px;"><?= $hak['jenis_hak'] ?></label>
        </div>

    </nav>

    <!-- LAYOUT -->
    <div class="dashboard">

        <!-- SIDEBAR -->
        <aside class="sidebar p-3 d-flex flex-column">
            <h2 style="color: white;">Control SPP</h2>

            <!-- Menu navigasi — flex-grow agar mengisi ruang tersisa -->
            <ul class="nav nav-pills flex-column mb-auto overflow-auto">

                <!-- Dashboard — hanya admin -->
                <?php if ($is_admin): ?>
                <li>
                    <a class="nav-link" href="?page=dashboard">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <?php endif; ?>

                <!-- Management Data — hanya admin -->
                <?php if ($is_admin): ?>
                <li>
                    <a class="nav-link dropdown-toggle" data-bs-toggle="collapse" href="#dropdownManajemenMenu"
                        aria-expanded="false">
                        <i class="bi bi-folder"></i> Management Data
                    </a>
                    <div class="collapse" id="dropdownManajemenMenu">
                        <ul class="list-unstyled ms-3">
                            <li><a class="nav-link" href="?page=data-petugas">Data Petugas</a></li>
                            <li><a class="nav-link" href="?page=data-siswa">Data Siswa</a></li>
                            <li><a class="nav-link" href="?page=data-kelas">Data Kelas</a></li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>

                <!-- Pembayaran — hanya petugas -->
                <?php if ($is_petugas): ?>
                <li>
                    <a class="nav-link" href="?page=pembayaran">
                        <i class="bi bi-credit-card"></i> Pembayaran
                    </a>
                </li>
                <li>
                    <a class="nav-link" href="?page=data-siswa-dua">
                        <i class="bi bi-people"></i> Data Siswa
                    </a>
                </li>
                <?php endif; ?>

                <!-- Riwayat Transaksi — semua bisa akses -->
                <li>
                    <a class="nav-link" href="?page=riwayat-transaksi">
                        <i class="bi bi-clock-history"></i> Riwayat Transaksi
                    </a>
                </li>

            </ul>

            <div>
                <hr style="color: #fff;">
                <a href="../index.php" class="btn btn-sm w-100 text-white">
                    <i class="bi bi-box-arrow-left"></i> Log Out
                </a>
            </div>
        </aside>

        <!-- CONTENT -->
        <main class="content">
            <?php

            switch ($page) {

                case 'pembayaran':
                    include __DIR__ . '/../pages/Pembayaran.php';
                    break;

                case 'dashboard':
                    include __DIR__ . '/../pages/dashboard.php';
                    break;

                case 'data-petugas':
                    include __DIR__ . '/../pages/data-petugas.php';
                    break;

                case 'data-kelas':
                    include __DIR__ . '/../pages/data-kelas.php';
                    break;
                    
                case 'data-siswa':
                    include __DIR__ . '/../pages/data-siswa.php';
                    break;

                case 'riwayat-transaksi':
                    include __DIR__ . '/../pages/riwayat-transaksi.php';
                    break;  

                case 'data-siswa-dua':
                    include __DIR__ . '/../pages/data-siswa-dua.php';
                    break;
                    
                default:
                    http_response_code(404); 
                    echo "<h1>404 - Halaman Tidak Ditemukan</h1>";
                    break;
            }

            ?>
        </main>

    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>