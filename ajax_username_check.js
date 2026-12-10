/* Implemented by: Yahiat Lydia */
$(document).ready(function () {
    $("#username").on("keyup blur", function () {
        const username = $(this).val().trim();
        const feedback = $("#username-feedback");

        if (username.length === 0) {
            feedback.text("");
            return;
        }

        $.ajax({
            url: "check_username.php",
            type: "POST",
            data: { username: username },
            dataType: "json",
            success: function (response) {
                if (response.exists) {
                    feedback.text("Username is already taken.").css("color", "red");
                } else {
                    feedback.text("Username is available.").css("color", "green");
                }
            },
            error: function () {
                feedback.text("Unable to verify username right now.").css("color", "orange");
            }
        });
    });
});