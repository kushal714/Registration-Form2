<?php
// Receives the form using POST, validates it again on the server,
// and displays the submitted details only when validation succeeds.

function clean_value(string $key): string {
    return trim((string)($_POST[$key] ?? ""));
}

function display_value(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$fullName = clean_value("full_name");
$dob = clean_value("dob");
$gender = clean_value("gender");
$email = clean_value("email");
$mobile = clean_value("mobile");
$address = clean_value("address");
$college = clean_value("college");
$university = clean_value("university");
$course = clean_value("course");
$semester = clean_value("semester");
$hobbies = clean_value("hobbies");
$skills = clean_value("skills");
$password = (string)($_POST["password"] ?? "");
$confirmPassword = (string)($_POST["confirm_password"] ?? "");

$errors = [];

if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 80) $errors[] = "Enter a name between 2 and 80 characters.";
if ($dob === "" || $dob > date("Y-m-d")) $errors[] = "Enter a valid date of birth.";
if (!in_array($gender, ["Male", "Female", "Other"], true)) $errors[] = "Select a valid gender.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $errors[] = "Enter a valid email address.";
if (!preg_match("/^[6-9][0-9]{9}$/", $mobile)) $errors[] = "Enter a valid 10-digit Indian mobile number.";
if (mb_strlen($address) < 5 || mb_strlen($address) > 300) $errors[] = "Enter an address between 5 and 300 characters.";
if (mb_strlen($college) < 2 || mb_strlen($college) > 120) $errors[] = "Enter a valid college name.";
if (mb_strlen($university) < 2 || mb_strlen($university) > 120) $errors[] = "Enter a valid university name.";
if (mb_strlen($course) < 2 || mb_strlen($course) > 100) $errors[] = "Enter a valid course or branch.";
$allowedSemesters = ["1st Semester", "2nd Semester", "3rd Semester", "4th Semester", "5th Semester", "6th Semester", "7th Semester", "8th Semester"];
if (!in_array($semester, $allowedSemesters, true)) $errors[] = "Select a valid semester.";
if (mb_strlen($hobbies) > 200 || mb_strlen($skills) > 200) $errors[] = "Hobbies and skills must each be 200 characters or fewer.";
if (strlen($password) < 8 || strlen($password) > 72) $errors[] = "Password must contain between 8 and 72 characters.";
if (!hash_equals($password, $confirmPassword)) $errors[] = "The passwords do not match.";

if ($errors) {
    http_response_code(400);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrap">
        <section class="result-card">
            <?php if ($errors): ?>
                <h1>Registration Could Not Be Completed</h1>
                <div class="error-list" style="color: crimson; line-height: 1.8;">
                    <p>Please return to the form and correct the following:</p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo display_value($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="result-actions">
                    <a class="btn btn-submit" href="index.php" style="text-decoration:none;">Back to Form</a>
                </div>
            <?php else: ?>
                <div class="success-banner">✓ Registration Successful!</div>
                <h1>Application Details</h1>
                <p class="result-intro">Your submitted information is displayed below.</p>

                <table class="details-table">
                    <tr><th>Full Name</th><td><?php echo display_value($fullName); ?></td></tr>
                    <tr><th>Date of Birth</th><td><?php echo display_value($dob); ?></td></tr>
                    <tr><th>Gender</th><td><?php echo display_value($gender); ?></td></tr>
                    <tr><th>Email Address</th><td><?php echo display_value($email); ?></td></tr>
                    <tr><th>Mobile Number</th><td><?php echo display_value($mobile); ?></td></tr>
                    <tr><th>Address</th><td><?php echo nl2br(display_value($address)); ?></td></tr>
                    <tr><th>College Name</th><td><?php echo display_value($college); ?></td></tr>
                    <tr><th>University Name</th><td><?php echo display_value($university); ?></td></tr>
                    <tr><th>Course / Branch</th><td><?php echo display_value($course); ?></td></tr>
                    <tr><th>Current Semester</th><td><?php echo display_value($semester); ?></td></tr>
                    <tr><th>Hobbies</th><td><?php echo display_value($hobbies !== "" ? $hobbies : "Not provided"); ?></td></tr>
                    <tr><th>Skills</th><td><?php echo display_value($skills !== "" ? $skills : "Not provided"); ?></td></tr>
                </table>

                <p class="privacy-note">For privacy, your password is not displayed or saved by this demonstration application.</p>
                <div class="result-actions">
                    <a class="btn btn-submit" href="index.php" style="text-decoration:none;">Submit Another Application</a>
                    <button class="btn btn-reset" onclick="window.print()" type="button">Print Details</button>
                </div>
            <?php endif; ?>
        </section>
        <footer>Online Registration Portal &copy; <?php echo date("Y"); ?></footer>
    </main>
</body>
</html>
