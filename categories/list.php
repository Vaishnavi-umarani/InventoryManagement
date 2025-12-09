<?php
require '../db.php';
include '../header.php';
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
echo "<div class='container'><h2>Categories</h2><a href='add.php'>Add New</a><ul class='list'>";
foreach($categories as $c){
    echo "<li class='list-item'>{$c['name']} - <a class='btn' href='edit.php?id={$c['id']}'>Edit</a></li>";
}
echo "</ul></div>";
include '../footer.php';
?>
