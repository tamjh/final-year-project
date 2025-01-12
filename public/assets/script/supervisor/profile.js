$(document).ready(function () {
  const editor = new toastui.Editor({
    el: document.querySelector("#editor"),
    height: "400px",
    initialEditType: "wysiwyg", // Change to markdown if needed
    previewStyle: "vertical",
    language: "en",
    events: {
      load: function () {
        // Adjust editor height dynamically if content grows
        const editorContainer = document.querySelector("#editor");
        editorContainer.style.height = `${editorContainer.scrollHeight}px`;
      },
    },
  });

  // Check if there's existing content in the svRequirement variable (passed from the controller)
  if (svRequirement) {
    editor.setHTML(svRequirement); // Set content if valid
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
        name: "editorContent", // Ensure the name matches what PHP expects
        value: editorContent,
      })
      .appendTo($(this));

    // Now submit the form with the added editor content
    this.submit(); // You can submit the form using standard POST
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
