// Initialize DataTable for the first table
let nonSvTable = new DataTable("#non-sv-table", {
  select: true, // Enables row selection
});

// Initialize DataTable for the second table
let allStudentTable = new DataTable("#all-student-id", {
  paging: true, // Enables pagination
  searching: true, // Enables search
});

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

$("#download_non").click(function(){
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
