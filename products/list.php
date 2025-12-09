<?php
require '../db.php';
include '../header.php';
$products = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id")->fetchAll();
echo "<div class='container'><h2>Products</h2><a href='add.php'>Add New</a><table><tr>
<th>SKU</th><th>Name</th><th>Category</th><th>Price</th><th>Min Stock</th><th>Action</th></tr>";
foreach($products as $p){
    echo "<tr>
    <td>{$p['sku']}</td>
    <td>{$p['name']}</td>
    <td>{$p['category_name']}</td>
    <td>{$p['price']}</td>
    <td>{$p['min_stock']}</td>
    <td><a class='btn' href='edit.php?id={$p['id']}'>Edit</a></td>
    </tr>";
}
echo "</table></div>";
include '../footer.php';
?>
