<?php
$base_url = "/lsp";
?>
<!-- SIDEBAR -->
<style>
    body {
        background: #f4f6f9;
    }

    .sidebar {
        min-height: 100vh;
        background: #212529;
    }

    .sidebar .nav-link {
        color: #adb5bd;
        padding: 12px;
        border-radius: 8px;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background: #0d6efd;
        color: white;
    }

    .card-dashboard {
        border: none;
        border-radius: 15px;
        transition: 0.3s;
    }

    .card-dashboard:hover {
        transform: translateY(-5px);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 24px;
        color: white;
    }

    .bg-total {
        background: #0d6efd;
    }

    .bg-masuk {
        background: #198754;
    }

    .bg-keluar {
        background: #dc3545;
    }

    .bg-rendah {
        background: #ffc107;
    }

    .bg-tinggi {
        background: #6f42c1;
    }
</style>
<div class="col-lg-2 col-md-3 sidebar p-3">

    <h4 class="text-white text-center mb-4">
        GudangApp
    </h4>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/dashboard/dashboard.php"
                class="nav-link <?= ($page == 'dashboard') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">

            <a class="nav-link d-flex justify-content-between align-items-center
       <?= ($page == 'barang_masuk' || $page == 'barang_keluar') ? 'active' : ''; ?>"
                data-bs-toggle="collapse"
                href="#persediaanMenu"
                role="button">

                <span>
                    <i class="bi bi-box-seam me-2"></i>
                    Persediaan Barang
                </span>

                <i class="bi bi-chevron-down"></i>
            </a>

            <div class="collapse <?= ($page == 'barang_masuk' || $page == 'barang_keluar') ? 'show' : ''; ?>"
                id="persediaanMenu">

                <ul class="nav flex-column ms-3 mt-2">

                    <li class="nav-item">
                        <a href="<?= $base_url ?>/persediaan/barang_masuk/index.php"
                            class="nav-link <?= ($page == 'barang_masuk') ? 'active' : ''; ?>">
                            <i class="bi bi-arrow-down-circle me-2"></i>
                            Barang Masuk
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= $base_url ?>/persediaan/barang_keluar/index.php"
                            class="nav-link <?= ($page == 'barang_keluar') ? 'active' : ''; ?>">
                            <i class="bi bi-arrow-up-circle me-2"></i>
                            Barang Keluar
                        </a>
                    </li>

                </ul>

            </div>

        </li>

        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/barang/index.php"
                class="nav-link <?= ($page == 'barang') ? 'active' : ''; ?>">
                <i class="bi bi-card-list me-2"></i>
                Daftar Barang
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/kategori/index.php"
                class="nav-link <?= ($page == 'kategori') ? 'active' : ''; ?>">
                <i class="bi bi-card-list me-2"></i>
                Daftar Kategori
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/user/index.php"
                class="nav-link <?= ($page == 'user') ? 'active' : ''; ?>">
                <i class="bi bi-people me-2"></i>
                Manajemen User
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= $base_url ?>/laporan/laporan.php"
                class="nav-link <?= ($page == 'laporan') ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>
                Laporan
            </a>
        </li>

        <li class="nav-item mt-4">
            <a href="<?= $base_url ?>/auth/login.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </a>
        </li>

    </ul>

</div>