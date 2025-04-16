$(document).ready(function () {
  // Show modal
  $(".reject_btn").click(function () {
    $("#rejectModal").modal("show");
  });

  const accept = $("#accept-btn");
  const reject = $("#reject-form");
  const stuid = $("#id").val(); // Get from hidden input
  const appid = $(".student-detail-container").data("app-id");
  const url = $(".action-buttons").data("submit-url");

  accept.on("click", function () {
    sendResult(url, stuid, appid, "accepted");
  });

  reject.on("submit", function (event) {
    event.preventDefault();
    var reason = $("#rejectReason").val().trim();
    if (reason === "") {
      alert("Please provide a reason for rejection.");
      return;
    }
    sendResult(url, stuid, appid, "rejected", reason);
  });

  function sendResult(url, stuid, appid, result, reason = null) {
    const requestData = {
      result: result,
      data: [{ app_id: appid, stu_id: stuid }], // Send as array of objects
      reason: reason,
    };

    $.ajax({
      url: url,
      method: "POST",
      contentType: "application/json",
      headers: {
        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
      },
      data: JSON.stringify(requestData),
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
        console.error("Error:", xhr.responseText);
        $.alert("Action Failed! Please try again.", {
          autoClose: true,
          withTime: true,
          type: "danger",
          icon: false,
        });
      },
    });
  }
});
