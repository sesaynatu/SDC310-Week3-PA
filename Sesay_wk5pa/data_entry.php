
<?php
// Taphanatu Sesay
// SDC310 - Week 5 Performance Assessment
// Store the name in a cookie and date of birth in a session.

// Start the session before displaying HTML.
session_start();

// Retrieve previously saved information.
$name = $_COOKIE['student_name'] ?? '';
$dob = $_SESSION['date_of_birth'] ?? '';

// Process the submitted form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $dob = $_POST['dob'] ?? '';

    // Store the name in a cookie for one hour.
    setcookie('student_name', $name, [
        'expires' => time() + 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // Store the date of birth in the session.
    $_SESSION['date_of_birth'] = $dob;

    // Redirect so the new cookie is available on the next request.
    header('Location: data_entry.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Taphanatu Sesay Wk 5 Performance Assessment</title>
</head>
<body>
    <h2>Enter Your Information</h2>

    <form method="POST">
        <p>
            Name:
            <input type="text" name="name"
                value="<?= htmlspecialchars($name) ?>" required>
        </p>

        <p>
            Date of Birth:
            <input type="date" name="dob"
                value="<?= htmlspecialchars($dob) ?>" required>
        </p>

        <input type="submit" value="Submit">
    </form>

    <br>

    <a href="data_display.php">Show Stored Information</a>
</body>
</html>
