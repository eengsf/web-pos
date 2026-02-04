<?php
require_once '../config.php';

$barcode = $_GET['barcode'] ?? '';
// var_dump($barcode);die();
$sql = "SELECT 
            id_produk,
            nama,
            harga
        FROM produk
        WHERE barcode = ?
        LIMIT 1";

$stmt = $con->prepare($sql);
$stmt->bind_param("s", $barcode);
$stmt->execute();
$result = $stmt->get_result();

echo json_encode($result->fetch_assoc());
