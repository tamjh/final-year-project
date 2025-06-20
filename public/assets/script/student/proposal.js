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

$("#sv_selection").click(function (event) {
  event.preventDefault();
  $("#svModal").modal("show");
});

$(".sv_btn").click(function (e) {
  e.preventDefault();
  const sv = $('select[name="sv"]').val();
  const svName = $('select[name="sv"] option:selected').data("name");
  const svId = $('input[name="sv_id"]');
  const nameDisplay = $(".supervisor i");

  if (sv === "0") {
    showAlert("No supervisor selected", "No supervisor selected", "danger");
  }

  nameDisplay.text(svName);
  svId.val(sv);
  $("#svModal").modal("hide");
});
