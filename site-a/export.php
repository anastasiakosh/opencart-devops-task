<?php
header('Content-Type: application/json');
$mysqli = new mysqli("db_a", "root", "root", "opencart_a");
$result = $mysqli->query("SELECT product_id, model, price, quantity FROM oc_product");
$products = [];
while($row = $result->fetch_assoc()) {
    $products[] = $row;
}
echo json_encode($products);