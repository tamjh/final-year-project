$(document).ready(function () {
  $("#new-btn").click(function () {
    // Show the modal
    $("#myModal").modal("show");
  });

  $(".cancel-btn").click(function () {
    // Show the modal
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

  const table = $("#sv-table").DataTable({
    paging: true,
    info: true,
    ordering: true,
    searching: true,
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
    drawCallback: function (settings) {
      // Get the DataTable API instance
      let api = new $.fn.dataTable.Api(settings);

      // Get current page rows
      let rows = api.rows({ page: "current" }).nodes();

      // Reset all rowspans and make cells visible
      $(rows).find("td").attr("rowspan", 1).show();

      // Track groups
      let supervisorGroups = {};

      // First pass: Count groups
      api
        .rows({ page: "current" })
        .data()
        .each(function (data, i) {
          let supervisor = data[0];
          let quota = data[1];
          let key = supervisor + "|" + quota;

          if (!supervisorGroups[key]) {
            supervisorGroups[key] = {
              startIndex: i,
              count: 1,
            };
          } else {
            supervisorGroups[key].count++;
          }
        });

      // Second pass: Apply rowspans and hide cells
      api
        .rows({ page: "current" })
        .data()
        .each(function (data, i) {
          let supervisor = data[0];
          let quota = data[1];
          let key = supervisor + "|" + quota;
          let group = supervisorGroups[key];

          if (i !== group.startIndex) {
            // Hide cells for non-first rows in group
            $(rows[i]).find("td:eq(0)").hide();
            $(rows[i]).find("td:eq(1)").hide();
          } else {
            // Set rowspan on first row of group
            $(rows[i]).find("td:eq(0)").attr("rowspan", group.count);
            $(rows[i]).find("td:eq(1)").attr("rowspan", group.count);
          }
        });
    },
  });

  // Re-draw table on search
  table.on("search.dt", function () {
    setTimeout(function () {
      table.draw(false);
    }, 0);
  });

  // Re-draw table on page change
  table.on("page.dt", function () {
    setTimeout(function () {
      table.draw(false);
    }, 0);
  });

  // Re-draw table on order
  table.on("order.dt", function () {
    setTimeout(function () {
      table.draw(false);
    }, 0);
  });
});
