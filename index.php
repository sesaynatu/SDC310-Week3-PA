<?php
// SDC310 Week 3 Performance Assessment
// Connect to the MySQL database

$hostname = "localhost";
$username = "root";
$password = "";
$dbname = "sdc310_wk3pa";

$conn = mysqli_connect($hostname, $username, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
// Default values for editing a record
$editId = 0;
$editName = "";
$editDob = "";
$editColor = "";
$editPlace = "";
$editNickname = "";
$isEditing = false;

// Retrieve the selected record for editing
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit"])) {

    $editId = (int) ($_POST["id"] ?? 0);

    $sql = "SELECT * FROM personal_info WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $editId);
    mysqli_stmt_execute($stmt);

    $editResult = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($editResult)) {
        $editName = $row["name"];
        $editDob = $row["date_of_birth"];
        $editColor = $row["favorite_color"];
        $editPlace = $row["favorite_place"];
        $editNickname = $row["nickname"];
        $isEditing = true;
    }

    mysqli_stmt_close($stmt);
}
// Update an existing personal information record
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {

    $id = (int) ($_POST["id"] ?? 0);
    $name = trim($_POST["name"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $color = trim($_POST["color"] ?? "");
    $place = trim($_POST["place"] ?? "");
    $nickname = trim($_POST["nickname"] ?? "");

    if ($id > 0 && $name !== "" && $dob !== ""
        && $color !== "" && $place !== "" && $nickname !== "") {

        $sql = "UPDATE personal_info
                SET name = ?, date_of_birth = ?, favorite_color = ?,
                    favorite_place = ?, nickname = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "sssssi",
            $name, $dob, $color, $place, $nickname, $id
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: index.php");
        exit;
    }
}
// Delete a selected personal information record
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
    $id = (int) ($_POST["id"] ?? 0);

    if ($id > 0) {
        $sql = "DELETE FROM personal_info WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: index.php");
        exit;
    }
}
// Add a new personal information record
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add"])) {

    $name = trim($_POST["name"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $color = trim($_POST["color"] ?? "");
    $place = trim($_POST["place"] ?? "");
    $nickname = trim($_POST["nickname"] ?? "");

    if ($name !== "" && $dob !== "" && $color !== ""
        && $place !== "" && $nickname !== "") {

        $sql = "INSERT INTO personal_info
                (name, date_of_birth, favorite_color, favorite_place, nickname)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $name,
            $dob,
            $color,
            $place,
            $nickname
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: index.php");
        exit;
    }
}
// Retrieve all saved personal information
$sql = "SELECT * FROM personal_info ORDER BY id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Unable to retrieve records: " . mysqli_error($conn));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taphanatu Sesay Wk 3 Performance Assessment</title>
</head>
<body>
<h1>Taphanatu Sesay Wk 3 Performance Assessment</h1>

<form method="POST">
    <label for="name">Enter your name:</label>
    <input type="text" id="name" name="name"
       value="<?= htmlspecialchars($editName, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>

    <label for="dob">Enter your date of birth:</label>
    <input type="date" id="dob" name="dob"
        value="<?= htmlspecialchars($editDob, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>

    <label for="color">Enter your favorite color:</label>
    <input type="text" id="color" name="color"
       value="<?= htmlspecialchars($editColor, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>

    <label for="place">Enter your favorite place to visit:</label>
    <input type="text" id="place" name="place"
       value="<?= htmlspecialchars($editPlace, ENT_QUOTES, 'UTF-8') ?>">
    <br><br>
<label for="nickname">Enter your nickname:</label>
    <input type="text" id="nickname" name="nickname"
       value="<?= htmlspecialchars($editNickname, ENT_QUOTES, 'UTF-8') ?>">
    
    <br><br>

    <input type="hidden" name="id" value="<?= htmlspecialchars($editId) ?>">

<?php if ($isEditing): ?>
    <input type="submit" name="update" value="Update Information">
<?php else: ?>
    <input type="submit" name="add" value="Add Information">
<?php endif; ?>
</form>
<h2>Saved Personal Information</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Date of Birth</th>
        <th>Favorite Color</th>
        <th>Favorite Place</th>
        <th>Nickname</th>
        <th>Edit</th>
<th>Delete</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['date_of_birth']) ?></td>
        <td><?= htmlspecialchars($row['favorite_color']) ?></td>
        <td><?= htmlspecialchars($row['favorite_place']) ?></td>
        <td><?= htmlspecialchars($row['nickname']) ?></td>

        <td>
            <form method="POST">
                <input type="hidden" name="id"
                       value="<?= htmlspecialchars($row['id']) ?>">
                <button type="submit" name="edit">Edit</button>
            </form>
        </td>

        <td>
            <form method="POST"
                  onsubmit="return confirm('Delete this record?');">
                <input type="hidden" name="id"
                       value="<?= htmlspecialchars($row['id']) ?>">
                <button type="submit" name="delete">Delete</button>
            </form>
        </td>
    </tr>
<?php endwhile; ?>
</table>
</body>
</html>