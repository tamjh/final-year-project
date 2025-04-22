const config = {
  tableId: "#req-table",
  apiUrls: {
    updateRequest: "/coordinator/updateRequestBatch",
    processRequest: "/coordinator/changeRequestStatus",
  },
  departments: {
    1: "BIS",
    2: "BIM",
    3: "BIW",
    4: "BIP",
    5: "BIT",
  },
  defaultFilters: {
    dep_id: 0,
    batch_id: initialBatchID,
  },
  tableColumns: {
    department: 0,
    studentName: 1,
    createDate: 2,
    proposalTitle: 3,
    status: 4,
    actions: 5,
  },
};
const RequestManager = (function () {
  // Private variables
  let reqTable;
  let filters = { ...config.defaultFilters };

  // Initialize the application
  function init() {
    console.log("Initializing Request Manager");
    initDataTable();
    setupEventHandlers();
  }

  // Initialize DataTable
  function initDataTable() {
    reqTable = $(config.tableId).DataTable({
      select: true,
      initComplete: initTableFilters,
      autoWidth: false,
      columnDefs: [
        {
          targets: config.tableColumns.proposalTitle,
          width: "25%",
          className: "propose-title-col",
        },
        {
          targets: [
            config.tableColumns.proposalTitle,
            config.tableColumns.status,
            config.tableColumns.actions,
          ],
          orderable: false,
        },
        {
          targets: [0, 1, 2, 4, 5],
          className: "text-center",
        },
      ],
      language: {
        emptyTable: "No requests available for the selected criteria",
      },
    });
  }

  // Initialize table filters
  function initTableFilters(settings, json) {
    const api = this.api();
    api.columns(config.tableColumns.status).every(function () {
      const column = this;
      const select = $(
        '<select class="form-select input-sm"><option value="">Status</option></select>',
      )
        .appendTo($(column.header()).empty())
        .on("change", function () {
          const val = $.fn.dataTable.util.escapeRegex($(this).val());
          column.search(val ? "^" + val + "$" : "", true, false).draw();
        });

      if (api.data().length) {
        column
          .data()
          .unique()
          .sort()
          .each(function (d) {
            select.append(`<option value="${d}">${d}</option>`);
          });
      }
    });
  }

  // Setup event handlers
  function setupEventHandlers() {
    // Course radio button change
    $("input[name='course']").on("change", function (e) {
      filters.dep_id = e.target.value;
      // console.log("Department filter changed to:", filters.dep_id);
      // console.log("Batch using: ", filters.batch_id);
      updateRequestTable();
    });

    // Batch select change
    $("select[name='batch_id']").on("change", function () {
      filters.batch_id = this.value;
      // console.log("Batch filter changed to:", filters.batch_id);
      updateRequestTable();
    });

    // Action buttons (delegated)
    $(config.tableId).on("click", ".submit-btn", handleActionButtonClick);
  }

  // Handle action buttons
  function handleActionButtonClick(e) {
    e.preventDefault();
    const $btn = $(this);
    const student_id = $btn.data("student-id");
    const action = $btn.data("action");
    const app_id = $btn.closest("td").data("appid");
    console.log(app_id);
    console.log(
      `Processing request for student ${student_id}, action: ${action}`,
    );

    requesting(
      config.apiUrls.processRequest,
      "post",
      {
        stu_id: student_id,
        action: action,
        batch_id: filters.batch_id,
        app_id: app_id,
      },
      (response) => {
        //draw table again, change the button and status ****
        if (response.data == "pending") {
          $(`#status-${app_id}`).text("pending");

          // Update the buttons
          $(`#button-${app_id}`).html(createActionButtons(student_id));
        }
        showAlert("Success", "Change Status Success", "success");
      },
      () => showAlert("Error", "Failed to process request", "error"),
      (xhr) =>
        showAlert("Error", `An error occurred: ${xhr.responseText}`, "error"),
    );
  }

  // Update the request table
  function updateRequestTable() {
    console.log("Updating request table with filters:", filters);

    requesting(
      config.apiUrls.updateRequest,
      "post",
      filters,
      handleRequestSuccess,
      handleEmptyResponse,
      handleRequestError,
    );
  }

  // Success handler
  function handleRequestSuccess(response) {
    console.log("Request successful, data received:", response.data);

    reqTable.clear();

    if (response.data?.length) {
      response.data.forEach((request) => {
        reqTable.row.add(createTableRow(request));
      });
      reqTable.draw();
    } else {
      handleEmptyResponse();
    }
  }

  // Create table row from request data
  function createTableRow(request) {
    return [
      getDepartmentName(request.dep_id),
      request.stu_name,
      request.app_create_at,
      request.pro_title || "No propose title",
      request.app_status,
      createActionButtons(request.stu_id),
    ];
  }

  // Create action buttons HTML
  function createActionButtons(studentId) {
    return `
      <button class="submit-btn btn btn-success" data-student-id="${studentId}" data-action="accept">
        Accept
      </button>
      <button class="submit-btn btn btn-danger" data-student-id="${studentId}" data-action="reject">
        Reject
      </button>
    `;
  }

  // Empty response handler
  function handleEmptyResponse() {
    reqTable.clear().draw();
    $(`${config.tableId} tbody`).html(
      '<tr><td colspan="6" class="text-center">No available data</td></tr>',
    );
  }

  // Error handler
  function handleRequestError() {
    reqTable.clear().draw();
    $(`${config.tableId} tbody`).html(
      '<tr><td colspan="6" class="text-center text-danger">Error loading data</td></tr>',
    );
  }

  // Get department name
  function getDepartmentName(depId) {
    return config.departments[depId] || "Unknown";
  }

  // Public API
  return {
    init: init,
    updateTable: updateRequestTable,
  };
})();

$(document).ready(() => RequestManager.init());
