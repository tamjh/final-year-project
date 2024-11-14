$(document).ready(function() {
  const navButton = $('.mobile_nav .nav_bar .nav_btn');
  const sidebar = $('.sidebar');
  const checkbox = $('#check');

  // Function to set the sidebar state immediately without animation
  function setSidebarState(state) {
      if (state === 'open') {
          sidebar.addClass('open');
          checkbox.prop('checked', true);  // Ensure checkbox reflects state
      } else {
          sidebar.removeClass('open');
          checkbox.prop('checked', false);  // Ensure checkbox reflects state
      }
  }

  // On page load, check the stored state of the sidebar (in sessionStorage)
  if (sessionStorage.getItem('sidebarState') === 'open') {
      setSidebarState('open'); // Set sidebar to open immediately
  } else {
      setSidebarState('closed'); // Set sidebar to closed immediately
  }

  // Toggle mobile navigation menu on button click
  navButton.click(function() {
      $('.mobile_nav_items').toggleClass('active');
  });

  // Update sidebar state when the checkbox is toggled
  checkbox.change(function() {
      if (this.checked) {
          sessionStorage.setItem('sidebarState', 'open');
          setSidebarState('open'); // Apply the open state with animation
      } else {
          sessionStorage.setItem('sidebarState', 'closed');
          setSidebarState('closed'); // Apply the closed state with animation
      }
  });
});
