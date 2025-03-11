$(document).ready(function () {
  $(document).ready(function () {
    let table = $("#sv-table").DataTable({
      paging: true,
      searching: true,
      ordering: false,
      data: [],
      columns: [
        { data: "sv_name", title: "Supervisor Name" },
        { data: "quota", title: "Quota" },
        { data: "department", title: "Department" },
        { data: "stu_name", title: "Student Name" },
        { data: "stu_matric", title: "No. Matric" },
      ],
      drawCallback: function (settings) {
        mergeCells();
      },
    });

    function loadSupervisors(batch_id) {
      $.ajax({
        url: "/coordinator/updateSupervision",
        type: "POST",
        contentType: "application/json",
        data: JSON.stringify({ batch_id: batch_id }),
        headers: {
          "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
        },
        success: function (response, textStatus, jqXHR) {
          $("meta[name='csrf-token']").attr(
            "content",
            jqXHR.getResponseHeader("X-CSRF-TOKEN"),
          );

          if (response && response.data) {
            let supervisors = response.data;
            let flattenedData = [];

            if (supervisors.length === 0) {
              $("#sv-table tbody").html(
                "<tr><td colspan='5' class='text-center'>No available data</td></tr>",
              );
            } else {
              supervisors.forEach((supervisor) => {
                if (supervisor.students.length > 0) {
                  supervisor.students.forEach((student) => {
                    flattenedData.push({
                      sv_name: supervisor.sv_name,
                      quota: `${supervisor.qt_leave} / ${supervisor.qt_total}`,
                      department: supervisor.department,
                      stu_name: student.stu_name,
                      stu_matric: student.stu_matric,
                    });
                  });
                } else {
                  flattenedData.push({
                    sv_name: supervisor.sv_name,
                    quota: `${supervisor.qt_leave} / ${supervisor.qt_total}`,
                    department: supervisor.department,
                    stu_name: "No students assigned",
                    stu_matric: "",
                  });
                }
              });

              table.clear().rows.add(flattenedData).draw();
            }
          } else {
            $("#sv-table tbody").html(
              "<tr><td colspan='5' class='text-center'>No available data</td></tr>",
            );
          }
        },
        error: function (xhr, status, error) {
          console.log("Error:", xhr.responseText);
          $("#sv-table tbody").html(
            "<tr><td colspan='5' class='text-center text-danger'>Failed to load data</td></tr>",
          );
        },
      });
    }

    $('select[name="selection_batch"]').on("change", function () {
      let batch_id = $(this).val();
      loadSupervisors(batch_id);
    });

    // Load initial data
    loadSupervisors($('select[name="selection_batch"]').val());
  });
});
function mergeCells() {
  let prev_sv_name = null;
  let prev_quota = null;
  let prev_department = null;
  let rowspan = 1;

  $("#sv-table tbody tr").each(function (index) {
    let currentRow = $(this);
    let sv_name = currentRow.find("td:eq(0)").text();
    let quota = currentRow.find("td:eq(1)").text();
    let department = currentRow.find("td:eq(2)").text();

    if (
      sv_name === prev_sv_name &&
      quota === prev_quota &&
      department === prev_department
    ) {
      rowspan++;
      currentRow.find("td:eq(0), td:eq(1), td:eq(2)").hide();
      $("#sv-table tbody tr")
        .eq(index - rowspan + 1)
        .find("td:eq(0), td:eq(1), td:eq(2)")
        .attr("rowspan", rowspan);
    } else {
      rowspan = 1;
    }

    prev_sv_name = sv_name;
    prev_quota = quota;
    prev_department = department;
  });
}
