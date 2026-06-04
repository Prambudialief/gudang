<?php
include_once __DIR__ . '/../service/connection.php';
$page = 'user';
session_start();

if($_SESSION['role'] != 'admin'){
    header("Location:../dashboard/dashboard.php");
    exit;
}

$data = mysqli_query($connection,"SELECT * FROM users ORDER BY id_user DESC");
include '../template/header.php';
include '../template/sidebar.php';
?>

<div class="col-lg-10 col-md-9 p-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Manajemen Pengguna</h3>
        <a href="tambah.php" class="btn btn-primary">+ Tambah User</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['username'] ?></td>
                        <td>
                            <span class="badge bg-<?= $row['role']=='admin'?'danger':'secondary' ?>">
                                <?= $row['role'] ?>
                            </span>
                        </td>
                        <td>
                            <a href="detail.php?id=<?= $row['id_user'] ?>" class="btn btn-info btn-sm">Detail</a>
                            <a href="edit.php?id=<?= $row['id_user'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id_user'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus user?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>
<?php
include '../template/footer.php';
?>