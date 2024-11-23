$(document).ready(function () {
  const editor = new toastui.Editor({
    el: document.querySelector("#editor"),
    height: "400px",
    initialEditType: "wysiwyg",
    previewStyle: "vertical",
    language: "en",
  });

  // Profile Form Submission
  $("#profileForm").on("submit", function (e) {
    e.preventDefault();

    const form = $(this);
    const editorContent = editor.getHTML();
    const formData = new FormData(this);
    formData.append("editorContent", editorContent);
    // for (let [key, value] of formData.entries()) {
    //   console.log(key + ": " + value);
    // }
    $.ajax({
      url: form.attr("action"),
      method: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function (response) {
        if (response.code === 200) {
          alert(response.data["data"]);
          location.reload();
        } else {
          alert("Error: " + response.message);
        }
      },
      error: function (xhr) {
        console.log(xhr.responseText);
        alert("An unexpected error occurred: " + xhr.responseText);
      },
    });
  });

  // Avatar Upload Modal
  $(".avatar_btn").click(function () {
    $("#myModal").modal("show");
  });
});
