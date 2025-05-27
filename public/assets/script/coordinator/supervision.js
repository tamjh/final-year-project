$(document).ready(function () {
  let table;
  let filteredData = []; // Store the current filtered data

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
          filteredData = response.data; // Store all data initially
          let flattenedData = response.data.flatMap((supervisor) =>
            supervisor.students.length
              ? supervisor.students.map((student) => ({
                  sv_id: supervisor.sv_id,
                  sv_name: supervisor.sv_name,
                  qt_used: supervisor.qt_used,
                  qt_total: supervisor.qt_total,
                  department: supervisor.department || "",
                  stu_name: student.stu_name,
                  stu_matric: student.stu_matric.toUpperCase(),
                  // Add a hidden group identifier for merging cells
                  groupId: supervisor.sv_id,
                }))
              : [
                  {
                    sv_id: supervisor.sv_id,
                    sv_name: supervisor.sv_name,
                    qt_used: supervisor.qt_used,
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
              pageLength: 50, // Show more rows per page to avoid pagination issues
              columnDefs: [
                { orderable: false, targets: [1, 2, 3, 4] },
                { visible: false, targets: [] }, // No hidden columns
              ],
              columns: [
                { data: "sv_name", title: "Supervisor Name" },
                {
                  data: null,
                  title: "Number of student",
                  render: function (data, type, row) {
                    return type === "display"
                      ? `${row.qt_used ?? 0} / <input type="number" class="qt-total-input" data-id="${row.sv_id}" value="${row.qt_total ?? 0}" />`
                      : `${row.qt_used ?? 0} / ${row.qt_total ?? 0}`;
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
                    '<select class="form-select input-sm department-filter"><option value="">Department</option></select>',
                  )
                    .appendTo($(column.header()).empty())
                    .on("change", function () {
                      var val = $.fn.dataTable.util.escapeRegex($(this).val());
                      column
                        .search(val ? "^" + val + "$" : "", true, false)
                        .draw();

                      // Update the PDF report content based on the department filter
                      updateReportContent(val);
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

          // Initially populate the report content with all data
          updateReportContent("");
        } else {
          $("#sv-table tbody").html(
            "<tr><td colspan='5' class='text-center'>No available data</td></tr>",
          );
          $("#report-pdf").html("<p>No supervisors found</p>");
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

  // Function to update the PDF report content based on department filter
  function updateReportContent(departmentFilter) {
    let filteredSupervisors = departmentFilter
      ? filteredData.filter((sv) => sv.department === departmentFilter)
      : filteredData;

    // Sort supervisors by name for consistent ordering
    filteredSupervisors.sort((a, b) => a.sv_name.localeCompare(b.sv_name));

    let htmlContent = filteredSupervisors
      .map(
        (sv) => `
        <div style="margin-bottom: 25px; page-break-inside: avoid;">
            <h3 style="margin-bottom: 8px; color: #222;">${sv.sv_name}</h3>
            <p style="margin-bottom: 8px; color: #666; font-size: 12px;">Department: ${sv.department}</p>
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
                <thead>
                    <tr style="background-color: #f2f2f2;">
                        <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">Student Name</th>
                        <th style="border: 1px solid #ccc; padding: 8px; text-align: left;">Matric Number</th>
                    </tr>
                </thead>
                <tbody>
                    ${
                      sv.students?.length
                        ? sv.students
                            .map(
                              (student) => `
                        <tr>
                            <td style="border: 1px solid #ccc; padding: 8px;">${student.stu_name}</td>
                            <td style="border: 1px solid #ccc; padding: 8px;">${student.stu_matric}</td>
                        </tr>
                    `,
                            )
                            .join("")
                        : `
                        <tr>
                            <td colspan="2" style="border: 1px solid #ccc; padding: 8px; font-style: italic; color: #777;">No students assigned</td>
                        </tr>
                    `
                    }
                </tbody>
            </table>
        </div>
    `,
      )
      .join("");

    $("#report-pdf").html(`
        <div style="font-family: Arial, sans-serif; font-size: 14px; color: #333; padding: 20px;">
            <h2 style="text-align: center; border-bottom: 2px solid #333; padding-bottom: 8px; margin-bottom: 20px;">
                Supervisor-Student Report${departmentFilter ? ` (${departmentFilter})` : ""}
            </h2>
            ${htmlContent || '<p style="color: #777; font-style: italic; text-align: center;">No supervisors found.</p>'}
        </div>
    `);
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
    const qtUsed = rowData.qt_used ?? 0;
    const oldQuota = rowData.qt_total ?? 0;

    function isValidQuotaChange(qtUsed, newTotal, oldTotal) {
      if (newTotal < 0) return false;
      return newTotal >= qtUsed;
    }

    if (!isValidQuotaChange(qtUsed, newQuota, oldQuota)) {
      const occupied = Math.max(0, oldQuota - qtUsed);
      $input.val(oldQuota);
      showAlert("Error", `Must more than ${oldQuota} quota found.`, "danger");
      return;
    }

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
          if (isValidQuotaChange(qtUsed, newQuota, oldQuota)) {
            rowData.qt_total = newQuota;
            table.row(row).data(rowData).draw(false);
            mergeVisibleCellsByGroup();

            // Also update the data in filteredData to keep it in sync
            for (let i = 0; i < filteredData.length; i++) {
              if (filteredData[i].sv_id === supervisorId) {
                filteredData[i].qt_total = newQuota;
                break;
              }
            }

            // Update the PDF report content to reflect the change
            const departmentFilter = $(".department-filter").val();
            updateReportContent(departmentFilter);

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
});

function downloadStart() {
  // Save current scroll position
  const currentScrollY = window.scrollY;

  // Temporarily scroll to top to avoid capturing scroll offset
  window.scrollTo(0, 0);

  const hiddenContent = document.getElementById("report-pdf");
  const clone = hiddenContent.cloneNode(true);

  // Create a temporary container to hold the clone
  const tempContainer = document.createElement("div");
  tempContainer.style.position = "fixed";
  tempContainer.style.top = "0";
  tempContainer.style.left = "0";
  tempContainer.style.width = "210mm"; // A4 width
  tempContainer.style.minHeight = "297mm"; // A4 height
  tempContainer.style.backgroundColor = "white";
  tempContainer.style.zIndex = "-9999";
  tempContainer.style.overflow = "visible";
  tempContainer.style.padding = "20px";
  tempContainer.style.boxSizing = "border-box";

  // Style the clone for better PDF rendering
  clone.style.display = "block";
  clone.style.width = "100%";
  clone.style.height = "auto";
  clone.style.margin = "0";
  clone.style.padding = "0";
  clone.style.position = "relative";
  clone.style.backgroundColor = "white";
  clone.style.overflow = "visible";

  tempContainer.appendChild(clone);
  document.body.appendChild(tempContainer);

  const departmentFilter = $(".department-filter").val();

  // Wait a moment for the DOM to update
  setTimeout(() => {
    html2pdf()
      .set({
        margin: [0.5, 0.5, 0.5, 0.5],
        filename: departmentFilter
          ? `supervision_report_${departmentFilter}.pdf`
          : "supervision_report.pdf",
        image: { type: "jpeg", quality: 0.95 },
        html2canvas: {
          scale: 1.5, // Reduced scale for better performance
          useCORS: true,
          allowTaint: true,
          scrollX: 0,
          scrollY: 0,
          x: 0,
          y: 0,
          width: tempContainer.offsetWidth,
          height: tempContainer.scrollHeight,
          windowWidth: tempContainer.offsetWidth,
          windowHeight: tempContainer.scrollHeight,
        },
        jsPDF: {
          unit: "in",
          format: "a4",
          orientation: "portrait",
          compress: true,
        },
        pagebreak: {
          mode: ["avoid-all", "css", "legacy"],
          before: ".supervisor-section",
          after: ".supervisor-section",
          avoid: ["tr", "table"],
        },
      })
      .from(tempContainer)
      .save()
      .then(() => {
        document.body.removeChild(tempContainer);
        // Restore original scroll position
        window.scrollTo(0, currentScrollY);
      })
      .catch((error) => {
        console.error("PDF generation error:", error);
        document.body.removeChild(tempContainer);
        // Restore original scroll position
        window.scrollTo(0, currentScrollY);
        alert("Error generating PDF. Please try again.");
      });
  }, 100);
}
