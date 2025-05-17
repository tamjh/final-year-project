$(document).ready(function () {
  const $searchInput = $("input[name='search_bar']");
  const $chatItems = $(".person");
  const $personGrp = $(".person-grp");
  const originalContent = $personGrp.html(); // Store original content

  $searchInput.on("input", function () {
    const searchTerm = $(this).val().toLowerCase().trim();
    let hasMatches = false;

    // Clear previous results
    $personGrp.html(originalContent);
    const $currentChatItems = $(".person");

    $currentChatItems.each(function () {
      const $chatItem = $(this);
      const chatName = $chatItem.find(".chat-name").text().toLowerCase();
      const isMatch = searchTerm === "" || chatName.includes(searchTerm);

      $chatItem.toggle(isMatch);
      hasMatches = hasMatches || isMatch;
    });

    if (!hasMatches && searchTerm !== "") {
      $personGrp.html('<p class="no-results">No matching chatrooms found</p>');
    }
  });
});
