
<?php
// SDC310 Week 4 Performance Assessment
// Controller: Manage product information

require_once __DIR__ . '/../model/products_db.php';

// Retrieve products from the Model
function get_products()
{
    $products = get_all_products();

    return $products;
}
?>
