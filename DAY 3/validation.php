
<?php
// get the request method
if ($_SERVER["REQUEST_METHOD"] == "GET") {

    if (isset($_GET["student_name"]) && !empty($_GET["student_name"])) {

        $search_name = $_GET["student_name"];

        echo "<h2 style='color:green'>STUDENT SEARCH SUCCESSFUL</h2>";
        echo "Welcome, " . htmlspecialchars($search_name);

    } else {

        echo "<p style='color:red'>Student Name is required</p>";
    }

}

//post request method

elseif ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_name = $_POST["student_name"] ?? "";
    $email = $_POST["email"] ?? "";
    $phone = $_POST["phone"] ?? "";

    $error = [];

    // Student Name Validation
    if (empty(trim($student_name))) {
        $error[] = "Student Name is required";
    }

    // Email Validation
    if (empty($email)) {
        $error[] = "Email is required";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Enter a valid email address";
    }

    // Phone Validation
    if (empty($phone)) {
        $error[] = "Phone number is required";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $error[] = "Phone number must be 10 digits";
    }

    // Display Validation Errors
    if (!empty($error)) {

        echo "<h2 style='color:red'>VALIDATION ERROR</h2>";

        foreach ($error as $err) {
            echo "<p style='color:red'>";
            echo htmlspecialchars($err);
            echo "</p>";
        }

        echo "<a href='registration.php'>Go Back</a>";

    }

    // Registration Successful
    else {

        echo "<h2 style='color:green'>REGISTRATION SUCCESSFUL</h2>";

        echo "Welcome, " . htmlspecialchars($student_name);
        echo "<br>Email: " . htmlspecialchars($email);
        echo "<br>Phone: " . htmlspecialchars($phone);

        echo "<br><a href='registration.php'>Go Back</a>";

    }

}
else {

    echo "Invalid request";

}
?>