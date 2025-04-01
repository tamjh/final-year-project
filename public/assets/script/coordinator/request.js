$(document).ready(function () {
  $("input[name='course']").on("change", function (e) {
    console.log(e.target.value);
  });

  const reqTable = $("#req-table").DataTable({
    select: true,
    initComplete: function (settings, json) {
      var api = this.api();
      // Add dropdown filter to Department column
      api.columns(4).every(function () {
        var column = this;
        var select = $(
          '<select class="form-select input-sm"><option value="">Status</option></select>',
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
    autoWidth: false,
    columnDefs: [
      {
        targets: 3,
        width: "25%",
        className: "propose-title-col",
      },
      { targets: [3, 4, 5], orderable: false },
    ],
  });

  $(".submit-btn").on("click", function (e) {
    e.preventDefault();

    // Get data attributes
    const student_id = $(this).data("student-id");
    const action = $(this).data("action");

    console.log(`Student ID: ${student_id}, Action: ${action}`);

    //ajax
  });
});

function batchChangeHandler(selectElement) {
  console.log(selectElement.value);

  //ajax
}
