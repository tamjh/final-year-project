// 原函数名 "reqeusting" 拼写错误 → 改为 "requesting"
function requesting(url, method = "post", data, success, fail, complete) {
  $.ajax({
    url: url,
    type: method,
    contentType: "application/json; charset=utf-8",
    headers: {
      "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
    },
    data: JSON.stringify(data), // 确保数据序列化为 JSON
    success: (response, status, xhr) => {
      updateCsrfToken(xhr); // 提取为独立函数
      success?.(response, status, xhr); // 安全调用回调
    },
    error: (xhr, status, error) => {
      // 参数顺序修正
      updateCsrfToken(xhr);
      fail?.(xhr, status, error);
    },
    complete: (xhr, status) => {
      // 简化参数
      complete?.(xhr, status);
    },
  });
}

// 提取 CSRF Token 更新逻辑
function updateCsrfToken(xhr) {
  const newToken = xhr.getResponseHeader("X-CSRF-TOKEN");
  if (newToken) {
    $("meta[name='csrf-token']").attr("content", newToken);
  }
}

function displayMsg(msg, condition = "success") {
  $.alert(`${msg}         `, {
    autoClose: true,
    withTime: true,
    type: condition,
    icon: false,
  });
}
