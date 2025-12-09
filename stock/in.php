<?php
require '../db.php';
include '../header.php';

if(isset($_POST['submit'])){
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $reference = $_POST['reference'];
    $remarks = $_POST['remarks'];

    $stmt = $pdo->prepare("SELECT SUM(CASE WHEN movement_type='IN' THEN quantity ELSE -quantity END) as stock FROM stock_movements WHERE product_id=?");
    $stmt->execute([$product_id]);
    $current_qty = $stmt->fetchColumn();
    if ($current_qty == NULL) {
        $current_qty = 0;
    }
    $new_qty = $current_qty + $quantity;

    $stmt = $pdo->prepare("INSERT INTO stock_movements (product_id, movement_type, quantity, previous_qty, new_qty, reference, remarks) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$product_id, 'IN', $quantity, $current_qty, $new_qty, $reference, $remarks]);

    $stmt = $pdo->prepare("SELECT min_stock, name, sku FROM products WHERE id=?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if($new_qty < $product['min_stock']){
        echo "<p style='color:red'>Alert: Stock below minimum for {$product['name']} (SKU: {$product['sku']})</p>";
    }else{
        echo "<p style='color:green'>Stock added successfully!</p>";
    }
}

$products = $pdo->query("SELECT id,name FROM products")->fetchAll();
?>
<div class="container">
<h2>Stock IN</h2>
<form method="post">
    Product: <select name="product_id">
        <?php foreach($products as $p) echo "<option value='{$p['id']}'>{$p['name']}</option>"; ?>
    </select><br>
    Quantity: <input type="number" name="quantity" required><br>
    Reference: <input type="text" name="reference"><br>
    Remarks: <input type="text" name="remarks"><br>
    <input type="submit" name="submit" value="Add Stock">
</form>
<?php include '../footer.php'; ?>
</div>
