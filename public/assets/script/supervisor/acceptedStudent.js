$(document).on("click", ".btnDialog", function () {
  const id = $(this).data("id");
  $("#dialog").dialogBox({
    // the width/height of the dialog box.
    width: 600,
    height: null,

    // enable adaptive content
    autoSize: true,

    // auto close after a timeout.
    // requires 'time' option
    autoHide: false,

    // timeout for auto close
    time: 3000,

    // z-index
    zIndex: 99999,

    // display a fullscreen mask layer
    hasMask: true,

    // display a close button
    hasClose: true,

    // display confirm/cancel buttons
    hasBtn: true,

    // confirm button text
    confirmValue: "Yes",

    // confirm callback
    confirm: function () {},

    // cancel button text
    cancelValue: "Back",

    // cancel callback
    cancel: function () {},

    // fade,newspaper,fall,scaled,flip-horizontal,flip-vertical,sign,
    effect: "",

    // the type of your dialog box
    // normal, error, correct (confirm dialog)
    type: "normal",

    // custom dialog title
    title: "Delete",

    // custom dialog content
    // strings or an exteral URL
    content: "Confirm remove student:  " + id + "?",

    // Callback functions
    callback: function () {},
    close: function () {},
  });
});
