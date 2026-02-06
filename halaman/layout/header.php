<?php
require "../BackEnd/function.php";
require "../BackEnd/check_session.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title><?php echo $title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../assets/img/images.jpg" rel="icon">
    <link href="../css/bootstrap@5.3.3.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="../css/styles.css" rel="stylesheet" />
    <link href="../css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <script src="../js/jquery-3.6.0.min.js"></script>
    <script src="../js/bundle.js"></script>
    <script src="../js/all.min.js" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        .stok-merah {
            color: red !important;
        }

        .dropdown-menu {
            max-height: 500px;
            overflow-y: auto;
        }
    </style>
</head>

<body class="sb-nav-fixed">

    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index">
            <img src="../../assets/img/images.jpg" alt="" style="height: 25px; border-radius:5px;"> Inventory
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
            <i class="fas fa-bars"></i>
        </button>
        <div class="input-group"></div>
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-bell-fill"></i>
                    <?php
                    // Hitung jumlah barang dengan stok rendah
                    $sql_count = "SELECT COUNT(*) AS count FROM master_barang WHERE jumlah < 5";
                    $result_count = $conn->query($sql_count);
                    $count = 0;
                    if ($result_count->num_rows > 0) {
                        $row_count = $result_count->fetch_assoc();
                        $count = $row_count['count'];
                    }
                    ?>
                    <?php if ($count > 0): ?>
                        <span class="badge bg-danger"><?php echo $count; ?></span> <!-- Menampilkan angka -->
                    <?php endif; ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <?php
                    $sql = "SELECT kode_barang, jumlah FROM master_barang WHERE jumlah < 2 ORDER BY jumlah ASC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        // Tampilkan stok rendah
                        while ($row = $result->fetch_assoc()) {
                            $kode_barang = htmlspecialchars($row["kode_barang"]);
                            $jumlah = (int) $row["jumlah"];

                            echo '<li><a class="dropdown-item" href="#">' . $kode_barang . ' sisa stok ' . $jumlah . ' </a></li>';
                        }
                    } else {
                        echo '<li><a class="dropdown-item" href="#">Tidak ada barang dengan stok rendah</a></li>';
                    }
                    ?>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../logout.php" title="Logout">
                    <i class='bx bx-log-out'></i>
                </a>
            </li>
        </ul>

    </nav>


    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading" style="margin-top: -0px; ">Stats</div>
                        <a class="nav-link" href="<?= site_url(); ?>/halaman/index"
                            style="margin-top:-10px; margin-top:-10px; ">
                            <div class="sb-nav-link-icon"><i class="bi bi-bar-chart"></i></div>
                            Dashboard
                        </a>



                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] != 'user'): ?>
                            <div class="sb-sidenav-menu-heading" style="margin-top: -10px; ">Master Data</div>
                            <a class="nav-link" href="<?= site_url(); ?>/halaman/databarang" style="margin-top:-10px; ">
                                <div class="sb-nav-link-icon"><i class="bi bi-clipboard-data"></i></div>
                                Data Barang
                            </a>
                            <a class="nav-link" href="<?= site_url(); ?>/halaman/user" style="margin-top:-10px; ">
                                <div class="sb-nav-link-icon"><i class="bi bi-people"></i></div>
                                User
                            </a>
                            <a class="nav-link" href="<?= site_url(); ?>/halaman/supplier" style="margin-top:-10px; ">
                                <div class="sb-nav-link-icon"><i class="bi bi-card-checklist"></i></div>
                                Supplier
                            </a>
                        <?php endif; ?>

                        <div class="sb-sidenav-menu-heading">MANAGEMEN BARANG</div>
                        <a class="nav-link" href="<?= site_url(); ?>/halaman/masuk" style="margin-top:-10px; ">
                            <div class="sb-nav-link-icon"><i class="bi bi-box-arrow-in-up-right"></i></div>
                            Item Masuk
                        </a>
                        <a class="nav-link" href="<?= site_url(); ?>/halaman/keluar" style="margin-top:-10px; ">
                            <div class="sb-nav-link-icon"><i class="bi bi-box-arrow-up-left"></i></div>
                            Item Keluar
                        </a>

                        <div class="sb-sidenav-menu-heading">LAPORAN BARANG</div>
                        <a class="nav-link <?= ($page_tittle == 'LAPORAN MASUK') ? 'active' : ''; ?>"
                            href="laporanmasuk" style="margin-top:-10px; ">
                            <div class="sb-nav-link-icon"><i class="bi bi-graph-up"></i></div>
                            Laporan Item Masuk
                        </a>

                        <a class="nav-link <?= ($page_tittle == 'LAPORAN KELUAR') ? 'active' : ''; ?>"
                            href="laporankeluar" style="margin-top:-10px; ">
                            <div class="sb-nav-link-icon"><i class="bi bi-graph-down"></i></div>
                            Laporan Item Keluar
                        </a>

                        <a class="nav-link <?= ($page_tittle == 'LAPORAN STOK') ? 'active' : ''; ?>" href="laporan_stok"
                            style="margin-top:-10px; ">
                            <div class="sb-nav-link-icon"><i class="bi bi-graph-down"></i></div>
                            Laporan Stok
                        </a>

                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">