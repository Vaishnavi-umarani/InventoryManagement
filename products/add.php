<?php
require '../db.php';
include '../header.php';

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if(isset($_POST['submit'])){
    $sku = $_POST['sku'];
    $name = $_POST['name'];
    $hsn = $_POST['hsn_code'];
    $price = $_POST['price'];
    $cat = $_POST['category_id'];
    $min_stock = $_POST['min_stock'];

    $stmt = $pdo->prepare("INSERT INTO products (sku,name,hsn_code,price,category_id,min_stock) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$sku,$name,$hsn,$price,$cat,$min_stock]);
    echo "<p style='color:green'>Product added successfully!</p>";
}
?>
<div class="container">
<h2>Add Product</h2>
<form method="post">
    SKU: <input type="text" name="sku" required><br>
    Name: <input type="text" name="name" required><br>
    HSN Code: <input type="text" name="hsn_code"><br>
    Price: <input type="number" step="0.01" name="price" required><br>
    Category: <select name="category_id">
        <?php foreach($categories as $c) echo "<option value='{$c['id']}'>{$c['name']}</option>"; ?>
    </select><br>
    Minimum Stock: <input type="number" name="min_stock" value="0"><br>
    <input type="submit" name="submit" value="Add Product">
</form>
<?php include '../footer.php'; ?>
</div>
