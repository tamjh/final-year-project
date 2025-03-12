$(document).ready(function () {
  let table;

  function loadSupervisors(batch_id) {
    $.ajax({
      url: "/coordinator/updateSupervision",
      type: "POST",
      contentType: "application/json",
      data: JSON.stringify({ batch_id }),
      headers: {
        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
      },
      success: function (response, textStatus, jqXHR) {
        $("meta[name='csrf-token']").attr(
          "content",
          jqXHR.getResponseHeader("X-CSRF-TOKEN"),
        );

        if (response?.data?.length) {
          let flattenedData = response.data.flatMap((supervisor) =>
            supervisor.students.length
              ? supervisor.students.map((student) => ({
                  sv_id: supervisor.sv_id,
                  sv_name: supervisor.sv_name,
                  qt_leave: supervisor.qt_leave,
                  qt_total: supervisor.qt_total,
                  department: supervisor.department || "", // Ensure department exists
                  stu_name: student.stu_name,
                  stu_matric: student.stu_matric,
                }))
              : [
                  {
                    sv_id: supervisor.sv_id,
                    sv_name: supervisor.sv_name,
                    qt_leave: supervisor.qt_leave,
                    qt_total: supervisor.qt_total,
                    department: supervisor.department || "", // Ensure department exists
                    stu_name: "No students assigned",
                    stu_matric: "",
                  },
                ],
          );

          // Initialize or reinitialize the DataTable
          if (!table) {
            table = $("#sv-table").DataTable({
              paging: true,
              searching: true,
              ordering: false,
              data: flattenedData,
              columns: [
                { data: "sv_name", title: "Supervisor Name" },
                {
                  data: null,
                  title: "Quota",
                  render: function (data, type, row) {
                    return type === "display"
                      ? `${row.qt_leave ?? 0} / <input type="number" class="qt-total-input" data-id="${row.sv_id}" value="${row.qt_total ?? 0}" />`
                      : `${row.qt_leave ?? 0} / ${row.qt_total ?? 0}`;
                  },
                },
                { data: "department", title: "Department" },
                { data: "stu_name", title: "Student Name" },
                { data: "stu_matric", title: "No. Matric" },
              ],
              drawCallback: function (settings) {
                // Merge cells after the table is drawn
                mergeCells();
              },
            });
          } else {
            table.clear().rows.add(flattenedData).draw();
          }
        } else {
          $("#sv-table tbody").html(
            "<tr><td colspan='5' class='text-center'>No available data</td></tr>",
          );
        }
      },
      error: function (xhr) {
        console.error("Error:", xhr.responseText);
        $("#sv-table tbody").html(
          "<tr><td colspan='5' class='text-center text-danger'>Failed to load data</td></tr>",
        );
      },
    });
  }

  $('select[name="selection_batch"]').on("change", function () {
    loadSupervisors($(this).val());
  });

  // Load initial data
  loadSupervisors($('select[name="selection_batch"]').val());

  function mergeCells() {
    let prev_sv_name = null;
    let prev_quota = null;
    let prev_department = null;
    let rowspan = 1;

    $("#sv-table tbody tr").each(function (index, row) {
      let $row = $(row);
      let sv_name = $row.find("td:eq(0)").text().trim();
      let quota = $row.find("td:eq(1)").text().trim();
      let department = $row.find("td:eq(2)").text().trim();

      if (
        sv_name === prev_sv_name &&
        quota === prev_quota &&
        department === prev_department
      ) {
        // Hide the current row’s first three columns
        $row.find("td:eq(0), td:eq(1), td:eq(2)").hide();
        rowspan++;

        // Apply rowspan to the first matching row
        $("#sv-table tbody tr")
          .eq(index - rowspan + 1)
          .find("td:eq(0), td:eq(1), td:eq(2)")
          .attr("rowspan", rowspan);
      } else {
        rowspan = 1; // Reset count when a new supervisor appears
      }

      prev_sv_name = sv_name;
      prev_quota = quota;
      prev_department = department;
    });
  }

  $(document).on("change", ".qt-total-input", function (e) {
    let supervisorId = $(this).data("id");
    let newQuota = Number($(this).val());
    let batch_id = Number($('select[name="selection_batch"]').val());

    let row = $(this).closest("tr");
    let rowData = $("#sv-table").DataTable().row(row).data(); // Get row data from DataTable
    let qtLeave = rowData.qt_leave ?? 0; // Extract qt_leave from DataTable

    console.log("qtLeave:", qtLeave, "newQuota:", newQuota);
    let valid = inputChecking(qtLeave, newQuota);
    if (valid) {
      $.ajax({
        url: "/coordinator/updateSupervisorQuota",
        method: "POST",
        contentType: "application/json",
        headers: {
          "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
        },
        data: JSON.stringify({
          sv_id: supervisorId,
          batch_id: batch_id,
          newQuota: newQuota,
        }),
        success: function (response, textStatus, jqXHR) {
          $("meta[name='csrf-token']").attr(
            "content",
            jqXHR.getResponseHeader("X-CSRF-TOKEN"),
          );
          if (response.code === 200) {
            $.alert("Update successfully!         ", {
              autoClose: true,
              withTime: true,
              type: "success",
              icon: false,
            });
          } else {
            $.alert("Update Failed!         ", {
              autoClose: true,
              withTime: true,
              type: "danger",
              icon: false,
            });
          }
        },
        error: function (xhr) {
          $.alert("Update Failed!         ", {
            autoClose: true,
            withTime: true,
            type: "danger",
            icon: false,
          });
        },
      });
    } else {
      $.alert("Invalid Number!         ", {
        autoClose: true,
        withTime: true,
        type: "danger",
        icon: false,
      });
    }
  });

  function inputChecking(leave, total) {
    return !(total < 0 || total - leave < 1);
  }
});
