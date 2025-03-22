$(document).ready(function () {
  $("#new-btn").click(function () {
    $("#myModal").modal("show");
  });
  $(".cancel-btn").click(function () {
    $("#myModal").modal("hide");
  });
  $("#single-lect").click(function () {
    $(".form-single").show();
    $(".form-multi").hide();
  });
  $("#multi-lect").click(function () {
    $(".form-single").hide();
    $(".form-multi").show();
  });

  // Initialize DataTable with custom rendering
  const table = $("#sv-table").DataTable({
    paging: true,
    info: true,
    ordering: true,
    searching: true,
    pageLength: 10,

    // Turn off built-in sorting for columns with rowspans
    columnDefs: [{ orderable: false, targets: [4] }],

    // Destroy any existing rowspans before redrawing
    preDrawCallback: function (settings) {
      var api = this.api();
      var rows = api.rows().nodes();

      // Reset all rowspans and make all cells visible
      $(rows).find("td[rowspan]").attr("rowspan", 1);
      $(rows).find("td").show();
    },

    // Create a new renderer for the table that handles pagination properly
    rowCallback: function (row, data, index) {
      // No rowspan manipulation here - we'll do that after the table is drawn
    },

    // Set up the department filter
    initComplete: function (settings, json) {
      var api = this.api();
      // Add dropdown filter to Department column
      api.columns(4).every(function () {
        var column = this;
        var select = $(
          '<select class="form-select input-sm"><option value="">Department</option></select>',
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
  });
});
