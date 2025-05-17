$(document).on("click", ".remove-student-btn", function (event) {
  event.preventDefault(); // ⛔ Prevent the <a> link from triggering
  event.stopPropagation();
  const id = $(this).data("id");
  $("input[name='stu_id']").val(id);
  $("#removeStudentModal").removeAttr("aria-hidden").modal("show");
  $("#removeStudentModal").data("stu_id", id);
});

$("select[name='selection_batch']").on("change", function () {
  loadAcceptedStudent($(this).val());
});

function loadAcceptedStudent(batchId) {
  const url = "updateStu";
  const data = {
    batch_id: batchId,
  };

  requesting(
    url,
    "post",
    data,
    (response) => {
      console.log(response.data);
      // Clear existing content
      $(".students-grid-container").empty();

      // If no data, show empty state
      if (!response.data || response.data.length === 0) {
        $(".students-grid-container").html(`
          <div class="empty-state">
            <i class="fas fa-user-graduate"></i>
            <h2>No Students in This Batch</h2>
            <p>You currently have no students assigned for the selected academic year.</p>
          </div>
        `);
        return;
      }

      // Create container and grid
      const $container = $('<div class="students-grid-container"></div>');
      const $grid = $('<div class="students-grid"></div>');
      $container.append($grid);

      // Add student cards
      response.data.forEach((student) => {
        const projectTitle = student.pro_title || "No title yet";
        const cardHtml = `
      
        <div class="student-card">
        <a href="/supervisor/stuInfo/${student.stu_id}">
          <div class="card-header">
            <button class="remove-student-btn" data-id="${student.stu_id}">
              <i class="fas fa-user-minus"></i> Remove
            </button>
          </div>
          <div class="student-avatar">
            <img src="${student.avatar_url}"
                 alt="${student.stu_name}'s profile picture"
                 class="profile-image">
          </div>
          <div class="student-info">
            <div class="student-contact">
              <h3 class="student-name">${student.stu_name}</h3>
              <a href="https://wa.me/+60${student.stu_phone}" target="_blank">
                <img src='${whatsappIcon}' alt='whatsapp'>
              </a>
            </div>
            <div class="student-meta">
              <p class="project-title">
                <i class="fas fa-file-alt"></i>
                <span>${projectTitle}</span>
              </p>
            </div>
          </div></a>
        </div>
      
    `;
        $grid.append(cardHtml);
      });

      // Add the container to the DOM
      $(".students-grid-container").replaceWith($container);
    },
    () => {
      showAlert("Error", "Failed to load students", "danger");
    },
    (xhr) =>
      showAlert("Error", `An error occurred: ${xhr.responseText}`, "error"),
  );
}

$("form").submit(function (event) {
  event.preventDefault();
  let selectBatch = $('select[name="selection_batch"]').val();
  const stu_id = $("#removeStudentModal").data("stu_id");
  const url = $("input[name='url']").val();
  const reason = $("#remove-reason").val().trim();
  if (reason === "") {
    // $.alert("Cannot be empty!   ", {
    //   autoClose: true,
    //   withTime: true,
    //   type: "danger",
    //   icon: false,
    // });
    showAlert(
      "Reject Reason",
      "Please provide a reason for rejection",
      "danger",
    );
    return;
  }
  const button = $(".remove-student-btn[data-id='" + stu_id + "']");
  sendAJAX(url, stu_id, reason, selectBatch, button);
});

$(".cancel-btn").on("click", function () {
  $("#removeStudentModal").modal("hide");
});

function sendAJAX(url, stu_id, reason, batch, button) {
  $.ajax({
    url: url,
    type: "POST",
    contentType: "application/json",
    headers: {
      "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
    },
    data: JSON.stringify({ stu_id: stu_id, batch_id: batch, reason: reason }), // 发送JSON对象
    success: function (response, textStatus, jqXHR) {
      var newCsrfToken = jqXHR.getResponseHeader("X-CSRF-TOKEN");
      if (newCsrfToken) {
        $("meta[name='csrf-token']").attr("content", newCsrfToken);
      }

      $("#removeStudentModal").modal("hide");

      let studentCard = $(button).closest(".student-card");
      studentCard.fadeOut(300, function () {
        $(this).remove();

        // Check if no more students and show empty state if needed
        if ($(".student-card:visible").length === 0) {
          const emptyState = `
                            <div class="empty-state">
                                <i class="fas fa-user-graduate"></i>
                                <h2>No Students in This Batch</h2>
                                <p>You currently have no students assigned for the selected academic year.</p>
                            </div>
                        `;
          $(".students-grid").replaceWith(emptyState);
        }
      });

      // $.alert("Removed successfully!         ", {
      //   autoClose: true,
      //   withTime: true,
      //   type: "success",
      //   icon: false,
      // });
      showAlert("Action", "Remove successfully", "success");
    },
    error: function (e) {
      console.log(e);
      //   $.alert("Removed Failed!         ", {
      //     autoClose: true,
      //     withTime: true,
      //     type: "danger",
      //     icon: false,
      //   });
      // },
      showAlert("Action", "Remove failed", "danger");
    },
  });
}
