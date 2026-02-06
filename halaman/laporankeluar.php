<?php

$page_tittle = "LAPORAN KELUAR";
$title = "Laporan Keluar";
include 'layout/header.php';

// Ambil parameter filter dari URL
$start_date = isset($_GET['start']) ? $_GET['start'] : null;
$end_date = isset($_GET['end']) ? $_GET['end'] : null;
$user = isset($_GET['user']) ? $_GET['user'] : null;

// Today date variables for quick filters
$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$last_week = date('Y-m-d', strtotime('-7 days'));
$last_month = date('Y-m-d', strtotime('-1 month'));
$last_6month = date('Y-m-d', strtotime('-6 months'));
$last_year = date('Y-m-d', strtotime('-1 year'));
?>

<main>
    <div class="container-fluid">
        <h1 class="mt-4">LAPORAN ITEM KELUAR</h1>
        <br>

        <?php if (!isset($_GET['hideformfilter'])) { ?>
            <h3>Quick Filter</h3>
            <a href="laporankeluar?start=<?= $today; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Today</a>
            <a href="laporankeluar?start=<?= $yesterday; ?>&end=<?= $yesterday; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Yesterday</a>
            <a href="laporankeluar?start=<?= $last_week; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Last Week</a>
            <a href="laporankeluar?start=<?= $last_month; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Last Month</a>
            <a href="laporankeluar?start=<?= $last_6month; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Last 6 Month</a>
            <a href="laporankeluar?start=<?= $last_year; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Last Year</a>
            <a href="laporankeluar?showAll=true&hideformfilter=true" class="btn btn-danger">Show All Without Filter</a>

            <br><br>
            <h3>Advance Filter</h3>
            <form method="GET" action="laporankeluar">
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="">Start date:</label>
                        <input type="date" name="start" class="form-control" onclick="this.showPicker()"
                            value="<?= isset($_GET['start']) ? $_GET['start'] : ''; ?>" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="">End date:</label>
                        <input type="date" name="end" class="form-control" onclick="this.showPicker()"
                            value="<?= isset($_GET['end']) ? $_GET['end'] : date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="">User:</label>
                        <select name="user" class="form-control me-2">
                            <option value="">- Pilih User -</option>
                            <?php
                            // Mengambil data dari tabel user
                            $queryUser = "SELECT id, nama_lengkap FROM user";
                            $resultUser = mysqli_query($conn, $queryUser);
                            while ($u = mysqli_fetch_assoc($resultUser)) {
                                $selected = (isset($_GET['user']) && $_GET['user'] == $u['id']) ? 'selected' : '';
                                echo '<option value="' . $u['id'] . '" ' . $selected . '>' . $u['nama_lengkap'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <input type="hidden" name="hideformfilter" value="true">
                <input type="submit" name="filter" class="btn btn-primary" value="Submit">
            </form>
        <?php } ?>

        <?php
        if (isset($_GET['filter']) || isset($_GET['showAll'])) {
            // Build query with filters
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
                $conditions[] = "bk.user1 = '$user'";
            }

            // Gabungkan kondisi jika ada
            if (!empty($conditions)) {
                $query .= " WHERE " . implode(" AND ", $conditions);
            }

            // Tambahkan urutan berdasarkan tanggal (DESC untuk tahun terbaru di atas)
            $query .= " ORDER BY bk.tanggal_keluar DESC";

            // Jalankan query
            $result = mysqli_query($conn, $query);
            $data_count = mysqli_num_rows($result);

            // Display message based on filter type
            if (isset($_GET['showAll'])) {
                $display_message = "Menampilkan semua data barang keluar";
            } else {
                $re_start = date("d F Y", strtotime($start_date));
                $re_end = date("d F Y", strtotime($end_date));
                $display_message = "Data barang keluar dari tanggal <b>$re_start</b> sampai <b>$re_end</b>";
            }
            ?>

            <br>
            <p><?= $display_message; ?>. Terdapat <span class="badge bg-secondary"><?= $data_count; ?> data</span></p>

            <button id="exportExcelBtn" style="border-radius: 10px; margin-bottom: 10px;" class="btn btn-success">
                <i class="fas fa-file-excel"></i> Export to Excel
            </button>

            <div class="data-tables datatable-dark">
                <table class="table table-hover table-striped table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-center">
                            <th>TRANSAKSI</th>
                            <th>KODE BARANG</th>
                            <th>TANGGAL</th>
                            <th>USER</th>
                            <th>JENIS BARANG</th>
                            <th>NAMA BARANG</th>
                            <th>MAKER</th>
                            <th>JUMLAH</th>
                            <th>SATUAN</th>
                            <th>NOTE</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($data_count > 0) {
                            while ($data = mysqli_fetch_array($result)) {
                                $status_approve = $data['status_approve'];
                                $approve_status = '';
                                if ($status_approve == 'pending') {
                                    $approve_status = '<span class="badge bg-warning">Pending</span>';
                                } elseif ($status_approve == 'approved') {
                                    $approve_status = '<span class="badge bg-success">Approved</span>';
                                } elseif ($status_approve == 'rejected') {
                                    $approve_status = '<span class="badge bg-danger">Rejected</span>';
                                }
                                ?>
                                <tr class="text-center">
                                    <td><?= $data['transaksi']; ?></td>
                                    <td><?= $data['kode_barang']; ?></td>
                                    <td><?= $data['tanggal_keluar']; ?></td>
                                    <td><?= $data['user1']; ?></td>
                                    <td><?= $data['jenis_barang']; ?></td>
                                    <td><?= $data['nama_barang']; ?></td>
                                    <td><?= $data['maker']; ?></td>
                                    <td><?= $data['jumlah_keluar']; ?></td>
                                    <td><?= $data['satuan']; ?></td>
                                    <td><?= $data['note']; ?></td>
                                    <td><?= $approve_status; ?></td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="11" class="text-center">No data!</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <br>
            <a href="laporankeluar" class="btn btn-secondary">Clear Filter</a>

        <?php } ?>
    </div>
</main>

<!-- DataTables Scripts -->
<script src="../js/jquery-3.5.1.js"></script>
<script src="../js/jquery.dataTables.min.js"></script>
<script src="../js/dataTables.buttons.min.js"></script>
<script src="../js/buttons.flash.min.js"></script>
<script src="../js/jszip.min.js"></script>
<script src="../js/pdfmake.min.js"></script>
<script src="../js/vfs_fonts.js"></script>
<script src="../js/buttons.html5.min.js"></script>
<script src="../js/buttons.print.min.js"></script>

<script>
    $(document).ready(function () {
        // Initialize DataTable dengan buttons
        var table = $('#dataTable').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    title: 'Laporan Barang Keluar - PT Elastomix Indonesia',
                    filename: 'Laporan_Barang_Keluar_' + new Date().toISOString().slice(0, 10),
                    className: 'btn btn-success',
                    exportOptions: {
                        modifier: {
                            search: 'applied',
                            order: 'applied',
                            page: 'all'
                        }
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    title: 'Laporan Barang Keluar',
                    filename: 'Laporan_Barang_Keluar_' + new Date().toISOString().slice(0, 10),
                    orientation: 'landscape',
                    className: 'btn btn-danger',
                    exportOptions: {
                        modifier: {
                            search: 'applied',
                            order: 'applied',
                            page: 'all'
                        }
                    },
                    customize: function (doc) {
                        doc.content[1].table.body.forEach(function (row) {
                            row.forEach(function (cell) {
                                cell.alignment = 'center';
                            });
                        });
                        doc.content[1].table.widths = ['*', '*', '*', '*', '*', '*', '*', '*', '*', '*', '*'];
                        doc.content[1].layout = {
                            hLineWidth: function (i) { return 0.5; },
                            vLineWidth: function (i) { return 0.5; },
                            hLineColor: function (i) { return '#000'; },
                            vLineColor: function (i) { return '#000'; },
                            fillColor: function (i) {
                                return (i === 0 || i === doc.content[1].table.body.length) ? '#ccc' : null;
                            }
                        };
                        doc.content[1].margin = [0, 0, 0, 0];
                        doc.content[1].alignment = 'center';
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print"></i> Print',
                    title: 'Laporan Barang Keluar',
                    className: 'btn btn-info',
                    exportOptions: {
                        modifier: {
                            search: 'applied',
                            order: 'applied',
                            page: 'all'
                        }
                    }
                }
            ]
        });

        // Trigger export Excel saat tombol manual diklik
        $('#exportExcelBtn').on('click', function () {
            table.button(0).trigger();
        });
    });
</script>

<?php include "../footer.php"; ?>