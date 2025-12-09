<?php
require '../db.php';
include '../header.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?,?)");
    $stmt->execute([$name,$desc]);
    echo "<p style='color:green'>Category added successfully!</p>";
}
?>
<div class="container">
<h2>Add Category</h2>
<form method="post">
    Name: <input type="text" name="name" required><br>
    Description: <input type="text" name="description"><br>
    <input type="submit" name="submit" value="Add Category">
</form>
<?php include '../footer.php'; ?>
</div>
