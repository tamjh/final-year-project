$(document).on("click", ".remove-student-btn", function () {
  const id = $(this).data("id");
  $("input[name='stu_id']").val(id);
  $("#removeStudentModal").removeAttr("aria-hidden").modal("show");
  $("#removeStudentModal").data("stu_id", id);
});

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
