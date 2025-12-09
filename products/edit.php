<?php
require '../db.php';
include '../header.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if(isset($_POST['submit'])){
    $sku = $_POST['sku'];
    $name = $_POST['name'];
    $hsn = $_POST['hsn_code'];
    $price = $_POST['price'];
    $cat = $_POST['category_id'];
    $min_stock = $_POST['min_stock'];
    $stmt = $pdo->prepare("UPDATE products SET sku=?, name=?, hsn_code=?, price=?, category_id=?, min_stock=? WHERE id=?");
    $stmt->execute([$sku,$name,$hsn,$price,$cat,$min_stock,$id]);
    echo "<p style='color:green'>Product updated successfully!</p>";
}
?>
<div class="container">
<h2>Edit Product</h2>
<form method="post">
    SKU: <input type="text" name="sku" value="<?= $product['sku'] ?>" required><br>
    Name: <input type="text" name="name" value="<?= $product['name'] ?>" required><br>
    HSN Code: <input type="text" name="hsn_code" value="<?= $product['hsn_code'] ?>"><br>
    Price: <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required><br>
    Category: <select name="category_id">
        <?php foreach($categories as $c) {
            $sel = $c['id']==$product['category_id']?'selected':'';
            echo "<option value='{$c['id']}' $sel>{$c['name']}</option>";
        } ?>
    </select><br>
    Minimum Stock: <input type="number" name="min_stock" value="<?= $product['min_stock'] ?>"><br>
    <input type="submit" name="submit" value="Update Product">
</form>
<?php include '../footer.php'; ?>
</div>
