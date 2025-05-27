let nonSvTable, allStudentTable;
nonSvTable = new DataTable("#non-sv-table", {
  select: true,
  initComplete: function (settings, json) {
    // Improved department filter initialization for non-supervisor table
    setTimeout(function () {
      initializeDepartmentFilter(nonSvTable, 4, "department-filter");
    }, 100); // Short delay to ensure data is loaded
  },
  columnDefs: [{ targets: [4], orderable: false }],
});

allStudentTable = $("#all-student-id").DataTable({
  paging: true,
  searching: true,
  initComplete: function (settings, json) {
    // Improved department filter initialization for all students table
    setTimeout(function () {
      initializeDepartmentFilter(allStudentTable, 4, "department-filter2");
    }, 100); // Short delay to ensure data is loaded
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
  var customRow = $("<tr>")
    .append(
      $("<td>")
        .attr("colspan", 5)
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

  $("#non-sv-table td:nth-child(3)").each(function (index) {
    $(this).text(originalPhones[index]);
    $(this).removeAttr("data-t");
  });
  customRow.remove();
});

$("#download_all_pdf").click(() => {});
// Fetch batch ID from selection dropdown
let batch_id = $("select[name='selection_batch']").val();

// Event Listener for batch selection change
$("select[name='selection_batch']").on("change", function () {
  batch_id = $(this).val();
  sendAJAX(batch_id);
});

// $("select[name='non_stu_selection_batch']").on("change", function () {
//   batch_id = $(this).val();
//   const url = "updateNonSVUndergraduateList";
//   const data = {
//     batch_id: batch_id,
//   };
//   requesting(
//     url,
//     "post",
//     data,
//     (response) => {
//       updateNonSV(response.data);
//     },
//     (response) => {
//       console.log(response);
//     },
//     (xhr) => console.log("Error:", xhr.responseText),
//   );
// });

$("#arrow-down").on("click", function () {
  let arrow = $("#arrow-down");
  let content = $("#non-sv-student-table");
  let downloadBtn = $("#download_non");
  let downloadpdf = $("#download_non_pdf");
  if (arrow.text() === "Student with no supervisor ▲") {
    // ▼ (Down Arrow)
    arrow.text("Student with no supervisor ▼"); // ▲ (Up Arrow)
    content.slideToggle();
    downloadBtn.toggle();
    downloadpdf.toggle();
    $(".header-for-non-sv").css({ "border-bottom": "1px grey solid" });
  } else {
    arrow.text("Student with no supervisor ▲");
    content.slideToggle();
    downloadBtn.toggle();
    downloadpdf.toggle();

    $(".header-for-non-sv").css({ "border-bottom": "0px" });
  }
});

$("#all-arrow-down").on("click", function () {
  console.log("All Student arrow clicked"); // Debug line
  let arrow = $("#all-arrow-down");
  let content = $("#all-student-table");
  let downloadBtn = $("#download_all");
  let downloadPDF = $("#download_all_pdf");
  console.log("Current button display:", downloadBtn.css("display")); // Debug line

  if (arrow.text() === "All Student ▲") {
    arrow.text("All Student ▼");
    content.slideToggle();
    downloadBtn.toggle();
    downloadPDF.toggle();
    $("#all-student-show").css({ "border-bottom": "1px grey solid" });
  } else {
    arrow.text("All Student ▲");
    content.slideToggle();
    downloadBtn.toggle();
    downloadPDF.toggle();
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
        structurePDF(response.data);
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
    // const options = Object.keys(department)
    //   .map(
    //     (dep_id) =>
    //       `<option value="${dep_id}" ${Number(dep_id) === Number(student.department_id) ? "selected" : ""}>
    //       ${department[dep_id]}
    //   </option>`,
    //   )
    //   .join("");
    //
    // // Generate select component
    // const selectHTML = `
    //   <select name="dep_id" class="form-select" onchange="updateDepartment(this, ${student.stu_id}, ${student.department_id})">
    //     ${options}
    //   </select>`;

    table.row
      .add([
        student.name,
        student.matric,
        student.phone,
        student.email,
        // selectHTML
        student.department_id,
      ])
      .draw(false);
  });

  // Reinitialize dropdown filter after data update
  reinitializeAllStudentCourseFilter();
}

const structurePDF = (data) => {
  console.log(data);
  const pdf = $(".all-student-pdf-section #all-report-pdf");

  // Clear existing content
  pdf.empty();

  // Create a new <ol> element
  const ol = $("<ol></ol>");

  if (data.length > 0) {
    data.forEach((student) => {
      ol.append(`
        <li>
          ${student.name} (${student.matric})
          <span class="email-address-span">${student.email}</span>
        </li>
      `);
    });
  } else {
    ol.append("<li>No student data available</li>");
  }

  // Append the <ol> to the PDF container
  pdf.append(ol);
};
function reinitializeAllStudentCourseFilter() {
  initializeDepartmentFilter(allStudentTable, 4, "department-filter2");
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
  initializeDepartmentFilter(nonSvTable, 4, "department-filter2");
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

// Fixed PDF download functions
const non_downloadPDF = () => {
  try {
    // Get DataTable instance properly
    const table = $("#non-sv-table").DataTable();

    if (!table) {
      console.error("Non-SV DataTable not found");
      alert("Table not initialized. Please refresh the page.");
      return;
    }

    // Get filtered data
    const filteredData = table.rows({ search: "applied" }).data().toArray();
    console.log("Non-SV Filtered data:", filteredData); // Debug log

    // Create PDF container
    const pdfContainer = document.createElement("div");
    pdfContainer.style.cssText = `
      display: block;
      padding: 20px;
      width: 100%;
      margin: 0;
      background: white;
      font-family: Arial, sans-serif;
      font-size: 14px;
      color: #333;
    `;

    // Get department filter value - check multiple possible selectors
    let departmentFilter = "";
    const filterSelectors = [
      ".department-filter",
      ".department-filter2",
      "select[class*='department-filter']",
    ];

    for (const selector of filterSelectors) {
      const filterElement = $(selector);
      if (filterElement.length && filterElement.val()) {
        departmentFilter = filterElement.val();
        break;
      }
    }

    const title = departmentFilter
      ? `Student with no supervisor - ${departmentFilter} Department`
      : "Student with no supervisor";

    // Build table rows
    let tableRows = "";
    if (filteredData && filteredData.length > 0) {
      filteredData.forEach((student, index) => {
        // Ensure student data exists and has required fields
        const name = student[0] || "N/A";
        const matric = student[1] || "N/A";
        const email = student[3] || "N/A";

        tableRows += `
          <tr>
            <td style="border: 1px solid #ddd; padding: 8px;">${index + 1}</td>
            <td style="border: 1px solid #ddd; padding: 8px;">${name}</td>
            <td style="border: 1px solid #ddd; padding: 8px;">${matric}</td>
            <td style="border: 1px solid #ddd; padding: 8px;">${email}</td>
          </tr>
        `;
      });
    } else {
      tableRows =
        '<tr><td colspan="4" style="text-align: center; color: #999; padding: 20px;">No student data available</td></tr>';
    }

    // Set PDF content
    pdfContainer.innerHTML = `
      <h2 style="text-align: center; border-bottom: 2px solid #333; padding-bottom: 6px; margin-bottom: 20px;">
        ${title}
      </h2>
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background-color: #f9f9f9;">
            <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">#</th>
            <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Name</th>
            <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Matric Number</th>
            <th style="border: 1px solid #ddd; padding: 8px; text-align: left;">Email</th>
          </tr>
        </thead>
        <tbody>
          ${tableRows}
        </tbody>
      </table>
    `;

    // Add to DOM temporarily
    document.body.appendChild(pdfContainer);

    // Generate PDF
    const opt = {
      margin: 0.5,
      filename: `Student_with_no_supervisor${departmentFilter ? "_" + departmentFilter.replace(/[^a-zA-Z0-9]/g, "_") : ""}.pdf`,
      image: { type: "jpeg", quality: 0.98 },
      html2canvas: {
        scale: 2,
        useCORS: true,
        scrollX: 0,
        scrollY: 0,
      },
      jsPDF: { unit: "in", format: "a4", orientation: "portrait" },
    };

    html2pdf()
      .set(opt)
      .from(pdfContainer)
      .save()
      .then(() => {
        console.log("PDF generated successfully");
        document.body.removeChild(pdfContainer);
      })
      .catch((error) => {
        console.error("PDF generation failed:", error);
        if (document.body.contains(pdfContainer)) {
          document.body.removeChild(pdfContainer);
        }
        alert("Failed to generate PDF. Please try again.");
      });
  } catch (error) {
    console.error("Error in non_downloadPDF:", error);
    alert("An error occurred while generating the PDF.");
  }
};

// Fixed PDF download functions

const all_downloadPDF = () => {
  try {
    // Get DataTable instance properly
    const table = $("#all-student-id").DataTable();

    if (!table) {
      console.error("All Students DataTable not found");
      alert("Table not initialized. Please refresh the page.");
      return;
    }

    // Get filtered data
    const filteredData = table.rows({ search: "applied" }).data().toArray();
    console.log("All Students Filtered data:", filteredData); // Debug log

    // Create PDF container
    const pdfContainer = document.createElement("div");
    pdfContainer.style.cssText = `
      display: block;
      padding: 20px;
      width: 100%;
      margin: 0;
      background: white;
      font-family: Arial, sans-serif;
      font-size: 14px;
      color: #333;
    `;

    // Get department filter value
    let departmentFilter = "";
    const filterSelectors = [
      ".department-filter2",
      ".department-filter",
      "select[class*='department-filter']",
    ];

    for (const selector of filterSelectors) {
      const filterElement = $(selector);
      if (filterElement.length && filterElement.val()) {
        departmentFilter = filterElement.val();
        break;
      }
    }

    const title = departmentFilter
      ? `All Students - ${departmentFilter} Department`
      : "All Students";

    // Build table rows
    let tableRows = "";
    if (filteredData && filteredData.length > 0) {
      filteredData.forEach((student, index) => {
        const name = student[0] || "N/A";
        const matric = student[1] || "N/A";
        const email = student[3] || "N/A";

        tableRows += `
          <tr>
            <td style="border: 1px solid #ccc; padding: 8px;">${index + 1}</td>
            <td style="border: 1px solid #ccc; padding: 8px;">${name}</td>
            <td style="border: 1px solid #ccc; padding: 8px;">${matric}</td>
            <td style="border: 1px solid #ccc; padding: 8px;">${email}</td>
          </tr>
        `;
      });
    } else {
      tableRows =
        '<tr><td colspan="4" style="text-align: center; color: #888; padding: 20px;">No student data available</td></tr>';
    }

    // Set PDF content
    pdfContainer.innerHTML = `
      <h2 style="text-align: center; border-bottom: 2px solid #333; padding-bottom: 5px; margin-bottom: 20px;">
        ${title}
      </h2>
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">#</th>
            <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">Name</th>
            <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">Matric No</th>
            <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">Email</th>
          </tr>
        </thead>
        <tbody>
          ${tableRows}
        </tbody>
      </table>
    `;

    // Add to DOM temporarily
    document.body.appendChild(pdfContainer);

    // Generate PDF
    const opt = {
      margin: 0.5,
      filename: `All_Students${departmentFilter ? "_" + departmentFilter.replace(/[^a-zA-Z0-9]/g, "_") : ""}.pdf`,
      image: { type: "jpeg", quality: 0.98 },
      html2canvas: {
        scale: 2,
        useCORS: true,
        scrollX: 0,
        scrollY: 0,
      },
      jsPDF: { unit: "in", format: "a4", orientation: "portrait" },
    };

    html2pdf()
      .set(opt)
      .from(pdfContainer)
      .save()
      .then(() => {
        console.log("PDF generated successfully");
        document.body.removeChild(pdfContainer);
      })
      .catch((error) => {
        console.error("PDF generation failed:", error);
        if (document.body.contains(pdfContainer)) {
          document.body.removeChild(pdfContainer);
        }
        alert("Failed to generate PDF. Please try again.");
      });
  } catch (error) {
    console.error("Error in all_downloadPDF:", error);
    alert("An error occurred while generating the PDF.");
  }
};

function initializeDepartmentFilter(table, columnIndex, cssClass) {
  var column = table.column(columnIndex);
  var header = $(column.header());

  // Clear any existing dropdown
  header.empty();

  // Create new dropdown with consistent styling
  var select = $(
    `<select class="form-select input-sm ${cssClass}"><option value="">Course</option></select>`,
  )
    .appendTo(header)
    .on("change", function () {
      var val = $.fn.dataTable.util.escapeRegex($(this).val());
      column.search(val ? "^" + val + "$" : "", true, false).draw();
    });

  // Get all unique departments from data or use predefined list if data is incomplete
  var departmentNames = [];

  // First try to get values from the data
  column.data().each(function (value) {
    // Handle both ID and text format
    let deptName = value;

    // If value is a department ID, convert to name
    if (!isNaN(value) && department[value]) {
      deptName = department[value];
    }

    // If we have HTML content (like a select), extract the text
    if (deptName && deptName.includes && deptName.includes("<select")) {
      // Extract selected option text using regex
      const match = /<option[^>]*selected[^>]*>(.*?)<\/option>/i.exec(deptName);
      if (match && match[1]) {
        deptName = match[1].trim();
      }
    }

    if (deptName && !departmentNames.includes(deptName)) {
      departmentNames.push(deptName);
    }
  });

  // If we couldn't get departments from data, use our predefined list
  // if (departmentNames.length === 0) {
  //   departmentNames = Object.values(department);
  // }

  // Add sorted options to select dropdown
  departmentNames.sort().forEach(function (deptName) {
    select.append(`<option value="${deptName}">${deptName}</option>`);
  });

  // Ensure dropdown is visible and styled correctly
  select.css({
    width: "100%",
    display: "block",
    "margin-top": "5px",
  });
}
