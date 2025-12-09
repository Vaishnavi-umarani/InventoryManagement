<?php
require '../db.php';
include '../header.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $stmt = $pdo->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
    $stmt->execute([$name,$desc,$id]);
    echo "<p style='color:green'>Category updated successfully!</p>";
}
?>
<div class="container">
<h2>Edit Category</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?= $category['name'] ?>" required><br>
    Description: <input type="text" name="description" value="<?= $category['description'] ?>"><br>
    <input type="submit" name="submit" value="Update Category">
</form>
<?php include '../footer.php'; ?>
</div>
