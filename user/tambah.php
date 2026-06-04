<?php
include_once __DIR__ . '/../service/connection.php';
session_start();

if ($_SESSION['role'] != 'admin') {
    header("Location:../dashboard/dashboard.php");
    exit;
}

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    mysqli_query($connection, "
        INSERT INTO users(nama,username,password,role)
        VALUES('$nama','$username','$password','$role')
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="card">
            <div class="card-header">Tambah User</div>

            <div class="card-body">

                <form method="POST">

                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama" required>
                    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                    <select name="role" class="form-select mb-3">
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                    </select>

                    <button class="btn btn-success" name="simpan">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>

                </form>

            </div>
        </div>

    </div>

</body>

</html>