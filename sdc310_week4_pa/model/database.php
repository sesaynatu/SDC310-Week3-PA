
<?php
// SDC310 Week 4 Performance Assessment
// Model: Connect to the MySQL products database

function get_db_conn()
{
    // Load database settings from a private local file
    $config = require __DIR__ . '/db_config.php';

    $conn = mysqli_connect(
        $config['hostname'],
        $config['username'],
        $config['password'],
        $config['dbname']
    );

    if (!$conn) {
        die("Database connection failed.");
    }

    return $conn;
}
?>
