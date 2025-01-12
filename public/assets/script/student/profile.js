$(document).ready(function () {
  // Add .blk-active on clicking .avatar_btn to show the overlay
  $(".avatar_btn").click(function () {
    $("#myModal").modal("show"); // Manually show the modal using Bootstrap's JS
  });

  $(".avatar-delete-btn").click(function (e) {
    e.preventDefault();
    const form = $("#deleteAva");

    const submitUrl = form.data("submit-url");
    $.ajax({
      url: submitUrl,
      type: "GET",
      success: function (response) {
        if (response.data.avatar_url) {
          location.reload();
          alert("Avatar deleted successfully.");
        }
      },
      error: function (error) {
        alert("Failed to delete avatar.");
      },
    });
  });
});
