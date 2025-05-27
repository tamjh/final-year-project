$(document).ready(function () {
  // Toggle container visibility
  $(".all-student-trigger").click(function () {
    const container = $(".all-student-container");
    container.toggleClass("allow-display");

    // 动态计算 right 值
    if (container.hasClass("allow-display")) {
      const viewportWidth = $(window).width();

      const containerWidth = Math.max(viewportWidth * 0.3, 350);
      $(this).css("right", containerWidth + "px");
    } else {
      $(this).css("right", "0");
    }

    // 首次展开时加载数据
    if (container.hasClass("allow-display") && !container.data("loaded")) {
      loadStudentData();
    }
  });

  // change trigger position
  $(window).resize(function () {
    if ($(".all-student-container").hasClass("allow-display")) {
      const containerWidth = $(
        ".all-student-container",
      )[0].getBoundingClientRect().width;
      $(".all-student-trigger").css("right", containerWidth + "px");
    }
  });

  // Function to load student data
  function loadStudentData() {
    const url = "allStudent";
    requesting(url, "get", {}, (response) => {
      console.log(response.data);
      const contentArea = $(".all-student-content");
      let contentHTML = "";

      // Add student count header
      const studentCount = response.data.length;
      contentHTML += `
                <div class="student-count-badge">
                    ${studentCount} ${studentCount === 1 ? "Student" : "Students"}
                    <div class="search">
                      <input type="text" name="search_bar" placeholder="Search..."/>
                    </div>

                </div>  
                
            `;

      response.data.forEach((student) => {
        const hasSupervisor = student.supervisor !== null;
        contentHTML += `
                <a href="/supervisor/stuInfo/${student.stu_id}">
                    <div class="student-detail" data-id="${student.stu_id}">
                        <div class="student-info">
                            <div class="student-name">${student.stu_name}</div>
                            <div class="student-meta">
                                <span class="student-matric">${student.stu_matric}</span>
                                ${student.department ? `<span class="student-department">${student.department}</span>` : ""}
                            </div>
                        </div>
                        <div class="student-actions">
                            ${
                              hasSupervisor
                                ? `
                                <button class="btn btn-disabled" disabled>
                                    <i class="fas fa-user-tie"></i> Supervised
                                </button>
                            `
                                : `
                                <button class="btn btn-success btn-interest">
                                    <i class="fas fa-envelope"></i> Express Interest
                                </button>
                            `
                            }
                        </div>
                    </div></a>
                `;
      });

      contentArea.html(contentHTML);
      $(".all-student-container").data("loaded", true);

      // Add click handler for interest buttons
      $(".btn-interest").click(function (event) {
        event.stopPropagation();
        event.preventDefault(); // Add this if the button is inside an <a> tag

        const studentId = $(this).closest(".student-detail").data("id");
        sendInterestEmail(studentId);
      });
    });
  }

  // Function to send interest email
  function sendInterestEmail(studentId) {
    const url = "/supervisor/interested";
    const data = {
      stu_id: studentId,
    };
    // console.log("Sending interest email to student:", studentId);
    // alert(`Interest email will be sent to student ID: ${studentId}`);
    requesting(
      url,
      "post",
      data,
      (response) => {
        // console.log(response.data);
        showAlert(
          "Interested Email send...",
          "Interested Email send ...",
          "success",
        );
      },
      (response) => {
        showAlert("Action failure", "Action failure", "danger");
      },
      (xhr, status, error) => {
        console.log(error);
      },
    );
  }
});

// Search functionality
$(document).on("input", 'input[name="search_bar"]', function (e) {
  const searchTerm = $(this).val().toLowerCase().trim();
  const contentArea = $(".all-student-content");
  const studentDetails = contentArea.find(".student-detail");
  let hasMatches = false;

  if (searchTerm === "") {
    studentDetails.show();
    return;
  }

  studentDetails.each((index, student) => {
    const $student = $(student);
    const name = $student.find(".student-name").text().toLowerCase();
    const matric = $student.find(".student-matric").text().toLowerCase();

    if (name.includes(searchTerm) || matric.includes(searchTerm)) {
      $student.show();
      hasMatches = true;
    } else {
      $student.hide();
    }
  });

  // Show "no results" message if no matches found
  const noResultsMsg = contentArea.find(".no-results");
  if (!hasMatches) {
    if (noResultsMsg.length === 0) {
      contentArea.append(
        '<p class="no-results">No matching students found</p>',
      );
    }
  } else {
    noResultsMsg.remove();
  }
});
