<?php
include "dbconn.php";
header('Content-Type: application/json');

$barcode = $_POST['barcode'] ?? '';

if (!$barcode) {
    echo json_encode(['success' => false, 'error' => 'No barcode provided']);
    exit;
}

$stmt = "SELECT name, price FROM products WHERE barcode = '$barcode'";
$query = mysqli_query($conn,$stmt);
if($query){
    $product = mysqli_fetch_array($query);
    if ($product) {
        echo json_encode(['success' => true, 'product' => $product]);
    } else {
        echo json_encode(['success' => false]);
    }
}



