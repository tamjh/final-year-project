document.addEventListener("DOMContentLoaded", function () {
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

      setTimeout(updateTimer, 60000);
    }

    updateTimer();
  });

  $(document).ready(function () {
    $("#accept-btn").on("click", function () {
      var selected = [];

      // Correctly selecting checkboxes inside .stu-application
      $(".stu-application input[type='checkbox']").each(function () {
        if ($(this).is(":checked")) {
          selected.push($(this).val()); // Push the student ID value
        }
      });

      if (!selected || selected.length === 0) {
        return;
      } else {
        console.log(selected);
      }
    });
  });
});
