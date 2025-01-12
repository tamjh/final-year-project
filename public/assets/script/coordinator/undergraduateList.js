// Initialize DataTable for the first table
let nonSvTable = new DataTable("#non-sv-table", {
  select: true, // Enables row selection
});

// Initialize DataTable for the second table
let allStudentTable = $("#all-student-id").DataTable({
  paging: true,
  searching: true,
  initComplete: function (settings, json) {
    var api = this.api();
    // Add dropdown filter to Department column
    api.columns(4).every(function () {
      var column = this;
      var select = $(
        '<select class="form-select input-sm"><option value="">Course</option></select>',
      )
        .appendTo($(column.header()).empty())
        .on("change", function () {
          var val = $.fn.dataTable.util.escapeRegex($(this).val());
          column.search(val ? "^" + val + "$" : "", true, false).draw();
        });

      column
        .data()
        .unique()
        .sort()
        .each(function (d) {
          select.append('<option value="' + d + '">' + d + "</option>");
        });
    });
  },
  columnDefs: [{ targets: [4], orderable: false }],
});

// set datatable
$(".dataTables_filter").css("margin-block", "20px");
$(".dataTables_length").css("margin-block", "20px");

/********************
 * download button
 ********************
 */
$("#download_all").click(function () {
  // Create a new row with your custom message
  var customRow = $("<tr>")
    .append(
      $("<td>")
        .attr("colspan", 5)
        .text("All student in batch " + batch),
    )
    .css({ "text-align": "center", "font-weight": "bold" });

  // Append the custom row to the table
  $("#all-student-id thead").prepend(customRow);

  // Export the table to Excel
  var table2excel = new Table2Excel();
  table2excel.export($("#all-student-id"));

  // Remove the custom row after export
  customRow.remove();
});

$("#download_non").click(function () {
  var customRow = $("<tr>")
    .append(
      $("<td>")
        .attr("colspan", 5)
        .text("All non-SV student in batch " + batch),
    )
    .css({ "text-align": "center", "font-weight": "bold" });
  $("#non-sv-table thead").prepend(customRow);
  var table2excel = new Table2Excel();
  table2excel.export($("#non-sv-table"));
  customRow.remove();
});
