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
    requestedTo: 2,
    createDate: 3,
    proposalTitle: 4,
    status: 5,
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
    // Load initial data
    updateRequestTable();
  }

  // Initialize DataTable
  function initDataTable() {
    reqTable = $(config.tableId).DataTable({
      select: true,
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
          ],
          orderable: false,
        },
        {
          targets: [0, 1, 3, 5],
          className: "text-center",
        },
      ],
      language: {
        emptyTable: "No requests available for the selected criteria",
      },
      initComplete: function () {
        // We'll add the dropdown filter after data is loaded
      },
    });
  }

  // Setup event handlers
  function setupEventHandlers() {
    // Course radio button change
    $("input[name='course']").on("change", function (e) {
      filters.dep_id = e.target.value;
      updateRequestTable();
    });

    // Batch select change
    $("select[name='batch_id']").on("change", function () {
      filters.batch_id = this.value;
      updateRequestTable();
    });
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

      updateStatusFilter();
    } else {
      handleEmptyResponse();
    }
  }

  // Add or update status filter dropdown
  function updateStatusFilter() {
    // Get the status column
    const statusColumn = reqTable.column(config.tableColumns.status);

    // Remove existing select if any
    const headerCell = $(statusColumn.header());
    const existingSelect = headerCell.find("select");
    if (existingSelect.length) {
      existingSelect.remove();
    }

    // Create new select element
    const select = $(
      '<select class="form-select input-sm"><option value="">Status</option></select>',
    );

    // Add the select to the header
    headerCell.empty().append(select);

    // Get unique status values and add to dropdown
    const statusValues = new Set();
    statusColumn.data().each(function (value) {
      if (value) statusValues.add(value);
    });

    // Sort and add options
    Array.from(statusValues)
      .sort()
      .forEach(function (status) {
        select.append('<option value="' + status + '">' + status + "</option>");
      });

    // Add change event
    select.on("change", function () {
      const val = $.fn.dataTable.util.escapeRegex($(this).val());
      statusColumn.search(val ? "^" + val + "$" : "", true, false).draw();
    });
  }

  // Create table row from request data
  function createTableRow(request) {
    return [
      getDepartmentName(request.dep_id),
      request.stu_name,
      request.sv_name,
      request.app_create_at,
      request.pro_title || "No propose title",
      request.app_status,
    ];
  }

  // Empty response handler
  function handleEmptyResponse() {
    const statusColumn = reqTable.column(config.tableColumns.status);

    // Remove existing select if any
    const headerCell = $(statusColumn.header());
    headerCell.empty().append("Status");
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
