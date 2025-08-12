<?php
    session_start();
    error_reporting(0);

    include('includes/dbconn.php');
    $conn = $mysqli;

    $programmes = [
        "Bachelor's Degree in Information Technology (BIT)" => "BIT",
        "Bachelor degree in Education with Mathematics and Information Technology (BEMIT)" => "BEMIT",
        "Bachelor's Degree in Civil and Railway Engineering (BCRE)" => "BCRE",
        "Bachelor's Degree in Aircraft Maintenance Engineering (BAME)" => "BAME",
        "Ordinary Diploma in Shipping and Port Logistics Operations (DSPLO)" => "DSPLO",
        "Ordinary Diploma in Accounting and Transport Finance (DATF)" => "DATF",
        "Diploma in Civil and Transportation Engineering (DCTE)" => "DCTE",
        "Diploma in Aircraft Maintenance Engineering (DAME)" => "DAME",
        "Bachelor Degree in Computer Science (BCS)" => "BCS",
        "Higher Diploma in Education with Mathematics and Information Technology (HDEMIT)" => "HDEMIT",
        "Higher Diploma in Education with Mathematics and Economics (HDEME)" => "HDEME",
        "Higher Diploma in Civil and Railway Engineering (HDCRE)" => "HDCRE",
        "Bachelor Degree in Education with Mathematics and Geography (BEMG)" => "BEMG",
        "Higher Diploma in Education with Mathematics and Geography (HDEMG)" => "HDEMG",
        "Higher Diploma in Shipping and Port Logistics Management (HDSPLM)" => "HDSPLM",
        "Higher Diploma in Information Technology (HDIT)" => "HDIT",
        "Bachelor's Degree in Shipping and Port Logistics Management (BSPLM)" => "BSPLM",
        "Higher Diploma in Computer Science (HDCS)" => "HDCS",
        "Higher Diploma in Accounting and Transport Finance (HDATF)" => "HDATF",
        "Bachelor's Degree in Accounting and Transport Finance (BATF)" => "BATF",
        "Ordinary Diploma in Pipework, Oil and Gas Engineering (DPOGE)" => "DPOGE",
        "Ordinary Diploma in Library Information Studies. (DLIM)" => "DLIM",
        "Ordinary Diploma in Auto-Electrical and Electronics Engineering (DAEEE)" => "DAEEE",
        "Ordinary Diploma In Information Technology (DIT)" => "DIT",
        "Higher Diploma in Naval Architecture and Marine Engineering (HDNAME)" => "HDNAME",
        "Hachelor's Degree in Naval Architecture and Marine Engineering (BNAME)" => "BNAME",
        "Ordinary Diploma in Automobile Engineering and Locomotive Technology (DAELT)" => "DAELT",
        "Ordinary Diploma in Mechanical Engineering with Railway Vehicle Technology (DMERVT)" => "DMERVT",
        "Ordinary Diploma in Logistics and Transport Management (DLTM)" => "DLTM",
        "Ordinary Diploma in Business Administration (DBA)" => "DBA",
        "Ordinary Diploma in Clearing and Forwarding (DCF)" => "DCF",
        "Ordinary Diploma in Human Resources Management (DHRM)" => "DHRM",
        "Higher Diploma in Automobile Engineering (HDAE)" => "HDAE",
        "Ordinary Diploma in Road and Railway Transport Logistics Operations (DRRTLO)" => "DRRTLO",
        "Ordinary Diploma in Marketing and Public Relations (DMPR)" => "DMPR",
        "Higher Diploma in Mechanical Engineering (HDME)" => "HDME",
        "Bachelor's Degree in Automobile Engineering (BAE)" => "BAE",
        "Ordinary Diploma in Procurement and Logistics Management (DPLM)" => "DPLM",
        "Bachelor's Degree in Mechanical Engineering (BME)" => "BME",
        "Higher Diploma in Logistics and Transport Management (HDLTAM)" => "HDLTAM",
        "Higher Diploma in Procurement and Logistics Management (HDPLM)" => "HDPLM",
        "Higher Diploma in Road and Railway Transport Logistics Management (HDRRTLM)" => "HDRRTLM",
        "Higher Diploma in Human Resource Management (HDHRM)" => "HDHRM",
        "Bachelor's Degree in Logistics and Transport Management (BLTM)" => "BLTM",
        "Higher Diploma in Marketing and Public Relations (HDMPR)" => "HDMPR",
        "Higher Diploma in Business Administration (HDBA)" => "HDBA",
        "Bachelor's Degree in Procurement and Logistics Management (BPLM)" => "BPLM",
        "Bachelor's Degree in Road and Railway Transport Logistics Management (BDRRTLM)" => "BDRRTLM",
        "Bachelor's Degree in Human Resource Management (BHRM)" => "BHRM",
        "Bachelor's Degree in Marketing and Public Relations (BMPR)" => "BMPR",
        "Bachelor's Degree in Business Administration (BBA)" => "BBA",
    ];

    if(isset($_POST['register'])){
        $fname         = $_POST['firstname'];
        $mname         = $_POST['middlename'];
        $lname         = $_POST['lastname'];
        $admission_no  = $_POST['admission_no']; // Sasa inachukuliwa kutoka POST
        $contact       = $_POST['contact'];
        $gender        = $_POST['gender'];
        $category      = $_POST['category'];
        $s_programme   = $_POST['programme_name'];
        $email         = $_POST['email'];
        $password      = $_POST['password'];
        $password      = md5($password);

        $upic          = $_FILES["student_picture"]["name"];
        $target_dir    = "student/uploads-photo/";
        $target_file   = $target_dir . basename($upic);
        $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg","jpeg","png");

        $university_prefix_expected = "NIT";
        $current_year = date("Y");
        $programme_abbr_expected = isset($programmes[$s_programme]) ? $programmes[$s_programme] : null;

        // Validation for empty fields and picture
        if (empty($email) || empty($password) || empty($fname) || empty($mname) || empty($lname) || empty($gender) ||
            empty($category) || empty($s_programme) || empty($contact) || empty($upic) || empty($admission_no)) {
            $_SESSION['error'] = "Please fill all fields and upload a picture.";
            header("location: student-signup.php");
            exit();
        } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $_SESSION['error'] = "Sorry! Invalid Email Format. Please Try Again";
            header("location: student-signup.php");
            exit();
        } else if (!in_array($imageFileType,$allowed_extensions)) {
            $_SESSION['error'] = "Failed to upload Passport Size, Invalid File format. PNG, JPG and JPEG files format are allowed";
            header("location: student-signup.php");
            exit();
        } else if (!in_array($category, ['Degree', 'Diploma'])) { // Validate category to only allow Degree or Diploma
            $_SESSION['error'] = "Invalid category selected. Please choose either Degree or Diploma.";
            header("location: student-signup.php");
            exit();
        }
        else if (!array_key_exists($s_programme, $programmes)) {
            $_SESSION['error'] = "Invalid programme selected. Please choose from the list.";
            header("location: student-signup.php");
            exit();
        }

        // Validate admission_no format: NIT/ABBR/YYYY/NNN
        $admission_no_pattern = "/^NIT\/([A-Z0-9]+)\/(\d{4})\/(\d+)$/";
        if (!preg_match($admission_no_pattern, $admission_no, $matches)) {
            $_SESSION['error'] = "Invalid Admission Number format. Expected: NIT/PROGRAMME_ABBR/YYYY/NNN (e.g., NIT/BCS/2023/001)";
            header("location: student-signup.php");
            exit();
        }

        $programme_abbr_entered = $matches[1];
        $academic_year_entered = (int)$matches[2]; // Cast to integer for numerical comparison
        $sequential_number_entered = $matches[3];

        // Validate Programme Abbreviation match
        if ($programme_abbr_entered !== $programme_abbr_expected) {
            $_SESSION['error'] = "Admission Number programme abbreviation ('" . htmlspecialchars($programme_abbr_entered) . "') does not match the selected Programme's abbreviation ('" . htmlspecialchars($programme_abbr_expected) . "').";
            header("location: student-signup.php");
            exit();
        }

        // --- MODIFICATION START ---
        $minimum_allowed_year = 2022; // The earliest allowed academic year
        $current_calendar_year = (int)date("Y"); // Get current calendar year as integer

        if ($academic_year_entered < $minimum_allowed_year) {
            $_SESSION['error'] = "Admission Number year ('" . htmlspecialchars($academic_year_entered) . "') cannot be earlier than " . $minimum_allowed_year . ".";
            header("location: student-signup.php");
            exit();
        }

        if ($academic_year_entered > $current_calendar_year) {
            $_SESSION['error'] = "Admission Number year ('" . htmlspecialchars($academic_year_entered) . "') cannot be later than the current academic year ('" . htmlspecialchars($current_calendar_year) . "').";
            header("location: student-signup.php");
            exit();
        }
        // --- MODIFICATION END ---

        // Validate Contact Number (PHP side, as a double-check)
        if (!preg_match('/^255[67]\d{8}$/', $contact)) {
            $_SESSION['error'] = "Invalid Contact Number format. It should start with '255' followed by '6' or '7' and then 8 digits (e.g., 2557XXXXXXXX).";
            header("location: student-signup.php");
            exit();
        }

        // Proceed if all validations pass
        $check_email_query = $conn->prepare("SELECT * FROM userregistration WHERE email = ?");
        $check_email_query->bind_param('s', $email);
        $check_email_query->execute();
        $check_email_query->store_result();

        if ($check_email_query->num_rows > 0) {
            $_SESSION['error'] = "Sorry! Email Entered is already taken. Please Try another";
            header("location: student-signup.php");
            exit();
        } else {
            // Check if the entered admission number already exists
            $check_regno_query = $conn->prepare("SELECT * FROM userregistration WHERE regNo = ?");
            $check_regno_query->bind_param('s', $admission_no);
            $check_regno_query->execute();
            $check_regno_query->store_result();
            if ($check_regno_query->num_rows > 0) {
                   $_SESSION['error'] = "The Admission Number '" . htmlspecialchars($admission_no) . "' is already registered. Please use a different one or contact support.";
                   header("location: student-signup.php");
                   exit();
            }
            $check_regno_query->close();

            if (move_uploaded_file($_FILES['student_picture']['tmp_name'], $target_file)) {
                // Use the extracted academic_year_entered for the registration_year column
                $insert_query = $conn->prepare("INSERT INTO userregistration(firstName, middleName, lastName, regNo, registration_year, profile_photo, contactNo, gender, email, password, category, programme_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $insert_query->bind_param('ssssisssssss', $fname, $mname, $lname, $admission_no, $academic_year_entered, $upic, $contact, $gender, $email, $password, $category, $s_programme);
                $insert = $insert_query->execute();

                if ($insert) {
                    $_SESSION['success_registration'] = "Successfully registered as Student. Your Admission Number is: <strong>" . htmlspecialchars($admission_no) . "</strong>. Please use this as your username to Login.";
                    header("location: index.php");
                    exit();
                } else {
                    $_SESSION['error'] = "Something Went Wrong. Please Try Again: " . $conn->error;
                    header("location: student-signup.php");
                    exit();
                }
                $insert_query->close();
            } else {
                $_SESSION['error'] = "Failed to upload profile picture. Please try again.";
                header("location: student-signup.php");
                exit();
            }
        }
        $check_email_query->close();
    }
?>
<!DOCTYPE html>
<html dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="logo/logo.jpg">
    <title>NIT Student Accomodation System - Student Registration</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/index.css" rel="stylesheet">
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f0f8ff;
        }
        .auth-box {
            max-width: 800px;
            margin: 20px auto;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .error{ color: red; }
        .success{ color: green; }
        .warning { color: orange; } /* For medium password strength */
        /* Adjust Select2 width to fit Bootstrap form-control style */
        .select2-container .select2-selection--single {
            height: calc(1.5em + .75rem + 2px); /* Matches Bootstrap form-control height */
            padding: .375rem .75rem; /* Matches Bootstrap form-control padding */
            font-size: 1rem; /* Matches Bootstrap form-control font size */
            line-height: 1.5; /* Matches Bootstrap form-control line height */
            border-radius: .25rem; /* Matches Bootstrap form-control border radius */
            border: 1px solid #ced4da; /* Matches Bootstrap form-control border color */
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(1.5em + .75rem + 2px);
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: calc(1.5em + .75rem + 2px);
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="auth-wrapper d-flex no-block justify-content-center align-items-center position-relative">
            <div class="auth-box row">
                <div class="col-lg-12 col-md-12 bg-white">
                    <div class="p-3">
                        <div class="text-center">
                            <img src="logo/logo.jpg" width="70" alt="NIT Logo">
                        </div>
                        <h2 class="mt-3 text-center">Student Registration</h2>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger" role="alert"><?php echo $_SESSION['error']; ?></div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['success_registration'])): ?>
                            <div class="alert alert-success" role="alert"><?php echo $_SESSION['success_registration']; ?></div>
                            <?php unset($_SESSION['success_registration']); ?>
                        <?php endif; ?>

                        <form class="mt-4" method="POST" name="registration" onsubmit="return valid();" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="firstname">First Name</label>
                                        <input class="form-control" name="firstname" id="firstname" type="text" placeholder="Enter your Firstname" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="middlename">Middle Name</label>
                                        <input class="form-control" name="middlename" id="middlename" type="text" placeholder="Enter your Middlename" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="lastname">Last Name</label>
                                        <input class="form-control" name="lastname" id="lastname" type="text" placeholder="Enter your Lastname" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="admission_no">Admission Number</label>
                                        <input class="form-control" name="admission_no" id="admission_no" type="text" placeholder="e.g., NIT/BCS/2023/001" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="contact">Contact Number</label>
                                        <input class="form-control" name="contact" id="contact" type="text" placeholder="Eg. 255689099009" required>
                                        <span id="phone-message"></span>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="gender">Gender</label>
                                        <select class="form-control" name="gender" required>
                                            <option value="" selected disabled> ~~ Select one ~~ </option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="category">Category</label>
                                        <select class="form-control" name="category" required>
                                            <option value="" selected disabled> ~~ Select one ~~ </option>
                                            <option value="Degree">Degree</option>
                                            <option value="Diploma">Diploma</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="programme_name">Programme Name</label>
                                        <select class="form-control" name="programme_name" id="programme_name" required>
                                            <option value="" selected disabled> ~~ Select Programme ~~ </option>
                                            <?php
                                            foreach ($programmes as $full_name => $abbr) {
                                                echo "<option value=\"" . htmlspecialchars($full_name) . "\">" . htmlspecialchars($full_name) . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="email">Email</label>
                                        <input class="form-control" name="email" id="email" type="email" placeholder="Enter your email" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="student_picture">Passport Size Photo</label>
                                        <input class="form-control" name="student_picture" id="student_picture" type="file" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="password">Password</label>
                                        <input class="form-control" name="password" id="password" type="password" placeholder="Enter your password" required>
                                        <span id="password-strength-message"></span>
                                        <small class="form-text text-muted">Password should be at least 8 characters long, include uppercase, lowercase, numbers, and symbols.</small>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="text-dark" for="cpassword">Confirm Password</label>
                                        <input class="form-control" name="cpassword" id="cpassword" type="password" placeholder="Confirm your password" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg-12 text-center">
                                    <button type="submit" name="register" id="submit-btn" class="btn btn-block btn-dark mt-3">Register</button>
                                </div>
                                <div class="col-lg-12 mt-4 text-center">
                                    <p>Already have an account? <a href="index.php" class="text-info">Login Here</a></p>
                                    <p><a href="index.php" class="text-info">Back To Home</a></p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2 on the programme_name dropdown
            $('#programme_name').select2({
                placeholder: "Search for a Programme",
                allowClear: true
            });

            const phoneInput = document.getElementById('contact');
            const admissionNoInput = document.getElementById('admission_no');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('cpassword');
            const submitBtn = document.getElementById('submit-btn');
            const phoneMessage = document.getElementById('phone-message');
            const passwordStrengthMessage = document.getElementById('password-strength-message');

            function checkPhoneValidity(phone){
                // Regex: Starts with 255, followed by 6 or 7, then 8 more digits
                const pattern = /^255[67]\d{8}$/;
                let msg = '';
                if (phone.length > 0) {
                    if (pattern.test(phone)) {
                        msg = 'Valid phone number.';
                        phoneMessage.classList.remove('error');
                        phoneMessage.classList.add('success');
                    } else {
                        msg = 'Phone number must start with 255 and be 12 digits long (e.g., 2557XXXXXXXX).';
                        phoneMessage.classList.remove('success');
                        phoneMessage.classList.add('error');
                    }
                } else {
                    msg = '';
                    phoneMessage.className = '';
                }
                phoneMessage.textContent = msg;
                return pattern.test(phone);
            }

            function checkPasswordStrength(password) {
                let strength = 0;
                let message = '';
                let className = '';

                if (password.length >= 8) {
                    strength += 1;
                }
                if (password.match(/[a-z]/)) {
                    strength += 1;
                }
                if (password.match(/[A-Z]/)) {
                    strength += 1;
                }
                if (password.match(/\d/)) {
                    strength += 1;
                }
                if (password.match(/[^a-zA-Z\d]/)) {
                    strength += 1;
                }

                if (password.length === 0) {
                    message = '';
                    className = '';
                } else if (strength < 3) {
                    message = 'Weak password. Try adding more variety (uppercase, numbers, symbols).';
                    className = 'error';
                } else if (strength === 3 || strength === 4) {
                    message = 'Medium password. Consider making it stronger.';
                    className = 'warning';
                } else if (strength === 5) {
                    message = 'Strong password!';
                    className = 'success';
                }

                passwordStrengthMessage.textContent = message;
                passwordStrengthMessage.className = className;
                return strength;
            }


            function validateForm() {
                const form = document.forms.registration;
                let allFieldsFilled = true;
                const requiredInputs = ['firstname', 'middlename', 'lastname', 'admission_no', 'contact', 'email', 'password', 'cpassword', 'student_picture'];
                const requiredSelects = ['gender', 'category', 'programme_name'];

                for (const fieldName of requiredInputs) {
                    const field = form[fieldName];
                    if (field && field.value.trim() === '') {
                        allFieldsFilled = false;
                        break;
                    }
                }
                if (!allFieldsFilled) {
                    submitBtn.disabled = true;
                    return;
                }

                for (const fieldName of requiredSelects) {
                    const field = form[fieldName];
                    if (field && (field.value === '' || field.value === null)) {
                        allFieldsFilled = false;
                        break;
                    }
                }
                if (!allFieldsFilled) {
                    submitBtn.disabled = true;
                    return;
                }

                const passwordsMatch = (passwordInput.value === confirmPasswordInput.value);
                const isPhoneValid = checkPhoneValidity(phoneInput.value);
                const passwordStrength = checkPasswordStrength(passwordInput.value);
                const isPasswordStrongEnough = (passwordStrength >= 3); // Define what's "strong enough"

                // --- Client-side validation for admission number year ---
                const admissionNoValue = admissionNoInput.value;
                const admissionNoPattern = /^NIT\/([A-Z0-9]+)\/(\d{4})\/(\d+)$/;
                let isAdmissionYearValid = true;
                let admissionYearMessage = '';

                if (admissionNoPattern.test(admissionNoValue)) {
                    const matches = admissionNoValue.match(admissionNoPattern);
                    const academicYearEntered = parseInt(matches[2]);
                    const currentYear = new Date().getFullYear();
                    const minYear = 2022;

                    if (academicYearEntered < minYear) {
                        admissionYearMessage = `Admission year cannot be earlier than ${minYear}.`;
                        isAdmissionYearValid = false;
                    } else if (academicYearEntered > currentYear) {
                        admissionYearMessage = `Admission year cannot be later than the current year (${currentYear}).`;
                        isAdmissionYearValid = false;
                    }
                } else {
                    // This case is already handled by the server-side regex, but good to keep in mind
                    // if more robust client-side validation for the full pattern is needed.
                    admissionYearMessage = 'Invalid Admission Number format.';
                    isAdmissionYearValid = false;
                }

                // Display admission year validation message (add a span for it in HTML if needed)
                // For now, it will just disable the button if invalid.
                // You might want to add a <span> near admission_no input like for phone-message.
                // Example: <span id="admission-year-message" class="error"></span>
                const admissionYearDisplay = document.getElementById('admission-year-message');
                if (admissionYearDisplay) {
                    admissionYearDisplay.textContent = admissionYearMessage;
                    admissionYearDisplay.className = isAdmissionYearValid ? 'success' : 'error';
                }
                // --- End client-side validation for admission number year ---


                submitBtn.disabled = !(isPhoneValid && allFieldsFilled && passwordsMatch && isPasswordStrongEnough && isAdmissionYearValid);
            }

            // Event listeners for all relevant inputs
            const formElements = document.querySelectorAll('.form-control');
            formElements.forEach(element => {
                element.addEventListener('input', validateForm);
                element.addEventListener('change', validateForm);
            });

            // Specific event listener for Select2 change
            $('#programme_name').on('change', function() {
                validateForm();
            });

            // Event listener for password input to check strength
            passwordInput.addEventListener('input', validateForm);

            // Event listener for confirm password input
            confirmPasswordInput.addEventListener('input', function() {
                const password = passwordInput.value;
                const cpassword = confirmPasswordInput.value;
                if (password !== cpassword) {
                    confirmPasswordInput.setCustomValidity("Passwords do not match.");
                } else {
                    confirmPasswordInput.setCustomValidity("");
                }
                validateForm();
            });

            // Add event listener for admission_no input
            admissionNoInput.addEventListener('input', validateForm);


            // Initial check on load
            validateForm();
        });

        // This `valid()` function is called on form submission.
        // The client-side validation using `validateForm()` and `setCustomValidity`
        // provides real-time feedback and can prevent submission.
        // This `valid()` function acts as a final safeguard before PHP processing.
        function valid() {
            const password = document.registration.password.value;
            const cpassword = document.registration.cpassword.value;
            if (password !== cpassword) {
                alert("Password and Confirm Password fields do not match!");
                document.registration.cpassword.focus();
                return false;
            }
            return true;
        }
    </script>
</body>
</html>