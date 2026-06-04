<?php
include_once __DIR__ . '/../service/connection.php';

session_start();
$id = $_GET['id'];

if($_SESSION['role'] != 'admin'){
    header("Location:../dashboard/dashboard.php");
    exit;
}

$query = mysqli_query($connection,"SELECT * FROM users ORDER BY id_user DESC");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            Detail User
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th width="25%">Nama</th>
                    <td><?= $data['nama']; ?></td>
                </tr>

                <tr>
                    <th>Username</th>
                    <td><?= $data['username']; ?></td>
                </tr>

                <tr>
                    <th>Role</th>
                    <td><?= $data['role']; ?></td>
                </tr>

                <tr>
                    <th>Dibuat</th>
                    <td><?= $data['created_at']; ?></td>
                </tr>

            </table>

            <a href="index.php"
               class="btn btn-primary">
                Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>