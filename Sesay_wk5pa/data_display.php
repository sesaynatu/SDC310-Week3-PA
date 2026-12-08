
<?php
// Taphanatu Sesay
// SDC310 - Week 5 Performance Assessment
// Retrieve the name from a cookie and DOB from a session.

// Start the session before displaying HTML.
session_start();

// Retrieve stored values.
$name = $_COOKIE['student_name'] ?? 'No name stored';
$dob = $_SESSION['date_of_birth'] ?? 'No date of birth stored';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Taphanatu Sesay Wk 5 Performance Assessment</title>
</head>
<body>
    <h2>Stored Information</h2>

    <p>
        <strong>Name:</strong>
        <?= htmlspecialchars($name) ?>
    </p>

    <p>
        <strong>Date of Birth:</strong>
        <?= htmlspecialchars($dob) ?>
    </p>

    <br>

    <a href="data_entry.php">Back to Data Entry Page</a>
</body>
</html>
