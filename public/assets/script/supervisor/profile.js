$(document).ready(function () {
  const editor = new toastui.Editor({
    el: document.querySelector("#editor"),
    height: "400px",
    initialEditType: "wysiwyg",
    previewStyle: "vertical",
    language: "en",
    events: {
      load: function () {
        const editorContainer = document.querySelector("#editor");
        editorContainer.style.height = `${editorContainer.scrollHeight}px`;
      },
    },
  });

  // Set editor content
  if (svRequirement) {
    editor.setHTML(svRequirement);
  } else {
    editor.setHTML("<p><strong>Empty content</strong></p>");
  }

  // Handle title selection logic
  const titleContainer = $(".title-option");
  const maxSelects = 5;
  let selectCount = 1;

  // Clear existing selects and create the first one
  titleContainer.empty();
  addTitleSelect();

  function addTitleSelect() {
    if (selectCount <= maxSelects) {
      const selectId = `sv_title_${selectCount}`;
      const newSelect = $(`
        <div class="title-select-wrapper">
          <select class="form-select sv-title" name="sv_title[]" id="${selectId}">
            <option value="">-- Select Title --</option>
            <option value="Prof.">Prof.</option>
            <option value="Dr.">Dr.</option>
            <option value="TS.">TS.</option>
            <option value="Madam.">Madam.</option>
            <option value="Miss.">Miss.</option>
            <option value="Sir.">Sir.</option>
          </select>
          ${selectCount > 1 ? '<button type="button" class="remove-title-btn btn btn-sm btn-danger"><i class="fa-solid fa-times"></i></button>' : ""}
        </div>
      `);

      titleContainer.append(newSelect);

      // Hide all selects after the first one initially
      if (selectCount > 1) {
        newSelect.hide().fadeIn(300);
      }

      selectCount++;
    }

    // Update removal buttons and select availability
    updateSelectOptions();
  }

  // When a title is selected
  titleContainer.on("change", ".sv-title", function () {
    const selectedValue = $(this).val();

    // If this is the last select and has a value, add a new one
    if (
      $(this).is(titleContainer.find(".sv-title").last()) &&
      selectedValue !== "" &&
      selectCount <= maxSelects
    ) {
      addTitleSelect();
    }

    // Update available options in all selects
    updateSelectOptions();
  });

  // Remove button click handler
  titleContainer.on("click", ".remove-title-btn", function () {
    $(this).closest(".title-select-wrapper").remove();
    selectCount--;

    // Rename the IDs sequentially
    $(".title-select-wrapper").each(function (index) {
      $(this)
        .find("select")
        .attr("id", `sv_title_${index + 1}`);
    });

    updateSelectOptions();
  });

  function updateSelectOptions() {
    // Get all currently selected values
    const selectedValues = [];
    titleContainer.find(".sv-title").each(function () {
      const value = $(this).val();
      if (value !== "") {
        selectedValues.push(value);
      }
    });

    // Update each select's options
    titleContainer.find(".sv-title").each(function () {
      const currentValue = $(this).val();

      // Store current selection
      const currentSelection = $(this).val();

      // Temporarily detach select to improve performance
      const parent = $(this).parent();
      $(this).detach();

      // Enable/disable options based on selections in other dropdowns
      $(this)
        .find("option")
        .each(function () {
          const optionValue = $(this).val();
          if (optionValue !== "" && optionValue !== currentSelection) {
            $(this).prop("disabled", selectedValues.includes(optionValue));
          } else {
            $(this).prop("disabled", false);
          }
        });

      // Restore selection and reattach
      $(this).val(currentSelection);
      parent.prepend($(this));
    });

    // Show/hide the "add more" button based on count
    if (selectCount > maxSelects) {
      $(".add-title-btn").hide();
    } else {
      $(".add-title-btn").show();
    }
  }

  // Avatar Upload Modal
  $(".avatar_btn").click(function () {
    $("#myModal").modal("show");
  });

  // Profile Form Submission
  $("#profileForm").on("submit", function (e) {
    e.preventDefault();

    // Get the editor content
    const editorContent = editor.getHTML();

    // Add the editor content to the form data
    $("<input>")
      .attr({
        type: "hidden",
        name: "editorContent",
        value: editorContent,
      })
      .appendTo($(this));

    // Now submit the form with the added editor content
    this.submit();
  });

  $(".avatar-delete-btn").click(function (e) {
    e.preventDefault();
    const form = $("#deleteAva");

    const submitUrl = form.data("submit-url");
    $.ajax({
      url: submitUrl,
      type: "GET",
      success: function (response) {
        if (response.data.avatar_url) {
          location.reload();
          alert("Avatar deleted successfully.");
        }
      },
      error: function (error) {
        alert("Failed to delete avatar.");
      },
    });
  });
});
