<?php
include '../css/css.php';


// Array mengubah bulan
$trnslt_bulan = [
    'January'=>'Januari', 'February'=>'Februari', 'March'=>'Maret',
    'April'=>'April',     'May'=>'Mei',            'June'=>'Juni',
    'July'=>'Juli',       'August'=>'Agustus',     'September'=>'September',
    'October'=>'Oktober', 'November'=>'November',  'December'=>'Desember'
];

$bulan_ini  = $trnslt_bulan[date('F')];                              
$tahun_ini  = date('Y');                                          
$bulan_lalu = $trnslt_bulan[date('F', strtotime('first day of last month'))]; 
$tahun_lalu = date('Y', strtotime('first day of last month'));  

// Untuk menghitung transaksi hari ini
$pembayaran     = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pembayaran WHERE DATE(tanggal_bayar) = CURDATE()");
$pembayaran_hari_ini = mysqli_fetch_assoc($pembayaran)['total'] ?? 0;

// Untuk menghitung transaksi selama 7 hari
$transaksi_minggu    = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pembayaran WHERE tanggal_bayar >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
$trns_minggu = mysqli_fetch_assoc($transaksi_minggu)['total'] ?? 0;

// Untuk menghitung siswa yang sudah lunas bulan ini
$siswa_lunas = mysqli_query($conn, "SELECT COUNT(DISTINCT id_siswa) AS total FROM pembayaran WHERE bulan = '$bulan_ini' AND tahun = '$tahun_ini'");
$lunas = mysqli_fetch_assoc($siswa_lunas)['total'] ?? 0;

// Total seluruh siswa
$total_siswa = mysqli_query($conn, "SELECT COUNT(*) AS total FROM siswa");
$ttl_siswa        = mysqli_fetch_assoc($total_siswa)['total'] ?? 0;

// Persen siswa  yang lunas
$persen_lunas = ($ttl_siswa > 0) ? round(($lunas / $ttl_siswa) * 100) : 0;

// Total yang bayar bulan ini
$bayar_bulan = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM pembayaran WHERE bulan = '$bulan_ini' AND tahun = '$tahun_ini'");
$bayar_bulan_ini = mysqli_fetch_assoc($bayar_bulan)['total'] ?? 0;

// Total yang bayar bulan lalu
$bayar_lalu = mysqli_query($conn,"SELECT SUM(jumlah) AS total FROM pembayaran WHERE bulan = '$bulan_lalu' AND tahun = '$tahun_lalu'");
$bayar_bulan_lalu = mysqli_fetch_assoc($bayar_lalu)['total'] ?? 0;

// Hitung persentase perubahan dibanding bulan lalu
if ($bayar_bulan_lalu > 0) {
    $persen_perubahan = round((($bayar_bulan_ini - $bayar_bulan_lalu) / $bayar_bulan_lalu) * 100);
} else {
    $persen_perubahan = 0;
}

$label_persen = ($persen_perubahan >= 0 ? '+' : '') . $persen_perubahan . '% dari bulan lalu';

// Jumlah siswa yang belum bayar bulan ini
$tunggakan = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM siswa WHERE ids NOT IN ( SELECT id_siswa FROM pembayaran WHERE bulan = '$bulan_ini' AND tahun = '$tahun_ini')");
$jumlah_siswa_nunggak = mysqli_fetch_assoc($tunggakan)['total'] ?? 0;

// kelas paling sedikit bayar bulan ini
$result_kelas = mysqli_query($conn,
    "SELECT
    kelas.nama_kelas AS kelas, COUNT(DISTINCT siswa.ids) AS ttl_siswa, COUNT(DISTINCT pembayaran.id_siswa) AS sudah_bayar, ROUND(COUNT(DISTINCT pembayaran.id_siswa) / COUNT(DISTINCT siswa.ids) * 100) AS persen
    FROM siswa
    JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    LEFT JOIN pembayaran ON siswa.ids = pembayaran.id_siswa
    AND pembayaran.bulan = '$bulan_ini'
    AND pembayaran.tahun = '$tahun_ini'
    GROUP BY kelas.nama_kelas
    ORDER BY persen ASC LIMIT 3"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <main class="container mt-4">

        <div class="page-header">
            <h2 class="page-title">SPP Sekolah</h2>
            <p class="page-subtitle">Selamat Datang Di Web SPP Sekolah SMK TI Pembangunan</p>
        </div>

        <div class="grid">

            <!-- Card Pembayaran Start -->
            <div class="card col-4" id="stat-0">
                <div class="card-content d-flex justify-content-center align-items-center h-100">
                    <div class="d-flex gap-2">
                        <div class="stat-icon bg-green">
                            <i class="bi bi-coin fs-3" style="color: #2d6a4f;"></i>
                        </div>
                        <div>
                            <p class="fw-bold fs-4 m-0"><?= $pembayaran_hari_ini ?></p>
                            <p class="m-0">Pembayaran Hari Ini</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card Pembayaran End -->

            <!-- Card Transaksi Minggu Ini -->
            <div class="card col-4" id="stat-1">
                <div class="card-content d-flex justify-content-center align-items-center h-100">
                    <div class="d-flex gap-2">
                        <div class="stat-icon bg-green">
                            <i class="bi bi-credit-card fs-3" style="color: #2d6a4f;"></i>
                        </div>
                        <div>
                            <p class="fw-bold fs-4 m-0"><?= $trns_minggu ?></p>
                            <p class="m-0">Transaksi Minggu Ini</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Card Transaksi Minggu Ini End -->

            <!-- Card Pembayaran Bulan Ini Start-->
            <div class="card col-4" id="stat-2">
                <div class="card-content d-flex justify-content-center align-items-center h-100">
                    <div class="d-flex gap-2">
                        <div class="stat-icon bg-green">
                            <i class="bi bi-clipboard2-check fs-3" style="color: #2d6a4f;"></i>
                        </div>

                        <div>
                            <p class=" fw-bold fs-4 m-0"><?= $lunas ?> / <?= $ttl_siswa ?></p>
                            <p class="m-0">Siswa Lunas (<?= $persen_lunas ?>%)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Persen Banyak Transaksi -->
            <div class="card col-7 card-green" id="main-stats">
                <div class="card-content d-flex justify-content-center align-items-center h-100">
                    <div class="main-stats-grid">

                        <div class="main-stat-item">
                            <p class="main-stat-label">Total Siswa</p>
                            <p class="main-stat-value"><?= $ttl_siswa ?></p>
                            <p class="main-stat-sub">Terdaftar</p>
                        </div>

                        <div class="main-stat-item divider-lr">
                            <p class="main-stat-label">Pembayaran <?= $bulan_ini ?></p>
                            <p class="main-stat-value">Rp <?= number_format($bayar_bulan_ini, 0, ',', '.') ?></p>
                            <p class="main-stat-sub"><?= $label_persen ?></p>
                        </div>

                        <div class="main-stat-item">
                            <p class="main-stat-label">Tunggakan</p>
                            <p class="main-stat-value"><?= $jumlah_siswa_nunggak ?> Siswa</p>
                            <p class="main-stat-sub">Belum bayar bulan <?= $bulan_ini ?></p>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Kelas Sedikit Bayar -->
            <div class="card col-5" id="top-classes">
                <div class="card-header">
                    <h3 class="card-title">Kelas Paling Sedikit Bayar</h3>
                </div>
                <div class="card-content">
                    <div class="performer-list">
                        <?php if (mysqli_num_rows($result_kelas) > 0): ?>
                        <?php $ranking = 1; ?>
                        <?php while ($row_kelas = mysqli_fetch_assoc($result_kelas)): ?>
                        <div class="performer-item">
                            <div class="performer-row">
                                <div class="performer-left">
                                    <div class="rank-badge">#<?= $ranking ?></div>
                                    <span class="performer-class"><?= $row_kelas['kelas'] ?></span>
                                </div>
                                <span class="performer-count"><?= $row_kelas['sudah_bayar'] ?>/<?= $row_kelas['ttl_siswa'] ?></span>
                            </div>
                            <div class="progress-row">
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?= $row_kelas['persen'] ?>%"></div>
                                </div>
                                <span class="progress-pct"><?= $row_kelas['persen'] ?>%</span>
                            </div>
                        </div>
                        <?php $ranking++; ?>
                        <?php endwhile; ?>
                        <?php else: ?>
                        <p class="text-muted">Belum ada data pembayaran bulan ini.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Cek Lainnya -->
            <div class="card col-12 card-gray" id="quick-actions">
                <div class="card-header">
                    <h3 class="card-title">Cek Lainnya</h3>
                </div>
                <div class="card-content">
                    <div class="actions-grid d-flex justify-content-center align-items-center gap-3">
                        <a href="?page=pembayaran" class="action-btn"><i class="bi bi-credit-card"
                                style="color: #2d6a4f;"></i>
                            <span>Input Pembayaran</span>

                        </a>
                        <a href=" ?page=data-siswa" class="action-btn">
                            <i class="bi bi-people-fill" style="color: #2d6a4f ;"></i>
                            <span>Data Siswa</span>
                        </a>
                        <a href=" ?page=riwayat-transaksi" class="action-btn">
                            <i class="bi bi-folder2-open" style="color: #2d6a4f ;"></i>
                            <span>Lihat Laporan</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </main>
</body>

</html>

<?php include '../js/js.php' ?>