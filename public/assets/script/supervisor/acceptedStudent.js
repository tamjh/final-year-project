$(document).on("click", ".btnDialog", function () {
  const id = $(this).data("id"); // 获取学生ID
  $("input[name='stu_id']").val(id); // 设置隐藏输入框的值
  $("#myModal").removeAttr("aria-hidden").modal("show"); // 显示模态框
  $("#myModal").data("stu_id", id);
});

$("form").submit(function (event) {
  event.preventDefault();
  let selectBatch = $('select[name="selection_batch"]').val();
  const stu_id = $("#myModal").data("stu_id"); // 获取存储的ID
  const url = $("input[name='url']").val(); // 获取 URL
  const reason = $("#reason").val().trim();
  if (reason === "") {
    $.alert("Cannot be empty!   ", {
      autoClose: true,
      withTime: true,
      type: "danger",
      icon: false,
    });
    return;
  }
  const button = $(".btnDialog[data-id='" + stu_id + "']"); // 找到点击的按钮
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
      console.log(response);
      $("#myModal").modal("hide");

      // **修正关键代码：移除 .col-md-4 而不是 .card**
      let cardDiv = $(button).closest(".col-md-4"); // 获取整个列容器
      cardDiv.fadeOut(300, function () {
        $(this).remove(); // 确保完全移除，Bootstrap 重新调整布局
      });

      // **改进：显示成功提示**
      $.alert("Removed successfully!         ", {
        autoClose: true,
        withTime: true,
        type: "success",
        icon: false,
      });
    },
    error: function (e) {
      $.alert("Removed Failed!         ", {
        autoClose: true,
        withTime: true,
        type: "danger",
        icon: false,
      });
    },
  });
}
