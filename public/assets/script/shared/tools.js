function requesting(
  url,
  method = "post",
  data,
  success,
  successFail,
  fail,
  complete,
) {
  $.ajax({
    url: url,
    type: method,
    contentType: "application/json; charset=utf-8",
    headers: {
      "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
    },
    data: JSON.stringify(data),
    success: (response, status, xhr) => {
      updateCsrfToken(xhr);
      if (response?.data?.length || response.message === "success") {
        success?.(response, status, xhr);
      } else {
        successFail?.(response, status, xhr);
      }
    },
    error: (xhr, status, error) => {
      updateCsrfToken(xhr);
      fail?.(xhr, status, error);
    },
    complete: (xhr, status) => {
      complete?.(xhr, status);
    },
  });
}

function updateCsrfToken(xhr) {
  const newToken = xhr.getResponseHeader("X-CSRF-TOKEN");
  if (newToken) {
    $("meta[name='csrf-token']").attr("content", newToken);
  }
}

function showAlert(title, message, type) {
  $(".jconfirm").each(function () {
    try {
      $(this).data("jconfirm").close();
    } catch (e) {
      $(this).remove();
    }
  });

  $(".jconfirm-bg, .jconfirm-scrollpane").remove();

  setTimeout(function () {
    // Create new alert
    $.alert(message, {
      title: title,
      content: message,
      type: type,
      boxWidth: "400px",
      useBootstrap: false,
      closeIcon: true,
      backgroundDismiss: true,
      autoClose: "ok|3000",
      onDestroy: function () {
        $(".jconfirm-bg, .jconfirm-scrollpane").remove();
      },
    });
  }, 100);
}
