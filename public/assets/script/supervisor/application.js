$(document).ready(function () {
  // Get the submit URL once when page loads
  const submitUrl = $(".action-buttons").data("submit-url");

  function sendResult(selected, result, reason = null) {
    $.ajax({
      url: submitUrl, // Use the pre-captured URL
      type: "POST",
      contentType: "application/json",
      headers: {
        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
      },
      data: JSON.stringify({
        result: result,
        data: selected,
        reason: reason,
      }),
      success: function (response, textStatus, jqXHR) {
        console.log("Success:", response);
        // Update CSRF token if needed
        var newCsrfToken = jqXHR.getResponseHeader("X-CSRF-TOKEN");
        if (newCsrfToken) {
          $("meta[name='csrf-token']").attr("content", newCsrfToken);
        }

        // Show success message
        $.alert("Action Successful!", {
          type: "success",
          autoClose: true,
          withTime: true,
          icon: false,
        });

        // Hide processed applications
        response.data.forEach((item) => {
          $(`#student-${item.stu_id}`).hide();
        });

        // Update quota display if accepted
        if (result === "accepted") {
          const leave = $("#qt_used");
          leave.text(parseInt(leave.text()) + selected.length);
        }
      },
      error: function () {
        $.alert("Failed to process! Please try again.", {
          type: "danger",
          autoClose: true,
          withTime: true,
          icon: false,
        });
      },
    });
  }

  // Timer logic for each application
  document.querySelectorAll(".stu-application").forEach((appElement) => {
    let createdAt = appElement.getAttribute("data-created-at");
    let timeDisplay = appElement.querySelector("#time");
    let rightContainer = appElement.querySelector(".progress-indicator");

    if (!createdAt || !timeDisplay || !rightContainer) {
      console.log("Required elements not found, skipping timer");
      return;
    }

    let createdDate = new Date(createdAt);
    let expirationDate = new Date(
      createdDate.getTime() + 7 * 24 * 60 * 60 * 1000,
    );

    function updateTimer() {
      let now = new Date();
      let timeDiff = expirationDate - now;
      if (timeDiff <= 0) {
        timeDisplay.innerText = "0";
        rightContainer.style.backgroundColor = "hsl(0, 80%, 50%)";
        return;
      }

      let hoursLeft = Math.ceil(timeDiff / (1000 * 60 * 60));
      timeDisplay.innerText = hoursLeft;

      let totalTime = 7 * 24;
      let percentageLeft = (hoursLeft / totalTime) * 100;

      let hue = (percentageLeft / 100) * 140;
      let color = `hsl(${hue}, 70%, 45%)`;

      rightContainer.style.setProperty("width", percentageLeft + "%");

      setTimeout(updateTimer, 60000); // Update every 60 seconds
    }

    updateTimer();
  });

  function handleSelection(action, event, submitUrl) {
    var selected = [];

    $(".stu-application input[type='checkbox']:checked").each(function () {
      selected.push({
        app_id: $(this).val(),
        stu_id: $(this).data("stu-id"),
      });
    });

    if (selected.length === 0) {
      alert("Please select at least one application.");
      return;
    }

    if (action === "rejected") {
      $("#rejectionModal").modal("show");

      $("#reject-form")
        .off("submit")
        .on("submit", function (e) {
          e.preventDefault();
          var reason = $("#rejectionReason").val().trim();
          if (reason === "") {
            alert("Please provide a reason for rejection.");
            return;
          }

          $("#rejectionModal").modal("hide");
          sendResult(submitUrl, selected, action, reason);
        });
    } else {
      sendResult(submitUrl, selected, action);
    }
  }

  $("#accept-btn").on("click", function (event) {
    event.preventDefault(); // Crucial: prevent default form submission

    const selected = getSelectedApplications();
    if (selected.length === 0) {
      alert("Please select at least one application.");
      return;
    }

    if (selected.length > qt_leave) {
      alert(
        `Selected student is excess available quota. Remaining quota: ${qt_leave}`,
      );
      return;
    }

    sendResult(selected, "accepted");
  });

  $("#reject-btn").on("click", function (event) {
    event.preventDefault(); // Crucial: prevent default form submission

    const selected = getSelectedApplications();
    if (selected.length === 0) {
      alert("Please select at least one application.");
      return;
    }

    $("#rejectionModal").modal("show");

    // Handle modal submission
    $("#reject-form")
      .off("submit")
      .on("submit", function (e) {
        e.preventDefault();
        const reason = $("#rejectionReason").val().trim();

        if (!reason) {
          alert("Please provide a reason for rejection.");
          return;
        }

        $("#rejectionModal").modal("hide");
        sendResult(selected, "rejected", reason);

        // Reset form
        $("#rejectionReason").val("");
      });
  });

  // Helper function to get selected applications
  function getSelectedApplications() {
    const selected = [];
    $(".stu-application input[type='checkbox']:checked").each(function () {
      selected.push({
        app_id: $(this).val(),
        stu_id: $(this).data("stu-id"),
      });
    });
    return selected;
  }
});
