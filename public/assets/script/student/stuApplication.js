$(document).on("click", "#pending-btn", function (event) {
  event.stopPropagation(); // Prevents the event from bubbling up to the <a> tag
  event.preventDefault(); // Prevents default navigation behavior
});
