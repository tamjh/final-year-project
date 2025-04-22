document.addEventListener("DOMContentLoaded", function () {
  // Use event delegation for all toggle switches
  $(document).on(
    "change",
    ".toggle-switch input[type='checkbox']",
    function () {
      const name = this.name;
      const isChecked = this.checked;

      // Determine the config type based on name prefix
      if (name.startsWith("notifications_")) {
        // Handle notification toggles
        const parts = name.split("_");
        const data = {
          type: parts[0], // "notifications"
          category: parts[1], // "announcements" or "requests"
          platform: parts[2], // "email" or "whatsapp"
          action: isChecked,
        };
        saveConfig(data);
      } else if (name === "registration_date-limits-enabled") {
        // Handle registration date limits toggle
        const data = {
          type: "registration",
          category: "date-limits",
          field: "enabled",
          action: isChecked,
        };
        saveConfig(data, null, () => {
          const startDateInput = $('input[name="registration_period_start"]');
          const endDateInput = $('input[name="registration_period_end"]');
          if (isChecked) {
            startDateInput.removeAttr("readonly");
            endDateInput.removeAttr("readonly");
          } else {
            startDateInput.attr("readonly", true);
            endDateInput.attr("readonly", true);
          }
        });
      }
    },
  );

  $(document).on(
    "change",
    '.date-range-picker input[type="date"]',
    function () {
      const field = this.name; // 'registration_period_start' or 'registration_period_end'
      const value = this.value;

      const data = {
        type: "registration",
        category: "period",
        field: field.replace("registration_period_", ""), // 'start' or 'end'
        action: value,
      };

      saveConfig(data, "updateDate", () => {});
    },
  );
});

function saveConfig(data, urlPost = null, success = null) {
  const url = urlPost ?? "update";

  $.ajax({
    url: url,
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify(data),
    headers: {
      "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
    success: function (response) {
      // Update CSRF token
      $('meta[name="csrf-token"]').attr("content", response.csrf_token);
      showAlert("Success", "Configuration updated", "success");
      if (success) {
        success();
      }
    },
    error: function (xhr) {
      console.error(xhr);
      showAlert(
        "Error",
        "Update failed: " + (xhr.responseJSON?.message || "Server error"),
        "danger",
      );
      // Revert UI state
      $(`input[name="${data.type}_${data.category}_${data.platform}"]`).prop(
        "checked",
        !data.action,
      );
    },
  });
}
