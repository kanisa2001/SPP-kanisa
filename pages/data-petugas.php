<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

// Agar mempertahankan halaman setelah submit form
$redirect_url = $_SERVER['PHP_SELF'] . '?page=data-petugas';

if(isset($_POST['simpan'])){
    $username = $conn->real_escape_string($_POST['username']);
    $pw = $_POST['password'];
    $id_hak = (int)$_POST['hak'];

    if($username != '' && $pw != '' && $id_hak != 0){
        $hash_pw = password_hash($pw, PASSWORD_DEFAULT);
        $conn->query("INSERT INTO t_admin (username, password, id_hak) VALUES ('$username','$hash_pw',$id_hak)");
    }

    header("Location: " . $redirect_url);
    exit;
}

if(isset($_POST['update'])){
    $id = (int)$_POST['id'];
    $username = $conn->real_escape_string($_POST['username']);
    $pw = $_POST['password'];
    $id_hak = (int)$_POST['hak'];

    if($pw != ""){
        $hash_pw = password_hash($pw, PASSWORD_DEFAULT);
        $conn->query("UPDATE t_admin SET username='$username', password='$hash_pw', id_hak=$id_hak WHERE IDA=$id");
    } else {
        $conn->query("UPDATE t_admin SET username='$username', id_hak='$id_hak' WHERE IDA=$id");
    }

    header("Location: " . $redirect_url);
    exit;
}

if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM t_admin WHERE IDA=$id");

    header("Location: " . $redirect_url);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Data Petugas</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <main class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-0" style="color: #2d6a4f;">Data Petugas</h2>
                <small class="text-muted">Data Petugas dan Admin Pengelola SPP</small>
            </div>
            <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalPetugas">
                <i class="bi bi-plus-lg me-1"></i> Tambah Petugas
            </button>
        </div>

        <!-- Modal tambah petugas start -->
        <div class="modal fade" id="modalPetugas">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Tambah Data Petugas</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>?page=data-petugas">
                            <div class="mb-3">
                                <label class="col-form-label">Username</label>
                                <input type="text" name="username" class="form-control"
                                    placeholder="Masukkan Username...">
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Masukkan Password...">
                            </div>
                            <div class="mb-3">
                                <label>Hak</label>
                                <select class="form-select" name="hak">
                                    <option value="">--- Pilih Role ---</option>
                                    <?php
                                $hak = $conn->query("SELECT * FROM t_hak");
                                foreach($hak as $h){
                                    echo "<option value='{$h['id_hak']}'>{$h['jenis_hak']}</option>";
                                }
                                ?>
                                </select>
                            </div>
                            <button type="submit" name="simpan" class="btn btn-success w-100">
                                Simpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal tambah pertugas end -->

        <table class="table table-striped table-hover mt-2">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Hak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $data = $conn->query("SELECT * FROM t_admin JOIN t_hak ON t_admin.id_hak = t_hak.id_hak");
                foreach($data as $admin){
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $admin['username'] ?></td>
                    <td>********</td>
                    <td><?= $admin['jenis_hak'] ?></td>
                    <td>
                        <button class="btn btn-outline-info btn-sm" data-bs-toggle="modal"
                            data-bs-target="#edit<?= $admin['IDA'] ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>

                        <a href="<?= $_SERVER['PHP_SELF'] ?>?page=data-petugas&hapus=<?= $admin['IDA'] ?>"
                            class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin mau hapus?')">
                            <i class="bi bi-trash"></i>
                        </a>

                    </td>
                </tr>

                <!-- Modal edit start -->
                <div class="modal fade" id="edit<?= $admin['IDA'] ?>">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5>Edit Data</h5>
                                <button class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>?page=data-petugas">
                                    <input type="hidden" name="id" value="<?= $admin['IDA'] ?>">

                                    <div class="mb-3 row">
                                        <label class="col-sm-2 col-form-label">Username</label>
                                        <div class="col-sm-10">
                                            <input type="text" name="username" value="<?= $admin['username'] ?>"
                                                class="form-control">
                                        </div>

                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-2 col-form-label">Password</label>
                                        <div class="col-sm-10">
                                            <input type="password" name="password" class="form-control"
                                                placeholder="Kosongkan jika tidak diubah">
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class=" col-sm-2 col-form-label">Hak</label>
                                        <div class="col-sm-10">
                                            <select class=" form-select" name="hak">
                                                <?php
                                                $hak = $conn->query("SELECT * FROM t_hak");
                                                foreach($hak as $h){
                                                    $selected = ($h['id_hak'] == $admin['id_hak']) ? "selected" : "";
                                                    echo "<option value='{$h['id_hak']}' $selected>{$h['jenis_hak']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                    </div>

                                    <button type="submit" name="update" class="btn btn-success w-100">
                                        Ubah
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- modal edit end -->
                <?php } ?>
            </tbody>
        </table>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>