<?php
session_start();
header('Content-Type: application/json');
require_once '../config.php';

/* ===============================
   AMBIL PRODUK BARCODE NULL
================================ */
$qProduk = $con->query("
    SELECT 
        id_produk
    FROM produk
    WHERE barcode IS NULL
");

if ($qProduk->num_rows === 0) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Tidak ada produk yang perlu generate barcode',
        'result' => [
            'updated' => 0
        ]
    ]);
    exit;
}

/* ===============================
   PREPARE UPDATE
================================ */
$update = $con->prepare("
    UPDATE produk
    SET barcode = ?, updated_at = NOW()
    WHERE id_produk = ?
");

$totalUpdate = 0;
$errorLog    = [];

/* ===============================
   LOOP GENERATE BARCODE
================================ */
while ($row = $qProduk->fetch_assoc()) {

    $idProduk = (int)$row['id_produk'];

    // FORMAT BARCODE: PRD000123
    $barcode = 'PRD' . str_pad($idProduk, 6, '0', STR_PAD_LEFT);

    $update->bind_param("si", $barcode, $idProduk);

    if ($update->execute()) {
        $totalUpdate++;
    } else {
        $errorLog[] = "Gagal update barcode ID {$idProduk}";
    }
}

/* ===============================
   RESPONSE
================================ */
echo json_encode([
    'status'  => 'success',
    'message' => 'Generate barcode produk selesai',
    'result'  => [
        'updated' => $totalUpdate
    ],
    'errors' => $errorLog
]);
