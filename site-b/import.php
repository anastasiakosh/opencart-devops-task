<?php
$json = file_get_contents('http://web_a/export.php');
$products = json_decode($json, true);
$mysqli = new mysqli("db_b", "root", "root", "opencart_b");

foreach($products as $p) {
    $id = (int)$p['product_id'];
    $qty = (int)$p['quantity'];
    $mysqli->query("UPDATE oc_product SET quantity = $qty WHERE product_id = $id");
}
echo "Sync complete.";