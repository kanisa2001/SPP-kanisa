<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

// ambil nilai filter dari form
$filter_kelas = $_GET['kelas'] ?? '';
$filter_bulan = $_GET['bulan'] ?? '';
$filter_tahun = $_GET['tahun'] ?? '';

// buat query — JOIN t_admin lewat kolom idp untuk ambil nama petugas
$query = "SELECT pembayaran.id_pembayaran, pembayaran.tanggal_bayar, pembayaran.bulan,
                 pembayaran.tahun, pembayaran.jumlah, pembayaran.metode_pembayaran,
                 t_admin.username AS nama_petugas,
                 siswa.nama, kelas.nama_kelas FROM pembayaran
                JOIN t_admin ON pembayaran.idp = t_admin.IDA
                JOIN siswa   ON pembayaran.id_siswa = siswa.ids
                JOIN kelas   ON siswa.id_kelas = kelas.id_kelas
                WHERE 1=1";

// tambah filter kalau dipilih
if ($filter_kelas != '') $query .= " AND kelas.id_kelas = '$filter_kelas'";
if ($filter_bulan != '') $query .= " AND pembayaran.bulan = '$filter_bulan'";
if ($filter_tahun != '') $query .= " AND pembayaran.tahun = '$filter_tahun'";
$query .= " ORDER BY pembayaran.tanggal_bayar DESC";

// ambil data kelas dan tahun untuk dropdown filter
$data_kelas = $conn->query("SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas");
$data_tahun = $conn->query("SELECT DISTINCT tahun FROM pembayaran ORDER BY tahun DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
    <style>
    @media print {
        body * {
            visibility: hidden;
        }

        .area-cetak,
        .area-cetak * {
            visibility: visible;
        }

        .area-cetak {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 30px;
        }
    }
    </style>
</head>

<body>
    <main class="container main-content">

        <div class="mt-4 page-header">
            <h2 class="page-title fw-bold mt-4">Riwayat Transaksi</h2>
        </div>

        <!-- Form Filter -->
        <form method="GET" action="<?= $_SERVER['PHP_SELF'] ?>">
            <input type="hidden" name="page" value="riwayat-transaksi">
            <div class="row">

                <div class="col-md-3">
                    <label class="form-label">Kelas</label>
                    <select class="form-select mb-1" name="kelas">
                        <option value="">Semua Kelas</option>
                        <?php while ($k = $data_kelas->fetch_assoc()) { ?>
                        <option value="<?= $k['id_kelas'] ?>"
                            <?= ($filter_kelas == $k['id_kelas']) ? 'selected' : '' ?>>
                            <?= $k['nama_kelas'] ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <select class="form-select mb-1" name="bulan">
                        <option value="">Semua Bulan</option>
                        <option value="Januari" <?= ($filter_bulan == 'Januari')   ? 'selected' : '' ?>>Januari</option>
                        <option value="Februari" <?= ($filter_bulan == 'Februari')  ? 'selected' : '' ?>>Februari
                        </option>
                        <option value="Maret" <?= ($filter_bulan == 'Maret')     ? 'selected' : '' ?>>Maret</option>
                        <option value="April" <?= ($filter_bulan == 'April')     ? 'selected' : '' ?>>April</option>
                        <option value="Mei" <?= ($filter_bulan == 'Mei')       ? 'selected' : '' ?>>Mei</option>
                        <option value="Juni" <?= ($filter_bulan == 'Juni')      ? 'selected' : '' ?>>Juni</option>
                        <option value="Juli" <?= ($filter_bulan == 'Juli')      ? 'selected' : '' ?>>Juli</option>
                        <option value="Agustus" <?= ($filter_bulan == 'Agustus')   ? 'selected' : '' ?>>Agustus</option>
                        <option value="September" <?= ($filter_bulan == 'September') ? 'selected' : '' ?>>September
                        </option>
                        <option value="Oktober" <?= ($filter_bulan == 'Oktober')   ? 'selected' : '' ?>>Oktober</option>
                        <option value="November" <?= ($filter_bulan == 'November')  ? 'selected' : '' ?>>November
                        </option>
                        <option value="Desember" <?= ($filter_bulan == 'Desember')  ? 'selected' : '' ?>>Desember
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <select class="form-select mb-1" name="tahun">
                        <option value="">Semua Tahun</option>
                        <?php while ($t = $data_tahun->fetch_assoc()) { ?>
                        <option value="<?= $t['tahun'] ?>" <?= ($filter_tahun == $t['tahun']) ? 'selected' : '' ?>>
                            <?= $t['tahun'] ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary mb-1 w-50"><i class="bi bi-search"></i></button>
                    <a href="?page=riwayat-transaksi" class="btn btn-secondary mb-1 w-50">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>

            </div>
        </form>

        <!-- Tabel Data -->
        <div class="card p-3 mt-2">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Tgl Bayar</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Jumlah</th>
                        <th>Via</th>
                        <th>Petugas</th>
                        <th>Print</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
            $no = 1;
            $data = $conn->query($query);
            if ($data->num_rows > 0) {
                foreach ($data as $row) {
            ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['tanggal_bayar'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['nama_kelas'] ?></td>
                        <td><?= $row['bulan'] ?></td>
                        <td><?= $row['tahun'] ?></td>
                        <td>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></td>
                        <td><?= $row['metode_pembayaran'] ?></td>
                        <td><?= $row['nama_petugas'] ?></td>
                        <td>
                            <button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modal<?= $row['id_pembayaran'] ?>">
                                <i class="bi bi-printer"></i>
                            </button>
                        </td>
                    </tr>
                    <?php
                }
            } else {
            ?>
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada data.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- Modal print — di luar tabel, query dijalankan ulang -->
        <?php
    $data2 = $conn->query($query);
    foreach ($data2 as $row) {
        $id = $row['id_pembayaran'];
    ?>
        <div class="modal fade" id="modal<?= $id ?>" tabindex="-1">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title fw-bold">Bukti Pembayaran SPP</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body area-cetak">

                        <div class="text-center border-bottom pb-2 mb-3">
                            <h6 class="fw-bold mb-0">SMK TI PEMBANGUNAN</h6>
                            <small class="fw-semibold">BUKTI PEMBAYARAN SPP</small><br>
                            <small class="text-muted">No: SPP-<?= str_pad($id, 4, '0', STR_PAD_LEFT) ?></small>
                            <br>
                            <small class="text-muted"><?= $row['nama_petugas'] ?></small>
                        </div>

                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td>Nama Siswa</td>
                                <td>:</td>
                                <td><strong><?= $row['nama'] ?></strong></td>
                            </tr>
                            <tr>
                                <td>Kelas</td>
                                <td>:</td>
                                <td><?= $row['nama_kelas'] ?></td>
                            </tr>
                            <tr>
                                <td>Bulan Bayar</td>
                                <td>:</td>
                                <td><?= $row['bulan'] ?> <?= $row['tahun'] ?></td>
                            </tr>
                            <tr>
                                <td>Tanggal Bayar</td>
                                <td>:</td>
                                <td><?= $row['tanggal_bayar'] ?></td>
                            </tr>
                            <tr>
                                <td>Metode Bayar</td>
                                <td>:</td>
                                <td><?= ucfirst($row['metode_pembayaran']) ?></td>
                            </tr>
                            <tr>
                                <td>Jumlah</td>
                                <td>:</td>
                                <td><strong>Rp <?= number_format($row['jumlah'], 0, ',', '.') ?></strong></td>
                            </tr>
                            <tr>
                                <td>Petugas</td>
                                <td>:</td>
                                <td><?= $row['nama_petugas'] ?></td>
                            </tr>
                        </table>

                        <div class="text-end mt-4 me-2">
                            <small>Petugas SPP,</small>
                            <br><br><br>
                            <small>( _________________ )</small>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-success btn-sm" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>

    </main>
</body>

</html>