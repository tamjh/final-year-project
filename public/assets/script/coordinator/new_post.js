$(document).ready(function () {
  // Initialize the editor
  const editor = new toastui.Editor({
    el: document.querySelector("#editor"),
    height: "400px",
    initialEditType: "wysiwyg",
    previewStyle: "tab",
  });

  if (annContent) {
    editor.setMarkdown(annContent);
  } else {
    editor.setHTML("");
  }

  // Function to update CSRF token
  function updateCsrfToken(xhr) {
    const newToken = xhr.getResponseHeader("X-CSRF-TOKEN");
    if (newToken) {
      // Update the CSRF token in the form
      $('input[name="csrf_test_name"]').val(newToken);
    }
  }

  // Store editor content before submission
  let lastEditorContent = "";

  // Handle the form submission
  $("#submitContent").on("click", function (e) {
    e.preventDefault();

    const $errorDisplay = $(".err-msg");
    $errorDisplay.empty().hide();

    const $form = $("#postForm");
    const editorContent = editor.getMarkdown();

    // Store content before submission
    lastEditorContent = editorContent;

    const formData = new FormData($form[0]);
    formData.append("content", editorContent);

    const submitUrl = $form.data("submit-url");
    const successUrl = $form.data("submit-successurl");

    $.ajax({
      url: submitUrl,
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function (response, status, xhr) {
        updateCsrfToken(xhr);

        if (response.success) {
          showAlert("Success", response.message, "success");
          setTimeout(function () {
            window.location.href = successUrl;
          }, 2000);
          $("#postForm")[0].reset();
          editor.setHTML(""); // Clear editor on success
        } else {
          const display = $(".err-msg");
          const errors = response.message;
          window.scrollTo(0, 0);

          for (var key in errors) {
            display.append("<p>" + errors[key] + "</p>");
          }
          display.show();

          // Restore editor content on validation failure
          editor.setMarkdown(lastEditorContent);
        }
      },
      error: function (xhr, status, error) {
        updateCsrfToken(xhr);
        alert("An error occurred: " + error);

        // Restore editor content on error
        editor.setMarkdown(lastEditorContent);
      },
    });
  });
});
