$(document).ready(function () {
  // Show modal
  $(".reject_btn").click(function () {
    $("#rejectModal").modal("show");
  });

  const accept = $(".option-btn .btn-success");
  const reject = $("#reject-form");
  const stuid = $(".stu-info #id").val();
  const arr = [stuid];
  const url = $(".option-btn").data("submit-url");

  accept.on("click", function () {
    sendResult(url, arr, "accepted");
  });

  reject.on("submit", function (event) {
    event.preventDefault(); // Stop form from submitting

    var reason = $("#rejectReason").val().trim();
    if (reason === "") {
      alert("Please provide a reason for rejection.");
      return; // Stop further execution
    }
    sendResult(url, arr, "rejected", reason);
  });

  function sendResult(url, arr, result, reason = null) {
    $.ajax({
      url: url,
      method: "POST",
      contentType: "application/json",
      headers: {
        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
      },
      data: JSON.stringify({
        result: result,
        reason: reason,
        data: arr,
      }),
      success: function () {
        setTimeout(function () {
          window.location.href = "/supervisor/application";
        }, 3000);
        $("#rejectModal").modal("hide");
        $.alert("Action Successful!", {
          autoClose: true,
          withTime: true,
          type: "success",
          icon: false,
          closeTime: 3000,
        });
      },
      error: function (xhr, status, error) {
        $.alert("Action Failed! Please try again.   ", {
          autoClose: true,
          withTime: true,
          type: "danger",
          icon: false,
        });
      },
    });
  }
});
