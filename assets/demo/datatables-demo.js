// Call the dataTables jQuery plugin
$(document).ready(function () {
  // Check if DataTable is already initialized
  if ($.fn.DataTable.isDataTable("#dataTable")) {
    // If already initialized, destroy it first
    $("#dataTable").DataTable().destroy();
  }

  // Initialize DataTable
  $("#dataTable").DataTable({
    order: [[0, "desc"]], // Sort by column 0 (TRANSAKSI/ID) descending - input terbaru di atas
  });
});
