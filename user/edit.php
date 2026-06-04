<?php
include_once __DIR__ . '/../service/connection.php';
session_start();

if ($_SESSION['role'] != 'admin') {
    header("Location:../dashboard.php");
    exit;
}

$id = $_GET['id'];

$user = mysqli_fetch_assoc(mysqli_query($connection, "
SELECT * FROM users WHERE id_user='$id'
"));

if (isset($_POST['update'])) {

    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    mysqli_query($connection, "
    UPDATE users SET
    nama='$nama',
    username='$username',
    role='$role'
    WHERE id_user='$id'
    ");

    header("Location:index.php");
}
?>

<!-- HTML -->

</div>
<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header">
                Edit User
            </div>

            <div class="card-body">

                <form method="POST">
                    <div class="mb-3">
                        <label>Nama User</label>

                        <input type="text" name="nama" value="<?= $user['nama'] ?>" class="form-control mb-2" required>
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" value="<?= $user['username'] ?>" class="form-control mb-2">
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-select mb-3">
                            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="petugas" <?= $user['role'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                        </select>
                    </div>
                    <button type="submit"
                        name="update"
                        class="btn btn-warning">
                        Update
                    </button>

                    <a href="index.php"
                        class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>

</body>

</html>