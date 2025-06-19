$(document).ready(function () {
  $(".avatar_btn").click(function () {
    $("#myModal").modal("show"); // Manually show the modal using Bootstrap's JS
  });

  /**
   * delete avatar ajax
   */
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
          // alert("Image deleted successfully.");
          showAlert("Success", "Avatar deleted successfully.", "success");
        }
      },
      error: function (error) {
        // alert("Failed to delete image.");
        showAlert(
          "Success",
          "Avatar deleted failure. Please try again",
          "danger",
        );
      },
    });
  });

  $("#changePwd").click(function (e) {
    e.preventDefault();
    $("#pwdModal").modal("show");
  });

  /**
   * change password ajax
   */
  $("#pwdForm").on("submit", function (e) {
    e.preventDefault();
    let url = $(this).attr("action");
    let oldPwd = $("#old_password input[type='password']").val();
    let newPwd = $("#pwdForm input[type='password']").val();

    if (newPwd.trim() === "" && oldPwd.trim() === "") {
      alert("Password cannot be empty.");
      return;
    }
    if (newPwd.trim() === oldPwd.trim()) {
      alert("New password cannot same with old password");
      return;
    }

    let csrfToken = $("meta[name='csrf-token']").attr("content");

    let formData = new FormData();
    formData.append("oldpwd", oldPwd);
    formData.append("password", newPwd);
    formData.append("<?= csrf_token() ?>", csrfToken);

    $.ajax({
      url: url,
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      headers: {
        "X-CSRF-TOKEN": csrfToken,
      },
      success: function (response, textStatus, jqXHR) {
        var newCsrfToken = response.data.token;
        if (newCsrfToken) {
          $("meta[name='csrf-token']").attr("content", newCsrfToken);
        }
        $("#pwdForm input[name='newpwd']").val("");
        $("#pwdModal").modal("hide");

        $.alert(`${response.message}         `, {
          autoClose: true,
          withTime: true,
          type: "success",
          icon: false,
        });
      },
      error: function (xhr) {
        // Proper error handling
        let response = xhr.responseJSON;

        // Update CSRF token if exists
        if (response.data && response.data[0]) {
          $("meta[name='csrf-token']").attr("content", response.data[0]);
        }

        // Display the error message
        if (response && response.message) {
          $.alert(response.message, {
            autoClose: true,
            withTime: true,
            type: "danger",
            icon: false,
          });
        } else {
          $.alert("An unknown error occurred", {
            autoClose: true,
            withTime: true,
            type: "danger",
            icon: false,
          });
        }
      },
    });
  });
});
