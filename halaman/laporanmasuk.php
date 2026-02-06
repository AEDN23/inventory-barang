<?php
$page_tittle = "LAPORAN MASUK";
$title = "Laporan Masuk";
include 'layout/header.php';

// Ambil parameter filter dari URL
$start_date = isset($_GET['start']) ? $_GET['start'] : null;
$end_date = isset($_GET['end']) ? $_GET['end'] : null;
$supplier = isset($_GET['supplier']) ? $_GET['supplier'] : null;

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
        <h1 class="mt-4">LAPORAN ITEM MASUK</h1>
        <br>

        <?php if (!isset($_GET['hideformfilter'])) { ?>
            <h3>Quick Filter</h3>
            <a href="laporanmasuk?start=<?= $today; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Today</a>
            <a href="laporanmasuk?start=<?= $yesterday; ?>&end=<?= $yesterday; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Yesterday</a>
            <a href="laporanmasuk?start=<?= $last_week; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Last Week</a>
            <a href="laporanmasuk?start=<?= $last_month; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Last Month</a>
            <a href="laporanmasuk?start=<?= $last_6month; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Last 6 Month</a>
            <a href="laporanmasuk?start=<?= $last_year; ?>&end=<?= $today; ?>&hideformfilter=true&filter=Submit"
                class="btn btn-dark">Last Year</a>
            <a href="laporanmasuk?showAll=true&hideformfilter=true" class="btn btn-danger">Show All Without Filter</a>

            <br><br>
            <h3>Advance Filter</h3>
            <form method="GET" action="laporanmasuk">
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
                        <label for="">Supplier:</label>
                        <select name="supplier" class="form-control me-2">
                            <option value="">- Pilih Supplier -</option>
                            <?php
                            // Mengambil data dari tabel supplier
                            $querySupplier = "SELECT id, nama_supplier FROM supplier";
                            $resultSupplier = mysqli_query($conn, $querySupplier);
                            while ($u = mysqli_fetch_assoc($resultSupplier)) {
                                $selected = (isset($_GET['supplier']) && $_GET['supplier'] == $u['id']) ? 'selected' : '';
                                echo '<option value="' . $u['id'] . '" ' . $selected . '>' . $u['nama_supplier'] . '</option>';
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
                SELECT bm.transaksi, bm.kode_barang, bm.tanggal_masuk, s.nama_supplier, mb.jenis_barang, mb.nama_barang, mb.maker, mb.satuan, bm.jumlah_masuk, bm.note
                FROM barang_masuk bm
                LEFT JOIN master_barang mb ON bm.kode_barang = mb.kode_barang
                LEFT JOIN supplier s ON bm.supplier_id = s.id
            ";

            // Filter kondisi berdasarkan parameter
            $conditions = [];
            if ($start_date) {
                $conditions[] = "bm.tanggal_masuk >= '$start_date'";
            }
            if ($end_date) {
                $conditions[] = "bm.tanggal_masuk <= '$end_date'";
            }
            if ($supplier) {
                $conditions[] = "bm.supplier_id = '$supplier'";
            }

            // Gabungkan kondisi jika ada
            if (!empty($conditions)) {
                $query .= " WHERE " . implode(" AND ", $conditions);
            }

            // Tambahkan urutan berdasarkan tanggal (DESC untuk tahun terbaru di atas)
            $query .= " ORDER BY bm.tanggal_masuk DESC";

            // Jalankan query
            $result = mysqli_query($conn, $query);
            $data_count = mysqli_num_rows($result);

            // Display message based on filter type
            if (isset($_GET['showAll'])) {
                $display_message = "Menampilkan semua data barang masuk";
            } else {
                $re_start = date("d F Y", strtotime($start_date));
                $re_end = date("d F Y", strtotime($end_date));
                $display_message = "Data barang masuk dari tanggal <b>$re_start</b> sampai <b>$re_end</b>";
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
                            <th>SUPPLIER</th>
                            <th>JENIS BARANG</th>
                            <th>NAMA BARANG</th>
                            <th>MAKER</th>
                            <th>SATUAN</th>
                            <th>JUMLAH</th>
                            <th>NOTE</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($data_count > 0) {
                            while ($data = mysqli_fetch_array($result)) {
                                ?>
                                <tr class="text-center">
                                    <td><?= $data['transaksi']; ?></td>
                                    <td><?= $data['kode_barang']; ?></td>
                                    <td><?= $data['tanggal_masuk']; ?></td>
                                    <td><?= $data['nama_supplier']; ?></td>
                                    <td><?= $data['jenis_barang']; ?></td>
                                    <td><?= $data['nama_barang']; ?></td>
                                    <td><?= $data['maker']; ?></td>
                                    <td><?= $data['satuan']; ?></td>
                                    <td><?= $data['jumlah_masuk']; ?></td>
                                    <td><?= $data['note']; ?></td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="10" class="text-center">No data!</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <br>
            <a href="laporanmasuk" class="btn btn-secondary">Clear Filter</a>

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
                    title: 'Laporan Barang Masuk - PT Elastomix Indonesia',
                    filename: 'Laporan_Barang_Masuk_' + new Date().toISOString().slice(0, 10),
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
                    title: 'Laporan Barang Masuk',
                    filename: 'Laporan_Barang_Masuk_' + new Date().toISOString().slice(0, 10),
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
                        doc.content[1].table.widths = ['*', '*', '*', '*', '*', '*', '*', '*', '*', '*'];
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
                    title: 'Laporan Barang Masuk',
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