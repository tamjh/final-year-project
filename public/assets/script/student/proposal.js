const fileInput = document.getElementById("proposal");
const fileNameSpan = document.getElementById("file-name");

fileInput.addEventListener("change", function () {
  if (fileInput.files.length > 0) {
    fileNameSpan.textContent = fileInput.files[0].name;
  } else {
    fileNameSpan.textContent = "No file chosen";
  }
});

$(".delete_pdf_btn").click(function () {
  $("#myModal").modal("show");
});
