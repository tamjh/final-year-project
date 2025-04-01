$(document).ready(function () {
  const navButton = $(".mobile_nav .nav_bar .nav_btn");
  const mobileNavItems = $(".mobile_nav_items");
  const sidebar = $(".sidebar");
  const checkbox = $("#check");
  const content = $(".content");

  // Function to set the sidebar state
  function setSidebarState(state) {
    if (state === "open") {
      // Ensure sidebar is fully open
      checkbox.prop("checked", false);
      content.css("margin-left", "250px");
    } else {
      // Ensure sidebar is collapsed
      checkbox.prop("checked", true);
      content.css("margin-left", "65px");
    }
  }

  // Use localStorage with user-specific key
  function getSidebarStateKey() {
    // Assuming you have a way to get the current user's unique identifier
    const userId = $("#current-user-id").val() || "default";
    return `sidebarState_${userId}`;
  }

  // Set default sidebar state to open on page load
  function initializeSidebarState() {
    const stateKey = getSidebarStateKey();

    // Check if sidebar state is not set, default to open
    if (localStorage.getItem(stateKey) === null) {
      localStorage.setItem(stateKey, "open");
    }

    // Set sidebar state based on stored value
    if (localStorage.getItem(stateKey) === "open") {
      setSidebarState("open");
    } else {
      setSidebarState("closed");
    }
  }

  // Initial sidebar state setup
  initializeSidebarState();

  // Responsive handling
  function handleResponsive() {
    if ($(window).width() <= 780) {
      // Mobile view
      content.css("margin-left", "0");
      sidebar.hide();
    } else {
      // Desktop/laptop view
      sidebar.show();

      // Reinitialize sidebar state
      initializeSidebarState();
    }
  }

  // Initial responsive check
  handleResponsive();

  // Recheck on window resize
  $(window).resize(handleResponsive);

  // Update sidebar state when the checkbox is toggled
  checkbox.change(function () {
    const stateKey = getSidebarStateKey();

    if (this.checked) {
      // Sidebar is closed
      localStorage.setItem(stateKey, "closed");
      setSidebarState("closed");
    } else {
      // Sidebar is open
      localStorage.setItem(stateKey, "open");
      setSidebarState("open");
    }
  });

  // Recheck on window resize
  $(window).resize(handleResponsive);

  // Toggle mobile navigation menu on button click
  navButton.click(function (e) {
    e.stopPropagation();
    mobileNavItems.toggleClass("active");
  });

  // Close mobile nav when clicking outside
  $(document).click(function (e) {
    if (!$(e.target).closest(".mobile_nav").length) {
      mobileNavItems.removeClass("active");
    }
  });

  // Prevent mobile nav from interfering with scrolling
  mobileNavItems.on("scroll touchmove", function (e) {
    e.stopPropagation();
  });

  // Mobile nav item click should close the menu
  $(".mobile_nav_items a").click(function () {
    mobileNavItems.removeClass("active");
  });
});
