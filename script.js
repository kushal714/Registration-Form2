$(document).ready(function () {
    // Set the maximum date of birth to today.
    const today = new Date().toISOString().split("T")[0];
    $("#dob").attr("max", today);

    // Remove an error message as the user edits that field.
    $("input, textarea, select").on("input change", function () {
        const fieldId = $(this).attr("id");
        if (fieldId) {
            $("#" + fieldId + "_error").text("");
        }
    });

    $("#registrationForm").on("reset", function () {
        $(".error").text("");
    });

    $("#registrationForm").on("submit", function (event) {
        let valid = true;

        $(".error").text("");

        function showError(id, message) {
            $("#" + id + "_error").text(message);
            valid = false;
        }

        const fullName = $("#full_name").val().trim();
        const dob = $("#dob").val();
        const gender = $("input[name='gender']:checked").val();
        const email = $("#email").val().trim();
        const mobile = $("#mobile").val().trim();
        const address = $("#address").val().trim();
        const college = $("#college").val().trim();
        const university = $("#university").val().trim();
        const course = $("#course").val().trim();
        const semester = $("#semester").val();
        const password = $("#password").val();
        const confirmPassword = $("#confirm_password").val();

        if (fullName.length < 2) showError("full_name", "Please enter your full name (at least 2 characters).");
        if (!dob) {
            showError("dob", "Please select your date of birth.");
        } else if (dob > today) {
            showError("dob", "Date of birth cannot be in the future.");
        }
        if (!gender) showError("gender", "Please select your gender.");
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) showError("email", "Please enter a valid email address.");
        if (!/^[6-9][0-9]{9}$/.test(mobile)) showError("mobile", "Enter a valid 10-digit Indian mobile number.");
        if (address.length < 5) showError("address", "Please enter your complete address.");
        if (college.length < 2) showError("college", "Please enter your college name.");
        if (university.length < 2) showError("university", "Please enter your university name.");
        if (course.length < 2) showError("course", "Please enter your course or branch.");
        if (!semester) showError("semester", "Please select your current semester.");
        if (password.length < 8) showError("password", "Password must contain at least 8 characters.");
        if (confirmPassword !== password || confirmPassword === "") {
            showError("confirm_password", "The passwords do not match.");
        }

        if (!valid) {
            event.preventDefault();
            const firstError = $(".error").filter(function () {
                return $(this).text() !== "";
            }).first();
            if (firstError.length) {
                $("html, body").animate({
                    scrollTop: firstError.closest(".form-group").offset().top - 25
                }, 300);
            }
        }
    });
});
