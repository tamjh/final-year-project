$(document).ready(function () {
  // Add .blk-active on clicking .avatar_btn to show the overlay
  $(".avatar_btn").click(function () {
    $("#myModal").modal("show"); // Manually show the modal using Bootstrap's JS
  });
});
