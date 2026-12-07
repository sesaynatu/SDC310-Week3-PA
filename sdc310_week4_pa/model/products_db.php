
<?php
// SDC310 Week 4 Performance Assessment
// Model: Retrieve products from the database

require_once __DIR__ . '/database.php';

// Retrieve all product records
function get_all_products()
{
    // Connect to MySQL
    $conn = get_db_conn();

    // Retrieve products in product number order
    $sql = "SELECT ProductNo, Name, Type
            FROM products
            ORDER BY ProductNo";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die("Unable to retrieve products.");
    }

    // Convert the results into an array
    $products = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // Close the connection
    mysqli_free_result($result);
    mysqli_close($conn);

    return $products;
}
?>
