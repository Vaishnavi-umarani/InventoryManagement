<?php
require '../db.php';
include '../header.php';

$ledger = $pdo->query("
    SELECT sm.*, p.name as product_name, p.sku
    FROM stock_movements sm
    JOIN products p ON sm.product_id=p.id
    ORDER BY sm.created_at DESC
")->fetchAll();

echo "<div class='container'><h2>Stock Ledger</h2>";
echo "<table border='1'><tr>
<th>Date</th><th>Product</th><th>SKU</th><th>IN</th><th>OUT</th><th>Previous Qty</th><th>New Qty</th><th>Reference</th><th>Remarks</th></tr>";

foreach($ledger as $l){
    echo "<tr>
    <td>{$l['created_at']}</td>
    <td>{$l['product_name']}</td>
    <td>{$l['sku']}</td>
    <td>".($l['movement_type']=='IN'?$l['quantity']:'')."</td>
    <td>".($l['movement_type']=='OUT'?$l['quantity']:'')."</td>
    <td>{$l['previous_qty']}</td>
    <td>{$l['new_qty']}</td>
    <td>{$l['reference']}</td>
    <td>{$l['remarks']}</td>
    </tr>";
}
echo "</table></div>";
include '../footer.php';
?>
