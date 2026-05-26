<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

$redirect_url = $_SERVER['PHP_SELF'] . '?page=Pembayaran';
$id_kelas     = '';
$last_insert_id = 0;
$username_login = $_SESSION['username'] ?? 'Unknown';
$pesan = ''; // kosong dulu, baru diisi setelah submit

// ambil IDA dari t_admin berdasarkan username yang sedang login
$result_idp = $conn->query("SELECT IDA FROM t_admin WHERE username = '$username_login'");
$row_idp    = $result_idp ? $result_idp->fetch_assoc() : [];
$idp        = $row_idp['IDA'] ?? 0;

if (isset($_POST['simpan'])) {
    $id_siswa     = $_POST['ids'] ?? '';
    $bulan        = $_POST['bulan'] ?? [];
    $tahun        = $_POST['tahun'] ?? '';
    $metode_bayar = $_POST['metodepembayaran'] ?? '';
    $jumlah_per_bulan = (int) str_replace(['.', ',', ' '], '', $_POST['jumlah_per_bulan'] ?? '0');
    $tanggal      = $_POST['tanggal'] ?? '';

    if ($id_siswa != '' && !empty($bulan) && $tahun != '' && $metode_bayar != '' && $idp != 0 && $jumlah_per_bulan > 0 && $tanggal != '') {
        foreach ($bulan as $bln) {
            if ($bln == '') continue; // skip bulan yang tidak dipilih
            $bln_safe = $conn->real_escape_string($bln);
            $sql = "INSERT INTO pembayaran (id_siswa, bulan, tahun, metode_pembayaran, idp, jumlah, tanggal_bayar)
                    VALUES ('$id_siswa', '$bln_safe', '$tahun', '$metode_bayar', '$idp', '$jumlah_per_bulan', '$tanggal')";
            if ($conn->query($sql)) {
                $last_insert_id = $conn->insert_id;
            }
        }
        $pesan = 'success';
    } else {
        $pesan = 'error';
    }
}

$id_kelas      = $_POST['kelas'] ?? '';
$selected_siswa = $_POST['ids'] ?? '';

$data_kelas = $conn->query('SELECT * FROM kelas');

if ($id_kelas !== '') {
    $data_siswa = $conn->query("SELECT * FROM siswa WHERE id_kelas = '" . $conn->real_escape_string($id_kelas) . "' ORDER BY nama ASC");
} else {
    $data_siswa = $conn->query("SELECT * FROM siswa WHERE 0");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran SPP</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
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

        <div class="page-header">
            <h2 class="page-title fw-bold">Transaksi SPP</h2>
        </div>

        <?php if ($pesan === 'error'): ?>
        <div class="alert alert-danger">Harap lengkapi semua field sebelum menyimpan.</div>
        <?php endif; ?>

        <div class="card card-custom mt-4">
            <div class="card-header bg-light fw-bold">Pembayaran SPP</div>
            <div class="card-body">
                <form method="POST">

                    <div class="row mb-3">
                        <!-- Pilih Kelas -->
                        <div class="col-md-6">
                            <label class="form-label">Kelas</label>
                            <select class="form-select" name="kelas" onchange="this.form.submit()">
                                <option value="">--- Pilih Kelas ---</option>
                                <?php foreach ($data_kelas as $dk): ?>
                                <option value="<?= $dk['id_kelas'] ?>"
                                    <?= ($id_kelas == $dk['id_kelas']) ? 'selected' : '' ?>>
                                    <?= $dk['nama_kelas'] ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Pilih Siswa -->
                        <div class="col-md-6">
                            <label class="form-label">Nama Siswa</label>
                            <select class="form-select" name="ids">
                                <option value="">--- Pilih Nama Siswa ---</option>
                                <?php foreach ($data_siswa as $ds): ?>
                                <option value="<?= $ds['ids'] ?>"
                                    <?= ($selected_siswa == $ds['ids']) ? 'selected' : '' ?>>
                                    <?= $ds['nama'] ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Pilih Bulan -->
                    <div class="mb-3">
                        <label class="form-label">Pilih Bulan</label>
                        <div class="row align-items-start g-2">
                            <div id="bulan-container" class="col-md-11">
                                <select name="bulan[]" class="form-select mb-2" onchange="hitungTotal()">
                                    <option value="">--- Pilih Bulan Bayar ---</option>
                                    <option>Januari</option>
                                    <option>Februari</option>
                                    <option>Maret</option>
                                    <option>April</option>
                                    <option>Mei</option>
                                    <option>Juni</option>
                                    <option>Juli</option>
                                    <option>Agustus</option>
                                    <option>September</option>
                                    <option>Oktober</option>
                                    <option>November</option>
                                    <option>Desember</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn w-100" style="background-color:#57B98A; color:#e9f5ec;"
                                    onclick="tambahBulan()">
                                    <i class="bi bi-plus-square"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tahun -->
                    <div class="mb-3">
                        <label class="form-label">Tahun Bayar</label>
                        <input type="number" name="tahun" class="form-control" min="2000" max="2099"
                            placeholder="<?= date('Y') ?>" value="<?= $_POST['tahun'] ?? date('Y') ?>" required>
                    </div>

                    <!-- Metode Pembayaran -->
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <div class="input-group">
                            <span class="input-group-text">Via</span>
                            <select name="metodepembayaran" class="form-select">
                                <option value="">--- Pilih Metode ---</option>
                                <option>cash</option>
                                <option>transfer</option>
                            </select>
                        </div>
                    </div>

                    <!-- Jumlah per bulan (input user) -->
                    <div class="mb-3">
                        <label class="form-label">Jumlah per Bulan</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <!-- name="jumlah_per_bulan" agar bisa dibaca $_POST -->
                            <input type="number" name="jumlah_per_bulan" id="jumlah-per-bulan" class="form-control"
                                placeholder="Contoh: 200000" value="<?= $_POST['jumlah_per_bulan'] ?? '200000' ?>"
                                oninput="hitungTotal()" required>
                        </div>
                    </div>

                    <!-- Total otomatis (readonly, hanya tampilan) -->
                    <div class="mb-3">
                        <label class="form-label">Total Pembayaran</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" id="total-bayar" class="form-control" readonly placeholder="0">
                        </div>
                    </div>

                    <!-- Tanggal & Petugas -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Bayar</label>
                            <input type="date" name="tanggal" class="form-control"
                                value="<?= $_POST['tanggal'] ?? date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Petugas</label>
                            <input type="text" class="form-control" value="<?= $username_login ?>" readonly>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="mt-3 d-flex gap-3">
                        <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan Pembayaran</button>
                        <?php if ($pesan === 'success'): ?>
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#printModal">
                            <i class="bi bi-printer fs-6"></i>
                        </button>
                        <?php endif; ?>
                    </div>

                </form>
            </div>
        </div>

    </main>

    <!-- Modal Print -->
    <?php if ($pesan === 'success'): ?>
    <div class="modal fade" id="printModal" tabindex="-1">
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
                        <small class="text-muted">No: SPP-<?= str_pad($last_insert_id, 4, '0', STR_PAD_LEFT) ?></small>
                    </div>

                    <?php
                $id_siswa_print = (int)($_POST['ids'] ?? 0);
                $info = $conn->query("SELECT siswa.nama, kelas.nama_kelas FROM siswa JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE siswa.ids = $id_siswa_print");
                $info_row = $info ? $info->fetch_assoc() : [];
                $bulan_print  = implode(', ', array_filter($_POST['bulan'] ?? []));
                $tahun_print  = $_POST['tahun'] ?? '';
                $tanggal_print = $_POST['tanggal'] ?? '';
                $metode_print  = $_POST['metodepembayaran'] ?? '';
                $jumlah_per_bulan_print = (int) str_replace(['.', ',', ' '], '', $_POST['jumlah_per_bulan'] ?? '0');
                $jumlah_bulan_print = count(array_filter($_POST['bulan'] ?? []));
                $total_print = $jumlah_per_bulan_print * $jumlah_bulan_print;
                ?>

                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td>Nama Siswa</td>
                            <td>:</td>
                            <td><strong><?= $info_row['nama'] ?? '-' ?></strong></td>
                        </tr>
                        <tr>
                            <td>Kelas</td>
                            <td>:</td>
                            <td><?= $info_row['nama_kelas'] ?? '-' ?></td>
                        </tr>
                        <tr>
                            <td>Bulan Bayar</td>
                            <td>:</td>
                            <td><?= $bulan_print ?> <?= $tahun_print ?></td>
                        </tr>
                        <tr>
                            <td>Tanggal Bayar</td>
                            <td>:</td>
                            <td><?= $tanggal_print ?></td>
                        </tr>
                        <tr>
                            <td>Metode Bayar</td>
                            <td>:</td>
                            <td><?= ucfirst($metode_print) ?></td>
                        </tr>
                        <tr>
                            <td>Jumlah</td>
                            <td>:</td>
                            <td><strong>Rp <?= number_format($total_print, 0, ',', '.') ?></strong></td>
                        </tr>
                        <tr>
                            <td>Petugas</td>
                            <td>:</td>
                            <td><?= $username_login ?></td>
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
    <?php endif; ?>

    <script>
    function tambahBulan() {
        const container = document.getElementById("bulan-container");
        const div = document.createElement("div");
        div.classList.add("input-group", "mb-2");
        div.innerHTML = `
        <select name="bulan[]" class="form-select" onchange="hitungTotal()">
            <option value="">--- Pilih Bulan Bayar ---</option>
            <option>Januari</option><option>Februari</option><option>Maret</option>
            <option>April</option><option>Mei</option><option>Juni</option>
            <option>Juli</option><option>Agustus</option><option>September</option>
            <option>Oktober</option><option>November</option><option>Desember</option>
        </select>
        <button type="button" class="btn btn-danger" onclick="hapusBulan(this)">-</button>
    `;
        container.appendChild(div);
    }

    function hapusBulan(btn) {
        btn.parentElement.remove();
        hitungTotal();
    }

    function hitungTotal() {
        // hitung jumlah bulan yang dipilih
        const semuaBulan = document.querySelectorAll('select[name="bulan[]"]');
        let totalBulan = 0;
        semuaBulan.forEach(select => {
            if (select.value !== '') totalBulan++;
        });

        // ambil jumlah per bulan
        const jumlahPerBulan = parseInt(document.getElementById('jumlah-per-bulan').value) || 0;

        // hitung total dan tampilkan
        const total = jumlahPerBulan * totalBulan;
        document.getElementById('total-bayar').value = total.toLocaleString('id-ID');
    }
    </script>

</body>

</html>