<?php
// Registration form page. PHP is used so this file can run on a PHP server.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <main class="page-wrap">
        <section class="form-card">
            <div class="form-heading">
                <span class="eyebrow">ONLINE PORTAL</span>
                <h1>Registration Form</h1>
                <p>Complete the form below to submit your application.</p>
            </div>

            <form id="registrationForm" action="process.php" method="POST" novalidate>
                <h2 class="section-title">Personal Information</h2>
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="full_name">Full Name <span>*</span></label>
                        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" maxlength="80" required>
                        <small class="error" id="full_name_error"></small>
                    </div>

                    <div class="form-group">
                        <label for="dob">Date of Birth <span>*</span></label>
                        <input type="date" id="dob" name="dob" required>
                        <small class="error" id="dob_error"></small>
                    </div>

                    <div class="form-group">
                        <label>Gender <span>*</span></label>
                        <div class="radio-row">
                            <label class="choice"><input type="radio" name="gender" value="Male"> Male</label>
                            <label class="choice"><input type="radio" name="gender" value="Female"> Female</label>
                            <label class="choice"><input type="radio" name="gender" value="Other"> Other</label>
                        </div>
                        <small class="error" id="gender_error"></small>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span>*</span></label>
                        <input type="email" id="email" name="email" placeholder="name@example.com" maxlength="120" required>
                        <small class="error" id="email_error"></small>
                    </div>

                    <div class="form-group">
                        <label for="mobile">Mobile Number <span>*</span></label>
                        <input type="tel" id="mobile" name="mobile" placeholder="10-digit mobile number" maxlength="10" required>
                        <small class="error" id="mobile_error"></small>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Address <span>*</span></label>
                        <textarea id="address" name="address" rows="3" maxlength="300" placeholder="Enter your full address" required></textarea>
                        <small class="error" id="address_error"></small>
                    </div>
                </div>

                <h2 class="section-title">Educational Information</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="college">College Name <span>*</span></label>
                        <input type="text" id="college" name="college" maxlength="120" placeholder="Enter college name" required>
                        <small class="error" id="college_error"></small>
                    </div>

                    <div class="form-group">
                        <label for="university">University Name <span>*</span></label>
                        <input type="text" id="university" name="university" maxlength="120" placeholder="Enter university name" required>
                        <small class="error" id="university_error"></small>
                    </div>

                    <div class="form-group">
                        <label for="course">Course / Branch <span>*</span></label>
                        <input type="text" id="course" name="course" maxlength="100" placeholder="e.g. Computer Science and Engineering" required>
                        <small class="error" id="course_error"></small>
                    </div>

                    <div class="form-group">
                        <label for="semester">Current Semester <span>*</span></label>
                        <select id="semester" name="semester" required>
                            <option value="">Select semester</option>
                            <option>1st Semester</option><option>2nd Semester</option>
                            <option>3rd Semester</option><option>4th Semester</option>
                            <option>5th Semester</option><option>6th Semester</option>
                            <option>7th Semester</option><option>8th Semester</option>
                        </select>
                        <small class="error" id="semester_error"></small>
                    </div>
                </div>

                <h2 class="section-title">Additional Information</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="hobbies">Hobbies</label>
                        <input type="text" id="hobbies" name="hobbies" maxlength="200" placeholder="e.g. Reading, travelling">
                    </div>

                    <div class="form-group">
                        <label for="skills">Skills</label>
                        <input type="text" id="skills" name="skills" maxlength="200" placeholder="e.g. HTML, C, communication">
                    </div>

                    <div class="form-group">
                        <label for="password">Create Password <span>*</span></label>
                        <input type="password" id="password" name="password" minlength="8" maxlength="72" placeholder="At least 8 characters" required>
                        <small class="error" id="password_error"></small>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password <span>*</span></label>
                        <input type="password" id="confirm_password" name="confirm_password" minlength="8" maxlength="72" placeholder="Re-enter password" required>
                        <small class="error" id="confirm_password_error"></small>
                    </div>
                </div>

                <p class="required-note"><span>*</span> Required fields</p>
                <div class="button-row">
                    <button type="reset" class="btn btn-reset">Reset Form</button>
                    <button type="submit" class="btn btn-submit">Submit Application <span aria-hidden="true">→</span></button>
                </div>
                <p class="privacy-note">Your password is used only for this form demonstration and is never displayed on the result page.</p>
            </form>
        </section>
        <footer>Online Registration Portal &copy; <?php echo date("Y"); ?></footer>
    </main>
</body>
</html>
