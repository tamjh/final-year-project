$(document).ready(function() {
    // Toggle for the main password field
    $('#toggle-password').click(function() {
        const pwd = $('#password');
        if (pwd.attr('type') === 'password') {
            pwd.attr('type', 'text');
            $(this).removeClass('fa-eye-slash').addClass('fa-eye');
        } else {
            pwd.attr('type', 'password');
            $(this).removeClass('fa-eye').addClass('fa-eye-slash');
        }
    });

    // Toggle for the re-password field
    $('#toggle-repassword').click(function() {
        const repwd = $('#repassword');
        if (repwd.attr('type') === 'password') {
            repwd.attr('type', 'text');
            $(this).removeClass('fa-eye-slash').addClass('fa-eye');
        } else {
            repwd.attr('type', 'password');
            $(this).removeClass('fa-eye').addClass('fa-eye-slash');
        }
    });
});
