<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current = $_POST["current_password"];
    $new = $_POST["new_password"];
    $retype = $_POST["retype_password"];

    $errors = [];

    // Validation A: New password ≠ Current password
    if ($current === $new) {
        $errors[] = "New Password should not be the same as the Current Password.";
    }

    // Validation B: New password == Retyped password
    if ($new !== $retype) {
        $errors[] = "New Password and Retyped Password do not match.";
    }

    // Output results
    if (empty($errors)) {
        echo "<h2>Password Changed Successfully!</h2>";
    } else {
        echo "<h2>Validation Errors:</h2><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul><a href='change_password.html'>Go Back</a>";
    }
}
?>
