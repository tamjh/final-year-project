$(document).on("click", ".btnDialog", function () {
  const id = $(this).data("id"); // 获取学生ID
  $("input[name='stu_id']").val(id); // 设置隐藏输入框的值
  $("#myModal").removeAttr("aria-hidden").modal("show"); // 显示模态框
  $("#myModal").data("stu_id", id);
});

$("form").submit(function (event) {
  event.preventDefault();
  let selectBatch = $('select[name="selection_batch"]').val();
  const stu_id = $("#myModal").data("stu_id");
  const url = $("input[name='url']").val();
  const reason = $("#reason").val().trim();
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
  const button = $(".btnDialog[data-id='" + stu_id + "']");
  sendAJAX(url, stu_id, reason, selectBatch, button);
});

$(".cancel-btn").on("click", function () {
  $("#myModal").modal("hide");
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

      $("#myModal").modal("hide");

      let cardDiv = $(button).closest(".col-md-4");
      cardDiv.fadeOut(300, function () {
        $(this).remove();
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
