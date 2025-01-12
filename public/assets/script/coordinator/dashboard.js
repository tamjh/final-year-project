$(document).ready(function () {
  $(".dlt-btn").click(function () {
    var annId = $(this).data("id");
    var annTitle = $(this).data("title");

    // Set the values in the modal
    $("#modal-ann-id").val(annId);
    $("#modal-ann-title").text(annTitle);

    // Show the modal
    $("#myModal").modal("show");
  });

  $(".cancel-btn").click(function () {
    $("#myModal").modal("hide");
  });
});
