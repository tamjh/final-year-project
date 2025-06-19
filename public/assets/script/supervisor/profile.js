$(document).ready(function () {
  const editor = new toastui.Editor({
    el: document.querySelector("#editor"),
    height: "400px",
    initialEditType: "wysiwyg",
    previewStyle: "vertical",
    language: "en",
    events: {
      load: function () {
        const editorContainer = document.querySelector("#editor");
      },
    },
  });

  // Set editor content
  if (svRequirement) {
    editor.setHTML(svRequirement);
  } else {
    editor.setHTML("<p><strong>Empty content</strong></p>");
  }

  // Avatar Upload Modal
  $(".avatar_btn").click(function () {
    $("#myModal").modal("show");
  });

  // Profile Form Submission
  $("#profileForm").on("submit", function (e) {
    e.preventDefault();

    // Get the editor content
    const editorContent = editor.getHTML();

    // Add the editor content to the form data
    $("<input>")
      .attr({
        type: "hidden",
        name: "editorContent",
        value: editorContent,
      })
      .appendTo($(this));

    // Now submit the form with the added editor content
    this.submit();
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
          // alert("Avatar deleted successfully.");
          showAlert("Success", "Avatar deleted successfully.", "success");
        }
      },
      error: function (error) {
        // alert("Failed to delete avatar.");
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

  // Change password AJAX submission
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
        $("#pwdForm input[type='password']").val("");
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
        console.log(response.data.token);
        var newCsrfToken = response.data.token;
        if (newCsrfToken) {
          $("meta[name='csrf-token']").attr("content", newCsrfToken);
        }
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
