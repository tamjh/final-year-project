// Initialize DataTable for the first table (Non-Supervisor Students)
let nonSvTable = new DataTable("#non-sv-table", {
  select: true, // Enables row selection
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
});

// Initialize DataTable for the second table (All Students)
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

// Apply styling to DataTables elements
$(".dataTables_filter").css("margin-block", "20px");
$(".dataTables_length").css("margin-block", "20px");

// Download Button for All Students
$("#download_all").click(function () {
  var customRow = $("<tr>")
    .append(
      $("<td>")
        .attr("colspan", 5)
        .text("All students in batch " + batch),
    )
    .css({ "text-align": "center", "font-weight": "bold" });

  $("#all-student-id thead").prepend(customRow);

  var table2excel = new Table2Excel();
  table2excel.export($("#all-student-id"));

  customRow.remove();
});

// Download Button for Non-SV Students
$("#download_non").click(function () {
  var customRow = $("<tr>")
    .append(
      $("<td>")
        .attr("colspan", 5)
        .text("All non-SV students in batch " + batch),
    )
    .css({ "text-align": "center", "font-weight": "bold" });

  $("#non-sv-table thead").prepend(customRow);
  var table2excel = new Table2Excel();
  table2excel.export($("#non-sv-table"));
  customRow.remove();
});

// Fetch batch ID from selection dropdown
let batch_id = $("select[name='selection_batch']").val();

// Event Listener for batch selection change
$("select[name='selection_batch']").on("change", function () {
  batch_id = $(this).val();
  console.log("Selected Batch ID:", batch_id);
  sendAJAX(batch_id);
});

$("#arrow-down").on("click", function () {
  let arrow = $("#arrow-down");
  let content = $("#non-sv-student-table");
  if (arrow.text() === "▲") {
    // ▼ (Down Arrow)
    arrow.text("▼"); // ▲ (Up Arrow)
    content.slideToggle();
    $(".header-for-non-sv").css({ "border-bottom": "1px grey solid" });
  } else {
    arrow.text("▲");
    content.slideToggle();
    $(".header-for-non-sv").css({ "border-bottom": "0px" });
  }
});

$("#all-arrow-down").on("click", function () {
  let arrow = $("#all-arrow-down");
  let content = $("#all-student-table");
  if (arrow.text() === "▲") {
    // ▼ (Down Arrow)
    arrow.text("▼"); // ▲ (Up Arrow)
    content.slideToggle();
    $("#all-student-show").css({ "border-bottom": "1px grey solid" });
  } else {
    arrow.text("▲");
    content.slideToggle();
    $("#all-student-show").css({ "border-bottom": "0px" });
  }
});

// Function to send AJAX request
function sendAJAX(batch_id) {
  $.ajax({
    url: "/coordinator/updateUndergraduateList",
    type: "POST",
    contentType: "application/json",
    data: JSON.stringify({ batch_id: batch_id }),
    headers: {
      "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
    },
    success: function (response, textStatus, jqXHR) {
      console.log("Response received:", response);
      // Update CSRF token in meta tag
      $("meta[name='csrf-token']").attr(
        "content",
        jqXHR.getResponseHeader("X-CSRF-TOKEN"),
      );
      // Check if response contains valid data
      if (response && response.data) {
        populateTable(response.data);
      } else {
        console.log("Error: response.data is undefined or empty");
      }
    },
    error: function (xhr, status, error) {
      console.log("Error:", xhr.responseText);
    },
  });
}

// Function to populate the table with student data
function populateTable(data) {
  let table = $("#all-student-id").DataTable();
  table.clear().draw(); // Clear existing rows properly

  if (!data || data.length === 0) {
    console.log("No data received");
    return;
  }

  // Append new rows
  data.forEach((student) => {
    table.row
      .add([
        student.name,
        student.matric,
        student.phone,
        student.email,
        student.department_id,
      ])
      .draw(false);
  });

  // Reinitialize dropdown filter after data update
  reinitializeCourseFilter();
}
function reinitializeCourseFilter() {
  var table = $("#all-student-id").DataTable();

  // Clear the existing dropdown and reinitialize
  $("#all-student-id thead select").remove();

  table.columns(4).every(function () {
    var column = this;
    var select = $(
      '<select class="form-select input-sm"><option value="">Course</option></select>',
    )
      .appendTo($(column.header()).empty())
      .on("change", function () {
        var val = $.fn.dataTable.util.escapeRegex($(this).val());
        column.search(val ? "^" + val + "$" : "", true, false).draw();
      });

    // Populate dropdown with unique courses
    column
      .data()
      .unique()
      .sort()
      .each(function (d) {
        select.append('<option value="' + d + '">' + d + "</option>");
      });
  });
}
