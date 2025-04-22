let nonSvTable, allStudentTable;
nonSvTable = new DataTable("#non-sv-table", {
  select: true,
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

allStudentTable = $("#all-student-id").DataTable({
  paging: true,
  searching: true,
  initComplete: function (settings, json) {
    var api = this.api();
    var column = api.columns(4); // Department column

    // Clear previous dropdown
    $(column.header()).empty();

    // Create dropdown
    var select = $(
      '<select class="form-select input-sm"><option value="">Course</option></select>',
    )
      .appendTo($(column.header()))
      .on("change", function () {
        var selectedCourse = $(this).val();

        // Custom filtering function
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
          if (selectedCourse === "") return true; // Show all if "All Courses" selected

          var row = allStudentTable.row(dataIndex).node();
          var selectedOption = $(row)
            .find("td:eq(4) select option:selected")
            .text()
            .trim();
          return selectedOption === selectedCourse;
        });

        allStudentTable.draw();
        $.fn.dataTable.ext.search.pop(); // Remove filter after applying
      });

    // Extract course names from the select elements
    var courses = [];
    column
      .nodes()
      .to$()
      .each(function () {
        var $select = $(this).find("select");
        if ($select.length) {
          $select.find("option").each(function () {
            var course = $(this).text().trim();
            if (course && !courses.includes(course)) {
              courses.push(course);
            }
          });
        }
      });

    // Add sorted options
    courses.sort().forEach(function (course) {
      select.append('<option value="' + course + '">' + course + "</option>");
    });
  },
  columnDefs: [{ targets: [4], orderable: false }],
});

// Apply styling to DataTables elements
$(".dataTables_filter").css("margin-block", "20px");
$(".dataTables_length").css("margin-block", "20px");

// Download Button for All Students
$("#download_all").click(function () {
  // Add the custom title row
  var customRow = $("<tr>")
    .append(
      $("<td>")
        .attr("colspan", 6) // Changed to colspan 6 to match all columns
        .text("All students in batch " + batch),
    )
    .css({ "text-align": "center", "font-weight": "bold" });

  $("#all-student-id thead").prepend(customRow);

  // Store original values and HTML
  var originalPhones = [];
  var originalCourses = [];
  var originalSelects = [];

  // Format phone numbers with hyphen after 3rd character
  $("#all-student-id td:nth-child(3)").each(function (index) {
    var phoneValue = $(this).text();
    originalPhones[index] = phoneValue;

    if (phoneValue.length > 3) {
      var formattedPhone =
        phoneValue.substring(0, 3) + "-" + phoneValue.substring(3);
      $(this).text(formattedPhone);
    }
    $(this).attr("data-t", "s");
  });

  // Handle course selects - replace with selected text
  $("#all-student-id td:nth-child(5)").each(function (index) {
    var $td = $(this);
    originalSelects[index] = $td.html(); // Store original HTML

    if ($td.find("select").length) {
      var selectedText = $td.find("select option:selected").text();
      originalCourses[index] = selectedText; // Store the selected text
      $td.text(selectedText); // Replace select with plain text
    } else {
      originalCourses[index] = $td.text();
    }

    $td.attr("data-t", "s");
    $td.css("text-align", "left");
  });

  // Hide the Action column
  $("#all-student-id th:nth-child(6), #all-student-id td:nth-child(6)").hide();

  var table2excel = new Table2Excel({
    preserveColors: true,
    formatCells: true,
    name: "Students Data",
    filename: "students_batch_" + batch + ".xlsx",
  });

  table2excel.export($("#all-student-id"));

  // Restore original values
  $("#all-student-id td:nth-child(3)").each(function (index) {
    $(this).text(originalPhones[index]);
    $(this).removeAttr("data-t");
  });

  // Restore course selects
  $("#all-student-id td:nth-child(5)").each(function (index) {
    $(this).html(originalSelects[index]); // Restore original HTML with select element
    $(this).removeAttr("data-t");
    $(this).css("text-align", "");
  });

  // Show the Action column again
  $("#all-student-id th:nth-child(6), #all-student-id td:nth-child(6)").show();

  // Remove the temporary title row
  customRow.remove();
});

$("#download_non").click(function () {
  // Add the custom title row
  var customRow = $("<tr>")
    .append(
      $("<td>")
        .attr("colspan", 5) // Changed to colspan 6 to match all columns
        .text("Non-Supervisor students in batch " + batch),
    )
    .css({ "text-align": "center", "font-weight": "bold" });

  $("#all-student-id thead").prepend(customRow);

  // Store original values and HTML
  var originalPhones = [];
  var originalCourses = [];
  var originalSelects = [];

  // Format phone numbers with hyphen after 3rd character
  $("#non-sv-table td:nth-child(3)").each(function (index) {
    var phoneValue = $(this).text();
    originalPhones[index] = phoneValue;

    if (phoneValue.length > 3) {
      var formattedPhone =
        phoneValue.substring(0, 3) + "-" + phoneValue.substring(3);
      $(this).text(formattedPhone);
    }
    $(this).attr("data-t", "s");
  });

  var table2excel = new Table2Excel({
    preserveColors: true,
    formatCells: true,
    name: "Students Data",
    filename: "students_batch_" + batch + ".xlsx",
  });

  table2excel.export($("#non-sv-table"));

  // Restore original values
  $("#non-sv-table td:nth-child(3)").each(function (index) {
    $(this).text(originalPhones[index]);
    $(this).removeAttr("data-t");
  });

  // Remove the temporary title row
  customRow.remove();
});

// Fetch batch ID from selection dropdown
let batch_id = $("select[name='selection_batch']").val();

// Event Listener for batch selection change
$("select[name='selection_batch']").on("change", function () {
  batch_id = $(this).val();
  sendAJAX(batch_id);
});

$("select[name='non_stu_selection_batch']").on("change", function () {
  batch_id = $(this).val();
  const url = "updateNonSVUndergraduateList";
  const data = {
    batch_id: batch_id,
  };
  requesting(
    url,
    "post",
    data,
    (response) => {
      updateNonSV(response.data);
    },
    (response) => {
      console.log(response);
    },
    (xhr) => console.log("Error:", xhr.responseText),
  );
});

$("#arrow-down").on("click", function () {
  let arrow = $("#arrow-down");
  let content = $("#non-sv-student-table");
  let downloadBtn = $("#download_non");
  if (arrow.text() === "Non-Supervisor Student ▲") {
    // ▼ (Down Arrow)
    arrow.text("Non-Supervisor Student ▼"); // ▲ (Up Arrow)
    content.slideToggle();
    downloadBtn.toggle();
    $(".header-for-non-sv").css({ "border-bottom": "1px grey solid" });
  } else {
    arrow.text("Non-Supervisor Student ▲");
    content.slideToggle();
    downloadBtn.toggle();
    $(".header-for-non-sv").css({ "border-bottom": "0px" });
  }
});

$("#all-arrow-down").on("click", function () {
  console.log("All Student arrow clicked"); // Debug line
  let arrow = $("#all-arrow-down");
  let content = $("#all-student-table");
  let downloadBtn = $("#download_all");
  console.log("Current button display:", downloadBtn.css("display")); // Debug line

  if (arrow.text() === "All Student ▲") {
    arrow.text("All Student ▼");
    content.slideToggle();
    downloadBtn.toggle();
    $("#all-student-show").css({ "border-bottom": "1px grey solid" });
  } else {
    arrow.text("All Student ▲");
    content.slideToggle();
    downloadBtn.toggle();
    $("#all-student-show").css({ "border-bottom": "0px" });
  }
});

function updateDepartment(e, studentId, ori_department) {
  let departmentId = e.value;
  let $select = $(e);
  let newDepartmentName = $select.find("option:selected").text().trim();

  $.ajax({
    url: "/coordinator/changeDepartment",
    method: "post",
    contentType: "application/json",
    data: JSON.stringify({
      departmentId: departmentId,
      studentId: studentId,
    }),
    headers: {
      "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
    },
    success: function (response, textStatus, jqXHR) {
      // Update CSRF token
      $("meta[name='csrf-token']").attr(
        "content",
        jqXHR.getResponseHeader("X-CSRF-TOKEN"),
      );

      // Refresh the All Student table
      allStudentTable.draw(false);
      reinitializeAllStudentCourseFilter();

      nonSvTable.rows().every(function () {
        let rowData = this.data();
        let rowNode = this.node();
        console.log(rowData, rowNode);
        if (rowData[1] === $(e).closest("tr").find("td:eq(1)").text().trim()) {
          // Update the department display in Non-SV table
          $(rowNode).find("td:eq(4)").text(newDepartmentName);

          // If Non-SV table also has a select element, update it too
          let $nonSvSelect = $(rowNode).find("select");
          if ($nonSvSelect.length) {
            $nonSvSelect.val(departmentId);
          }

          return false;
        }
      });

      showAlert("Success", "Update Success", "success");
    },
    error: function (xhr, status, error) {
      $select.val(ori_department);
    },
  });
}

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
      //console.log("Response received:", response);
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
    // Generate options
    const options = Object.keys(department)
      .map(
        (dep_id) =>
          `<option value="${dep_id}" ${Number(dep_id) === Number(student.department_id) ? "selected" : ""}>
          ${department[dep_id]}
      </option>`,
      )
      .join("");

    // Generate select component
    const selectHTML = `
      <select name="dep_id" class="form-select" onchange="updateDepartment(this, ${student.stu_id}, ${student.department_id})">
        ${options}
      </select>`;

    // Add to DataTables
    table.row
      .add([
        student.name,
        student.matric,
        student.phone,
        student.email,
        selectHTML,
      ])
      .draw(false);
  });

  // Reinitialize dropdown filter after data update
  reinitializeAllStudentCourseFilter();
}

function reinitializeAllStudentCourseFilter() {
  var table = allStudentTable;

  // Clear the existing dropdown in the header
  $("#all-student-id thead tr:eq(0) th:eq(4) select").remove();

  // Create a new dropdown filter
  var select = $(
    '<select class="form-select input-sm"><option value="">Course</option></select>',
  )
    .appendTo($("#all-student-id thead tr:eq(0) th:eq(4)").empty())
    .on("change", function () {
      var selectedCourse = $(this).val();

      // Custom filtering function
      $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (selectedCourse === "") return true; // Show all if "All Courses" selected

        var row = allStudentTable.row(dataIndex).node();
        var selectedOption = $(row)
          .find("td:eq(4) select option:selected")
          .text()
          .trim();
        return selectedOption === selectedCourse;
      });

      allStudentTable.draw();
      $.fn.dataTable.ext.search.pop(); // Remove filter after applying
    });

  // Extract course names from the select elements in the table body
  var courses = [];
  $("#all-student-id tbody tr").each(function () {
    var courseText = $(this)
      .find("td:eq(4) select option:selected")
      .text()
      .trim();
    if (courseText && !courses.includes(courseText)) {
      courses.push(courseText);
    }
  });

  // Add sorted options
  courses.sort().forEach(function (course) {
    select.append('<option value="' + course + '">' + course + "</option>");
  });
}

function updateNonSV(data) {
  let table = $("#non-sv-table").DataTable();
  table.clear().draw();

  if (!data || data.length === 0) {
    console.log("No data received");
    return;
  }

  // Append new rows
  data.forEach((student) => {
    // Fix department handling - use the department object
    const departmentName = department[student.department_id];

    // Add to DataTables
    table.row
      .add([
        student.name,
        student.matric,
        student.phone,
        student.email,
        departmentName,
      ])
      .draw(false);
  });

  // Reinitialize the course filter after updating data
  reinitializeNonSVCourseFilter();
}

// Add new function to reinitialize non-sv course filter
function reinitializeNonSVCourseFilter() {
  var table = nonSvTable;

  // Clear the existing dropdown and reinitialize
  $("#non-sv-table thead tr:eq(0) th:eq(4) select").remove();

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

$("#new-btn").click(function () {
  $("#myModal").modal("show");
});

$(".cancel-btn").click(function () {
  $("#myModal").modal("hide");
});

$("#single-stu").click(function () {
  $(".form-single").show();
  $(".form-multi").hide();
});

$("#multi-stu").click(() => {
  $(".form-single").hide();
  $(".form-multi").show();
});

$("#batch-btn").click(() => {
  $("#batchModel").modal("show");
});
