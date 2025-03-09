$(function () {
  // Create a container for paginated items
  const $itemContainer = $(".paginated-items");

  const $paginationContainer = $(".pagination-controls");

  const itemsPerPage = 8; // Adjust number of items per page
  const totalItems = $(".lec-cont").length;

  $paginationContainer.pagination({
    items: totalItems,
    itemsOnPage: itemsPerPage,
    cssStyle: "light-theme",
    onPageClick: function (pageNumber) {
      const startIndex = (pageNumber - 1) * itemsPerPage;
      const endIndex = startIndex + itemsPerPage;

      $(".lec-cont").hide().slice(startIndex, endIndex).show();

      return false;
    },
    onInit: function () {
      // Show first page items on initial load
      $(".lec-cont").hide().slice(0, itemsPerPage).show();
    },
  });

  const applyA = $("#submit-application");
  const applyButton = $(".applyButton");

  if (isRequest && isRequest.app_status) {
    if (isRequest.app_status === "pending") {
      $(".applyButton")
        .removeClass("btn-primary")
        .addClass("btn-warning")
        .text("Unable to apply")
        .prop("disabled", true);
      $("#submit-application").attr("onclick", "return false");
    }
  }

  if (isRequest && isRequest.app_status) {
    if (isRequest.app_status === "accepted") {
      $(".applyButton")
        .removeClass("btn-primary")
        .addClass("btn-success")
        .text("Unable to apply")
        .prop("disabled", true);
      $("#submit-application").attr("onclick", "return false");
    }
  }

  $(".applyButton").click(function (event) {
    event.stopPropagation();
    event.preventDefault();

    const svName = $(this).data("name");
    const svId = $(this).data("id");
    console.log(svName);
    console.log(svId);
    $("#myModal").modal("show");
    $("#nameplaceholder").text(svName);
    $("#submitId").val(svId);
  });

  $(".cancel-btn").click(function () {
    $("#myModal").modal("hide");
  });
});
