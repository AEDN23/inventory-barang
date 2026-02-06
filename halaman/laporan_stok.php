<?php

$page_tittle = "LAPORAN STOK";
$title = "Laporan Stok | Elastomix";
include "layout/header.php";
?>

<!-- DataTables Export Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<main>
    <div class="container-fluid">
        <h1 class="mt-4 text-center mb-5">Laporan Stok Barang</h1>

        <!-- Tabel Laporan Stok -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>TABEL LIST BARANG
                <button id="exportBtn" style="border-radius: 10px;" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Ekspor ke Excel
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-bordered" id="laporanStokTable" width="100%"
                        cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                <th>NO</th>
                                <th>NAMA BARANG</th>
                                <th>JENIS BARANG</th>
                                <th>DESKRIPSI</th>
                                <th>STOK AWAL</th>
                                <th>IN ITEM</th>
                                <th>OUT ITEM</th>
                                <th>STOK</th>
                                <th>SATUAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ambilsemuastock = mysqli_query($conn, "
                                SELECT 
                                    master_barang.jumlah, 
                                    master_barang.garansi,
                                    master_barang.kode_barang, 
                                    master_barang.stok_awal,
                                    master_barang.nama_barang, 
                                    master_barang.jenis_barang, 
                                    master_barang.satuan, 
                                    COALESCE((SELECT SUM(jumlah_masuk) FROM barang_masuk WHERE barang_masuk.kode_barang = master_barang.kode_barang), 0) AS jumlah_masuk, 
                                    COALESCE((SELECT SUM(jumlah_keluar) FROM barang_keluar WHERE barang_keluar.kode_barang = master_barang.kode_barang AND barang_keluar.status_approve = 'approved'), 0) AS jumlah_keluar, 
                                    (COALESCE((SELECT SUM(jumlah_masuk) FROM barang_masuk WHERE barang_masuk.kode_barang = master_barang.kode_barang), 0) - 
                                    COALESCE((SELECT SUM(jumlah_keluar) FROM barang_keluar WHERE barang_keluar.kode_barang = master_barang.kode_barang AND barang_keluar.status_approve = 'approved'), 0)) AS stok 
                                FROM master_barang
                            ");
                            $i = 1;
                            while ($data = mysqli_fetch_array($ambilsemuastock)) {
                                $kbarang = $data['kode_barang'];
                                $namabarang = $data['nama_barang'];
                                $jenisBarang = $data['jenis_barang'];
                                $garansi = $data['garansi'];
                                $stok_awal = $data['stok_awal'];
                                $jumlah_masuk = $data['jumlah_masuk'];
                                $jumlah_keluar = $data['jumlah_keluar'];
                                $jumlah = $data['jumlah'];
                                $satuan = $data['satuan'];
                                ?>
                                <tr class="text-center <?= ((int) $jumlah < 2) ? 'jumlah-merah' : ''; ?>">
                                    <td><?= $i++; ?></td>
                                    <td><?= $kbarang; ?></td>
                                    <td><?= $jenisBarang; ?></td>
                                    <td><?= $namabarang; ?></td>
                                    <td><?= $stok_awal; ?></td>
                                    <td><?= $jumlah_masuk; ?></td>
                                    <td><?= $jumlah_keluar; ?></td>
                                    <td><?= $jumlah; ?></td>
                                    <td><?= $satuan; ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    $(document).ready(function () {
        // Destroy existing DataTable jika ada untuk menghindari konflik
        if ($.fn.DataTable.isDataTable('#laporanStokTable')) {
            $('#laporanStokTable').DataTable().destroy();
        }

        // Initialize DataTable dengan fitur export
        var table = $('#laporanStokTable').DataTable({
            // DOM Layout: l=length menu, B=buttons, f=filter, r=processing, t=table, i=info, p=pagination
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Export Excel',
                    title: 'Laporan Stok Barang - PT Elastomix Indonesia',
                    filename: 'Laporan_Stok_' + new Date().toISOString().slice(0, 10),
                    className: 'btn btn-success',
                    exportOptions: {
                        modifier: {
                            search: 'applied', // Hanya export data yang terfilter
                            order: 'applied',  // Gunakan urutan yang ditampilkan
                            page: 'all'        // Export semua halaman yang terfilter
                        }
                    }
                }
            ],
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            "ordering": true,
            "searching": true,
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });

        // Trigger export saat tombol diklik
        $('#exportBtn').on('click', function () {
            // Check if JSZip is loaded
            if (typeof JSZip === 'undefined') {
                alert('JSZip library belum terload! Mohon refresh halaman.');
                return;
            }

            // Trigger button export
            table.button(0).trigger();
        });
    });
</script>

<?php
require "../footer.php";
?>