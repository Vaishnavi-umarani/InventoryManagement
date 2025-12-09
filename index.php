<link rel="stylesheet" href="./assets/css/style.css">
<?php
require 'db.php';
include 'header.php';

$low_stock_products = $pdo->query("
    SELECT p.name, p.sku, 
        (SELECT SUM(CASE WHEN movement_type='IN' THEN quantity ELSE -quantity END) 
         FROM stock_movements WHERE product_id=p.id) as stock,
        p.min_stock
    FROM products p
    HAVING stock < min_stock
")->fetchAll();

echo "<div class='container'> <h2> Stock Alerts</h2>";
if($low_stock_products){
    foreach($low_stock_products as $p){
        echo "<p style='color:red'>{$p['name']} (SKU: {$p['sku']}) - Stock: {$p['stock']}, Minimum: {$p['min_stock']}</p>";
    }
}else{
    echo "<p>All stocks are sufficient.</p>";
}
echo "</div>";
include 'footer.php';
?>
