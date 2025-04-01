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
                  department: supervisor.department || "",
                  stu_name: student.stu_name,
                  stu_matric: student.stu_matric,
                  // Add a hidden group identifier for merging cells
                  groupId: supervisor.sv_id,
                }))
              : [
                  {
                    sv_id: supervisor.sv_id,
                    sv_name: supervisor.sv_name,
                    qt_leave: supervisor.qt_leave,
                    qt_total: supervisor.qt_total,
                    department: supervisor.department || "",
                    stu_name: "No students assigned",
                    stu_matric: "",
                    // Add a hidden group identifier for merging cells
                    groupId: supervisor.sv_id,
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
              columnDefs: [
                { orderable: false, targets: [1, 2, 3, 4] },
                { visible: false, targets: [] }, // No hidden columns
              ],
              columns: [
                { data: "sv_name", title: "Supervisor Name" },
                {
                  data: null,
                  title: "Available Quota",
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
                // Add a delay to ensure DOM is fully rendered
                setTimeout(function () {
                  mergeVisibleCellsByGroup();
                }, 100);
              },
              initComplete: function (settings, json) {
                var api = this.api();
                // Add dropdown filter to Department column
                api.columns(2).every(function () {
                  var column = this;
                  var select = $(
                    '<select class="form-select input-sm"><option value="">Department</option></select>',
                  )
                    .appendTo($(column.header()).empty())
                    .on("change", function () {
                      var val = $.fn.dataTable.util.escapeRegex($(this).val());
                      column
                        .search(val ? "^" + val + "$" : "", true, false)
                        .draw();
                    });

                  column
                    .data()
                    .unique()
                    .sort()
                    .each(function (d) {
                      select.append(
                        '<option value="' + d + '">' + d + "</option>",
                      );
                    });
                });
              },
            });

            // Also attach event handlers after initialization
            table.on("order.dt search.dt page.dt", function () {
              setTimeout(function () {
                mergeVisibleCellsByGroup();
              }, 100);
            });
          } else {
            table.clear().rows.add(flattenedData).draw();
            // Ensure merge happens after redraw as well
            setTimeout(function () {
              mergeVisibleCellsByGroup();
            }, 100);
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

  // This function merges cells by groupId, accounting for current visible order
  function mergeVisibleCellsByGroup() {
    if (!table) return;

    // First, reset ALL cells by removing rowspan and showing all
    $("#sv-table tbody tr")
      .find("td:nth-child(1), td:nth-child(2), td:nth-child(3)")
      .show()
      .attr("rowspan", 1);

    // Group visible rows by supervisor ID
    const groups = {};

    // Process only currently visible rows
    table.rows({ page: "current" }).every(function (rowIdx) {
      const data = this.data();
      const groupId = data.groupId;
      const row = $(this.node()); // Get the actual DOM row

      if (!groups[groupId]) {
        groups[groupId] = {
          rows: [row],
          firstRow: row,
        };
      } else {
        groups[groupId].rows.push(row);
        // Hide cells that will be covered by rowspan
        row.find("td:nth-child(1), td:nth-child(2), td:nth-child(3)").hide();
      }
    });

    // Apply rowspan to the first row in each group
    for (const groupId in groups) {
      const group = groups[groupId];
      if (group.rows.length > 1) {
        group.firstRow
          .find("td:nth-child(1), td:nth-child(2), td:nth-child(3)")
          .attr("rowspan", group.rows.length);
      }
    }
  }

  $(document).on("change", ".qt-total-input", function (e) {
    const $input = $(this);
    const supervisorId = $input.data("id");
    const newQuota = Number($input.val());
    const batch_id = Number($('select[name="selection_batch"]').val());
    const row = $input.closest("tr");
    const rowData = table.row(row).data();
    const qtLeave = rowData.qt_leave ?? 0;
    const oldQuota = rowData.qt_total ?? 0;

    // 更健壮的验证函数
    function isValidQuotaChange(leave, newTotal, oldTotal) {
      // 基础验证
      if (newTotal < 0 || leave < 0) return false;

      // 计算实际已占用位置（确保不为负）
      const occupied = Math.max(0, oldTotal - leave);

      // 必须满足两个条件：
      // 1. 新总数 ≥ 已占用位置
      // 2. 剩余位置 ≤ 新总数
      return newTotal >= occupied;
    }

    if (!isValidQuotaChange(qtLeave, newQuota, oldQuota)) {
      const occupied = Math.max(0, oldQuota - qtLeave);
      $input.val(oldQuota); // 立即恢复旧值
      showAlert(
        "Error",
        `Invalid quota: 
             - Must keep at least ${occupied} positions (currently occupied)
             - Leave count (${qtLeave}) cannot exceed new total`,
        "danger",
      );
      return;
    }

    // AJAX请求保持不变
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
          // 更新数据前再次验证（防止并发修改）
          if (isValidQuotaChange(qtLeave, newQuota, oldQuota)) {
            rowData.qt_total = newQuota;
            table.row(row).data(rowData).draw(false);
            mergeVisibleCellsByGroup();
            showAlert("Success", "Quota updated successfully!", "success");
          } else {
            $input.val(oldQuota);
            showAlert(
              "Error",
              "Data conflict detected. Please refresh.",
              "danger",
            );
          }
        } else {
          $input.val(oldQuota);
          showAlert("Error", response.message || "Update failed", "danger");
        }
      },
      error: function (xhr) {
        $input.val(oldQuota);
        showAlert(
          "Error",
          xhr.responseJSON?.message || "Request failed",
          "danger",
        );
      },
    });
  });
  function showAlert(title, message, type) {
    $.alert(`${message}         `, {
      autoClose: true,
      withTime: true,
      type: type,
      icon: false,
    });
  }
});
