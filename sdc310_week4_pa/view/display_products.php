
<?php
// SDC310 Week 4 Performance Assessment
// View: Display all products from the database

require_once __DIR__ . '/../controller/products_controller.php';

// Retrieve products through the controller
$products = get_products();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 4 PA - Taphanatu Sesay</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 750px;
        }

        th, td {
            border: 1px solid black;
            padding: 15px;
            text-align: center;
        }

        th {
            background-color: lightskyblue;
        }

        tr:nth-child(even) {
            background-color: whitesmoke;
        }

        tr:nth-child(odd) {
            background-color: lightgray;
        }
    </style>
</head>
<body>

    <h2>Current Products:</h2>

    <table>
        <tr>
            <th>Product #</th>
            <th>Name</th>
            <th>Type</th>
        </tr>

        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= htmlspecialchars((string)$product["ProductNo"]) ?></td>
            <td><?= htmlspecialchars((string)$product["Name"]) ?></td>
            <td><?= htmlspecialchars((string)$product["Type"]) ?></td>
        </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
