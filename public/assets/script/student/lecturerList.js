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
});
