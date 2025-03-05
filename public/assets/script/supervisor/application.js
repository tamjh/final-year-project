$(document).ready(function () {
  function sendResult(submitUrl, selected, result, reason = null) {
    $.ajax({
      url: submitUrl,
      type: "POST",
      contentType: "application/json",
      headers: {
        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"), // ✅ Use latest CSRF token
      },
      data: JSON.stringify({
        result: result,
        data: selected,
        reason: reason, // Include reason for rejection
      }),
      success: function (response, textStatus, jqXHR) {
        console.log("Success:", response);

        var newCsrfToken = jqXHR.getResponseHeader("X-CSRF-TOKEN");
        if (newCsrfToken) {
          $("meta[name='csrf-token']").attr("content", newCsrfToken);
        }

        $.alert("Action Successful!", {
          autoClose: true,
          withTime: true,
          type: "success",
          icon: false,
        });

        for (let i = 0; i < response.data.length; i++) {
          var stu = "#student-" + response.data[i];
          $(stu).hide();
        }

        if (result === "accepted") {
          const leave = $("#qt_leave");
          var leave_num = parseInt(leave.text()) - selected.length;
          leave.text(leave_num);
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        $.alert("Failed to process! Please try again.", {
          autoClose: true,
          withTime: true,
          type: "danger",
          icon: false,
        });
      },
    });
  }

  // Timer logic for each application
  document.querySelectorAll(".stu-application").forEach((appElement) => {
    let createdAt = appElement.getAttribute("data-created-at");
    let timeDisplay = appElement.querySelector("#time");
    let rightContainer = appElement.querySelector(".right");

    if (!createdAt || !timeDisplay || !rightContainer) return;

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

      rightContainer.style.setProperty(
        "--progress-width",
        percentageLeft + "%",
      );

      setTimeout(updateTimer, 60000); // Update every 60 seconds
    }

    updateTimer();
  });

  function handleSelection(action, event) {
    event.preventDefault(); // Prevent default button behavior
    var selected = [];

    $(".stu-application input[type='checkbox']:checked").each(function () {
      selected.push($(this).val());
    });

    if (selected.length === 0) {
      alert("Please select at least one application.");
      return;
    }

    const submitUrl = $(".button-group").data("submit-url");

    if (action === "rejected") {
      // Show the modal for rejection
      $("#myModal").modal("show");

      // Handle rejection form submission
      $(".modal-footer input[type='submit']")
        .off("click")
        .on("click", function (e) {
          e.preventDefault(); // Prevent default form submission

          var reason = $(".reason").val().trim();
          if (reason === "") {
            alert("Please provide a reason for rejection.");
            return;
          }

          $("#myModal").modal("hide"); // Close modal
          sendResult(submitUrl, selected, action, reason);
        });
    } else {
      // Directly accept without modal
      sendResult(submitUrl, selected, action);
    }
  }

  $("#accept-btn").on("click", function (event) {
    handleSelection("accepted", event);
  });

  $("#reject-btn").on("click", function (event) {
    handleSelection("rejected", event);
  });
});
