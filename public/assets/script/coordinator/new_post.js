$(document).ready(function () {
  // Initialize the editor
  const editor = new toastui.Editor({
    el: document.querySelector("#editor"),
    height: "400px",
    initialEditType: "wysiwyg",
    previewStyle: "tab",
  });

  if (annContent) {
    editor.setMarkdown(annContent); // Set content if valid
  } else {
    editor.setHTML("");
  }

  // Handle the form submission
  $("#submitContent").on("click", function (e) {
    e.preventDefault();

    const $form = $("#postForm");
    const editorContent = editor.getMarkdown(); // Get editor content

    // Create a FormData object
    const formData = new FormData($form[0]); // jQuery form to DOM element
    formData.append("content", editorContent); // Add editor content to the form data

    const submitUrl = $form.data("submit-url"); // Get the submit URL
    const successUrl = $form.data("submit-successurl");

    $.ajax({
      url: submitUrl,
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function (response) {
        console.log("Success:", response);
        if (response.success) {
          const msg = response.message;

          alert(msg);

          $("#postForm")[0].reset();

          window.location.href = successUrl;
        } else {
          alert("Failed to create post.");
        }
      },
      error: function (xhr, status, error) {
        console.error("Error:", error);
        alert("An error occurred: " + error);
      },
    });
  });
});
