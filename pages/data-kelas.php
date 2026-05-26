<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

$redirect_url = $_SERVER['PHP_SELF'] . '?page=data-kelas';

// Update data kelas
if (isset($_POST['update'])) {
    $id_kelas   = $_POST['id_kelas'];
    $nama_kelas = $_POST['nama_kelas'];
    $jurusan    = $_POST['jurusan'];
    $idg        = $_POST['idg'];

    if ($nama_kelas != '' && $jurusan != '' && $idg != 0) {
        $conn->query("UPDATE kelas SET nama_kelas='$nama_kelas', jurusan='$jurusan', idg=$idg WHERE id_kelas=$id_kelas");
    }

    header("Location: " . $redirect_url);
    exit;
}

// Ambil bulan ini dalam bahasa Indonesia
$trnslt_bulan = [
    'January'=>'Januari','February'=>'Februari','March'=>'Maret',
    'April'=>'April','May'=>'Mei','June'=>'Juni',
    'July'=>'Juli','August'=>'Agustus','September'=>'September',
    'October'=>'Oktober','November'=>'November','December'=>'Desember'
];
$bulan_ini = $trnslt_bulan[date('F')];
$tahun_ini = date('Y');

// Query kelas — dipakai dua kali (tabel & modal), jadi query ulang di bawah
$query_kelas = 
"SELECT kelas.id_kelas, kelas.nama_kelas, kelas.jurusan, kelas.idg,
guru.nama_guru, COUNT(siswa.ids) AS jumlah_siswa FROM kelas
LEFT JOIN guru  ON kelas.idg = guru.IDG
LEFT JOIN siswa ON kelas.id_kelas = siswa.id_kelas
GROUP BY kelas.id_kelas, kelas.nama_kelas, kelas.jurusan, kelas.idg, guru.nama_guru
ORDER BY kelas.nama_kelas ASC";

// option guru
$guru = $conn->query("SELECT IDG, nama_guru FROM guru ORDER BY nama_guru ASC");
$list_guru = [];
while ($g = $guru->fetch_assoc()) {
$list_guru[] = $g;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Kelas</title>
</head>

<body>
    <main class="container mt-4">

        <div class="page-header mb-3">
            <h2 class="fw-bold mb-0" style="color: #2d6a4f;">Data Kelas</h2>
            <small class="text-muted">Kelola Data Kelas Untuk SPP</small>
        </div>

        <!-- Tabel Kelas -->
        <table class="table table-striped table-hover mt-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Jurusan</th>
                    <th>Jumlah Siswa</th>
                    <th>Wali Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $data_kelas = $conn->query($query_kelas);
                while ($kls = $data_kelas->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $kls['nama_kelas'] ?></td>
                    <td><?= $kls['jurusan'] ?></td>
                    <td><?= $kls['jumlah_siswa'] ?></td>
                    <td><?= $kls['nama_guru'] ?? '-' ?></td>
                    <td>
                        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                            data-bs-target="#detail<?= $kls['id_kelas'] ?>">
                            <i class="bi bi-info-circle"></i>
                        </button>
                        <button class="btn btn-outline-info btn-sm" data-bs-toggle="modal"
                            data-bs-target="#edit<?= $kls['id_kelas'] ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php
        $data_kelas2 = $conn->query($query_kelas);
        while ($kls = $data_kelas2->fetch_assoc()):
        $id_kelas = $kls['id_kelas'];

        $siswa_kelas = $conn->query(
            "SELECT siswa.ids, siswa.nis, siswa.nama,
            (SELECT COUNT(*) FROM pembayaran
            WHERE id_siswa = siswa.ids
            AND bulan = '$bulan_ini'
            AND tahun  = '$tahun_ini') AS sudah_bayar FROM siswa
            WHERE siswa.id_kelas = $id_kelas
            ORDER BY siswa.nama ASC"
        );
    ?>

        <!-- Modal Detail Kelas Start-->
        <div class="modal fade" id="detail<?= $id_kelas ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Detail Kelas: <?= $kls['nama_kelas'] ?></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p><b>Kelas :</b> <?= $kls['nama_kelas'] ?></p>
                        <p><b>Jurusan :</b> <?= $kls['jurusan'] ?></p>
                        <p><b>Wali Kelas :</b> <?= $kls['nama_guru'] ?? '-' ?></p>
                        <p><b>Jumlah Siswa :</b> <?= $kls['jumlah_siswa'] ?> siswa</p>
                        <hr>
                        <h6>Daftar Siswa — Status Bayar Bulan <?= $bulan_ini ?> <?= $tahun_ini ?></h6>

                        <table class="table table-bordered table-sm table-striped">
                            <thead class="table-secondary">
                                <tr>
                                    <th>No</th>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Status Bulan Ini</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if ($siswa_kelas->num_rows > 0):
                                while ($s = $siswa_kelas->fetch_assoc()):
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $s['nis'] ?></td>
                                    <td><?= $s['nama'] ?></td>
                                    <td>
                                        <?php if ($s['sudah_bayar'] > 0): ?>
                                        <span class="badge bg-success">Lunas</span>
                                        <?php else: ?>
                                        <span class="badge bg-danger">Belum Bayar</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php
                                endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada siswa di kelas ini.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Detail Kelas End -->

        <!-- Modal Edit Kelas  Start-->
        <div class="modal fade" id="edit<?= $id_kelas ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Edit Kelas</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>?page=data-kelas">
                            <input type="hidden" name="id_kelas" value="<?= $id_kelas ?>">
                            <div class="mb-3">
                                <label>Nama Kelas</label>
                                <input type="text" name="nama_kelas" class="form-control"
                                    value="<?= $kls['nama_kelas'] ?>">
                            </div>
                            <div class="mb-3">
                                <label>Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" value="<?= $kls['jurusan'] ?>">
                            </div>
                            <div class="mb-3">
                                <label>Wali Kelas</label>
                                <select name="idg" class="form-select">
                                    <option value="">--- Pilih Guru ---</option>
                                    <?php foreach ($list_guru as $g): ?>
                                    <option value="<?= $g['IDG'] ?>"
                                        <?= ($g['IDG'] == $kls['idg']) ? 'selected' : '' ?>>
                                        <?= $g['nama_guru'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" name="update" class="btn btn-success w-100">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php endwhile; ?>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>