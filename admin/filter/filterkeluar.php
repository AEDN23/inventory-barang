<?php
require "../../backend/function.php";

// Ambil parameter filter dari URL
$start_date = isset($_GET['start']) ? $_GET['start'] : null;
$end_date = isset($_GET['end']) ? $_GET['end'] : null;
$user = isset($_GET['user']) ? $_GET['user'] : null;

// Query untuk mengambil data sesuai dengan filter
$query = "
     SELECT bk.id, bk.kode_barang, bk.tanggal_keluar, bk.user1, 
                                  bk.jumlah_keluar, bk.note, bk.status_approve, bk.alasan,
                                  mb.jenis_barang, mb.nama_barang, mb.maker, mb.satuan, bk.transaksi
     
    FROM barang_keluar bk
    LEFT JOIN master_barang mb ON bk.kode_barang = mb.kode_barang
     
";



// Filter kondisi berdasarkan parameter
$conditions = [];
if ($start_date) {
    $conditions[] = "bk.tanggal_keluar >= '$start_date'";
}
if ($end_date) {
    $conditions[] = "bk.tanggal_keluar <= '$end_date'";
}
if ($user) {
    $conditions[] = "bk.user1 = '$user1'";
}
if ($user) {
    $conditions[] = "bk.status_approve = '$status_approve'";
}

// Gabungkan kondisi jika ada
if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

// Tambahkan urutan berdasarkan tanggal
$query .= " ORDER BY bk.tanggal_keluar DESC";

// Jalankan query
$result = mysqli_query($conn, $query);
?>

<html>

<head>
    <title>Export barang keluar</title>
    <link rel="stylesheet" href="../../css/bootstrap.min.css">
    <script src="../../js/jquery.min.js"></script>
    <script src="../../js/popper.min.js"></script>
    <script src="../../js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../../css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="../../css/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../../css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="../../js/jquery.dataTables.js"></script>
</head>

<body>
    <div class="container">
        <h2 class="text-center">Data Barang</h2>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index">Halaman awal</a></li>
            <li class="breadcrumb-item active">Import Dokumen</li>
        </ol>
        <p>Data barang masuk dari tanggal <b><?= date('d F Y', strtotime($start_date)); ?></b> sampai <b><?= date('d F Y', strtotime($end_date)); ?></b>.</p>

        <div class="data-tables datatable-dark">

            <table class="table table-hover table-striped table-bordered " id="dataTable" width="100%" cellspacing="0">
                 <thead>
                    <tr class="text-center">
                        <th>TRANSAKSI</th>
                        <th>NAMA BARANG</th>
                        <th>TANGGAL</th>
                        <th>USER</th>
                        <th>JENIS BARANG</th>
                        <th>DESKRIPSI</th>
                        <th>MAKER</th>
                        <th>JUMLAH</th>
                        <th>SATUAN</th>
                        <th>NOTE</th>
                        <th>STATUS</th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ambilsemuadatakeluar = mysqli_query($conn, "
                           SELECT bk.id, bk.kode_barang, bk.tanggal_keluar, bk.user1, 
                                  bk.jumlah_keluar, bk.note, bk.status_approve, bk.alasan,
                                  mb.jenis_barang, mb.nama_barang, mb.maker, mb.satuan, bk.transaksi
                           FROM barang_keluar bk
                           LEFT JOIN master_barang mb ON bk.kode_barang = mb.kode_barang
                           ORDER BY bk.tanggal_keluar DESC");

                    $i = 1;
                    while ($data = mysqli_fetch_array($ambilsemuadatakeluar)) {
                        $kode_barang = $data['kode_barang'];
                        $tanggal_keluar = $data['tanggal_keluar'];
                        $user1 = $data['user1'];
                        $jenis_barang = $data['jenis_barang'];
                        $nama_barang = $data['nama_barang'];
                        $maker = $data['maker'];
                        $jumlah_keluar = $data['jumlah_keluar'];
                        $satuan = $data['satuan'];
                        $note = $data['note'];
                        $transaksi = $data['transaksi'];
                        $status_approve = $data['status_approve'];
                        $approve_status = ''; // Inisialisasi variabel
                        if ($status_approve == 'pending') {
                            $approve_status = '<span class="badge bg-warning">Pending</span>';
                        } elseif ($status_approve == 'approved') {
                            $approve_status = '<span class="badge bg-success">Approved</span>';
                        } elseif ($status_approve == 'rejected') {
                            $approve_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                    ?>
                        <tr class="text-center">
                            <td><?= $transaksi; ?></td>
                            <td><?= $kode_barang; ?></td>
                            <td><?= date('d-m-Y', strtotime($tanggal_keluar)); ?></td>
                            <td><?= $user1; ?></td>
                            <td><?= $jenis_barang; ?></td>
                            <td><?= $nama_barang; ?></td>
                            <td><?= $maker; ?></td>
                            <td><?= $jumlah_keluar; ?></td>
                            <td><?= $satuan; ?></td>
                            <td><?= $note; ?></td>
                            <td><?= $approve_status; ?>

                        </tr>
                    <?php
                    }
                    ?>
                </tbody>




            </table>

        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'excel',
                        title: 'Laporan barang keluar'
                    },
                    {
                        extend: 'pdf',
                        title: 'Laporan barang keluar',
                        customize: function(doc) {
                            doc.content[1].table.body.forEach(function(row) {
                                row.forEach(function(cell) {
                                    cell.alignment = 'center';
                                });
                            });
                            doc.pageOrientation = 'landscape';
                            doc.content[1].table.widths = ['*', '*', '*', '*', '*', '*', '*', '*', '*'];
                            doc.content[1].layout = {
                                hLineWidth: function(i) {
                                    return 0.5;
                                },
                                vLineWidth: function(i) {
                                    return 0.5;
                                },
                                hLineColor: function(i) {
                                    return '#000';
                                },
                                vLineColor: function(i) {
                                    return '#000';
                                },
                                fillColor: function(i) {
                                    return (i === 0 || i === doc.content[1].table.body.length) ? '#ccc' : null;
                                }
                            };
                            doc.content[1].margin = [0, 0, 0, 0];
                            doc.content[1].alignment = 'center';
                        }
                    },
                    'print'
                ]
            });
        });
    </script>


    <script src="../../js/jquery-3.5.1.js"></script>
    <script src="../../js/jquery.dataTables.min.js"></script>
    <script src="../../js/dataTables.buttons.min.js"></script>
    <script src="../../js/buttons.flash.min.js"></script>
    <script src="../../js/jszip.min.js"></script>
    <script src="../../js/pdfmake.min.js"></script>
    <script src="../../js/vfs_fonts.js"></script>
    <script src="../../js/buttons.html5.min.js"></script>
    <script src="../../js/buttons.print.min.js"></script>


</body>

</html>