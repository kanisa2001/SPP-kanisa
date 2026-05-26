<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

$redirect_url = $_SERVER['PHP_SELF'] . '?page=data-siswa';

// ambil kata kunci dari URL, kalau kosong berarti tampilkan semua
$cari = $_GET['cari'] ?? '';

if(isset($_POST['simpan'])){
    $nis = $_POST['nis'];
    $siswa = $_POST['nama'];
    $id_kelas = $_POST['nama_kelas'];

    if($nis != '' && $siswa != '' && $id_kelas != 0){
        $conn->query("INSERT INTO siswa (nis, nama, id_kelas) VALUES ('$nis', '$siswa', '$id_kelas')");
    }
    header("Location: " . $redirect_url);
    exit;
}

if(isset($_POST['update'])){
    $ids      = $_POST['ids'];
    $nis      = $_POST['nis'];
    $nama     = $_POST['nama'];
    $id_kelas = $_POST['id_kelas'];

    if($nis != '' && $nama != '' && $id_kelas != 0){
        $conn->query("UPDATE siswa SET nis='$nis', nama='$nama', id_kelas=$id_kelas WHERE ids=$ids");
    }
    header("Location: " . $redirect_url);
    exit;
}

if(isset($_GET['hapus'])){
    $ids = $_GET['hapus'];
    $conn->query("DELETE FROM siswa WHERE ids=$ids");
    header("Location: " . $redirect_url);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    <main class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="">
                <h2 class="fw-bold mb-0" style="color: #2d6a4f;">Data Siswa</h2>
                <small class="text-muted">Kelola Data Siswa Untuk Admin SPP</small>
            </div>

            <!-- Form Search Start -->
            <form method="GET" action="<?= $_SERVER['PHP_SELF'] ?>">
                <input type="hidden" name="page" value="data-siswa">
                <div class="d-flex gap-2">
                    <div class="input-group" style="max-width: 320px;">
                        <span class="input-group-text"
                            style="background-color: #52b788; border: none; border-radius: 8px 0 0 8px;">
                            <i class="bi bi-search text-white"></i>
                        </span>
                        <input type="text" name="cari" class="form-control" value="<?= htmlspecialchars($cari) ?>"
                            placeholder="Cari Siswa..."
                            style="border: 1.5px solid #52b788; border-left: none; border-radius: 0 8px 8px 0;">
                    </div>
                    <a href="?page=data-siswa" class="btn btn-outline-success">Reset</a>
                </div>
            </form>
            <!-- Form Search End -->

            <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#tambahSiswa">
                <i class="bi bi-plus-lg me-1"></i>Tambah Siswa
            </button>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <div></div>
        </div>

        <!-- Modal Tambah Siswa Start-->
        <div class="modal fade" id="tambahSiswa" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Data Siswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>?page=data-siswa">
                            <div class="mb-3">
                                <label>NIS</label>
                                <input type="text" name="nis" class="form-control" placeholder="Masukan NIS...">
                            </div>
                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukan Nama...">
                            </div>
                            <div class="mb-3">
                                <label>Kelas</label>
                                <select class="form-select" name="nama_kelas">
                                    <option value="">--- Pilih Kelas ---</option>
                                    <?php
                                    $kelas = $conn->query("SELECT * FROM kelas");
                                    foreach($kelas as $kls){
                                        echo "<option value='{$kls['id_kelas']}'>{$kls['nama_kelas']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Tambah Siswa End -->

        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $no = 1;
                    $data = $conn->query("SELECT siswa.ids, siswa.nis, siswa.nama, kelas.nama_kelas, guru.nama_guru FROM siswa
                                         JOIN kelas ON siswa.id_kelas = kelas.id_kelas
                                         INNER JOIN guru ON kelas.idg = guru.IDG
                                         WHERE siswa.nama LIKE '%$cari%'
                                         OR siswa.nis  LIKE '%$cari%'
                                         ORDER BY siswa.nama ASC");
                    foreach($data as $murid):
                    ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $murid['nis'] ?></td>
                    <td><?= $murid['nama'] ?></td>
                    <td><?= $murid['nama_kelas'] ?></td>
                    <td>
                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailSiswa<?= $murid['ids'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Siswa</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body small">
                                        <div class="mb-2"><label>NISN : <?= $murid['nis'] ?></label></div>
                                        <div class="mb-2"><label>Nama : <?= $murid['nama'] ?></label></div>
                                        <div class="mb-2"><label>Kelas : <?= $murid['nama_kelas'] ?></label></div>
                                        <div class="mb-2"><label>Wali Kelas : <?= $murid['nama_guru'] ?></label>
                                        </div>
                                        <hr>
                                        <div class="mb-2 d-flex gap-2 align-center">
                                            <h5>Daftar Pembayaran <?= date('Y') ?></h5>
                                            <button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalPrint<?= $murid['ids'] ?>">
                                                <i class="bi bi-printer"></i>
                                            </button>
                                        </div>

                                        <!-- Table Bayar Setiap Siswa -->
                                        <table id="tabel-bayar-<?= $murid['ids'] ?>"
                                            class="table table-bordered table-sm">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Bulan</th>
                                                    <th>Jumlah</th>
                                                    <th>Tanggal Bayar</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $nama_bulan = [
                                                        1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
                                                        5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
                                                        9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
                                                    ];
                                                    $tahun_ini = date('Y');

                                                    // ambil data pembayaran siswa ini di tahun berjalan
                                                    // kolom bulan berisi nama bulan Indonesia, bukan angka
                                                    $bayar = $conn->query(
                                                        "SELECT bulan, jumlah, tanggal_bayar
                                                         FROM pembayaran
                                                         WHERE id_siswa = {$murid['ids']}
                                                         AND tahun = '$tahun_ini'
                                                         ORDER BY FIELD(bulan,'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')"
                                                    );

                                                    // simpan ke array dengan key = nama bulan
                                                    // contoh: $sudah_bayar['Mei'] = ['jumlah'=>200000, ...]
                                                    $sudah_bayar = [];
                                                    foreach ($bayar as $b) {
                                                        $sudah_bayar[$b['bulan']] = $b;
                                                    }

                                                    $no_bayar = 1;
                                                    foreach ($nama_bulan as $angka => $nama_bln):
                                                    ?>
                                                <tr>
                                                    <td><?= $no_bayar++ ?></td>
                                                    <td><?= $nama_bln ?></td>
                                                    <?php if (isset($sudah_bayar[$nama_bln])): ?>
                                                    <td>Rp
                                                        <?= number_format($sudah_bayar[$nama_bln]['jumlah'], 0, ',', '.') ?>
                                                    </td>
                                                    <td><?= $sudah_bayar[$nama_bln]['tanggal_bayar'] ?></td>
                                                    <td><span class="badge bg-success">Lunas</span></td>
                                                    <?php else: ?>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td><span class="badge bg-danger">Belum Bayar</span></td>
                                                    <?php endif; ?>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Edit Siswa Start -->
                        <div class="modal fade" id="editSiswa<?= $murid['ids'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Data Siswa</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>?page=data-siswa">
                                            <input type="hidden" name="ids" value="<?= $murid['ids'] ?>">
                                            <div class="mb-3">
                                                <label>NIS</label>
                                                <input type="text" name="nis" class="form-control"
                                                    value="<?= $murid['nis'] ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label>Nama</label>
                                                <input type="text" name="nama" class="form-control"
                                                    value="<?= $murid['nama'] ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label>Kelas</label>
                                                <select name="id_kelas" class="form-select">
                                                    <?php
                                                        $kelas = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas");
                                                        foreach ($kelas as $kls) {
                                                            $selected = ($kls['nama_kelas'] == $murid['nama_kelas']) ? 'selected' : '';
                                                            echo "<option value='{$kls['id_kelas']}' $selected>{$kls['nama_kelas']}</option>";
                                                        }
                                                        ?>
                                                </select>
                                            </div>
                                            <button type="submit" name="update"
                                                class="btn btn-success w-100">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Print Start -->
                        <div class="modal fade" id="modalPrint<?= $murid['ids'] ?>" tabindex="-1"
                            aria-labelledby="modalPrintLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalPrintLabel">Print Data Siswa</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body area-cetak">
                                        <div class="mb-2"><label>NISN : <?= $murid['nis'] ?></label></div>
                                        <div class="mb-2"><label>Nama : <?= $murid['nama'] ?></label></div>
                                        <div class="mb-2"><label>Kelas : <?= $murid['nama_kelas'] ?></label></div>
                                        <div class="mb-2"><label>Wali Kelas : <?= $murid['nama_guru'] ?></label>
                                        </div>
                                        <hr>
                                        <h5>Daftar Pembayaran <?= date('Y') ?></h5>

                                        <!-- Table Bayar Setiap Siswa -->
                                        <table id="tabel-bayar-<?= $murid['ids'] ?>"
                                            class="table table-bordered table-sm">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Bulan</th>
                                                    <th>Jumlah</th>
                                                    <th>Tanggal Bayar</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $nama_bulan = [
                                                        1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April',
                                                        5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus',
                                                        9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'
                                                    ];
                                                    $tahun_ini = date('Y');

                                                    // ambil data pembayaran siswa ini di tahun berjalan
                                                    // kolom bulan berisi nama bulan Indonesia, bukan angka
                                                    $bayar = $conn->query(
                                                        "SELECT bulan, jumlah, tanggal_bayar
                                                         FROM pembayaran
                                                         WHERE id_siswa = {$murid['ids']}
                                                         AND tahun = '$tahun_ini'
                                                         ORDER BY FIELD(bulan,'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')"
                                                    );

                                                    $sudah_bayar = [];
                                                    foreach ($bayar as $b) {
                                                        $sudah_bayar[$b['bulan']] = $b;
                                                    }

                                                    $no_bayar = 1;
                                                    foreach ($nama_bulan as $angka => $nama_bln):
                                                    ?>
                                                <tr>
                                                    <td><?= $no_bayar++ ?></td>
                                                    <td><?= $nama_bln ?></td>
                                                    <?php if (isset($sudah_bayar[$nama_bln])): ?>
                                                    <td>Rp
                                                        <?= number_format($sudah_bayar[$nama_bln]['jumlah'], 0, ',', '.') ?>
                                                    </td>
                                                    <td><?= $sudah_bayar[$nama_bln]['tanggal_bayar'] ?></td>
                                                    <td><span class="badge bg-success">Lunas</span></td>
                                                    <?php else: ?>
                                                    <td>-</td>
                                                    <td>-</td>
                                                    <td><span class="badge bg-danger">Belum Bayar</span></td>
                                                    <?php endif; ?>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary"
                                            onclick="window.print()">Print</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal Print End -->

                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                            data-bs-target="#detailSiswa<?= $murid['ids'] ?>">
                            <i class="bi bi-info-circle"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal"
                            data-bs-target="#editSiswa<?= $murid['ids'] ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <a href="<?= $_SERVER['PHP_SELF'] ?>?page=data-siswa&hapus=<?= $murid['ids'] ?>"
                            class="btn btn-sm btn-outline-danger"
                            onclick="return confirm('Yakin hapus siswa <?= $murid['nama'] ?>?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>

</html>