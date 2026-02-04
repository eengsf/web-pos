<?php
session_start();
header('Content-Type: application/json');
require_once '../config.php';

// if (empty($_SESSION['user_id'])) {
//     echo json_encode([
//         'status' => 'error',
//         'message' => 'Session habis'
//     ]);
//     exit;
// }

/* ===============================
   AMBIL DATA PRODUK
================================ */
$qProduk = $con->query("
    SELECT 
        id_produk,
        toko_kode,
        kode
    FROM produk
    WHERE toko_kode IS NOT NULL
      AND kode IS NOT NULL
");

if ($qProduk->num_rows === 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data produk kosong'
    ]);
    exit;
}

/* ===============================
   PREPARE STATEMENT UPDATE
================================ */
$update = $con->prepare("
    UPDATE produk SET
        stok = ?,
        harga = ?,
        updated_at = NOW()
    WHERE id_produk = ?
");

$totalUpdate = 0;
$errorLog    = [];

/* ===============================
   LOOP PRODUK → API PRICE
================================ */
while ($row = $qProduk->fetch_assoc()) {

    $idProduk = $row['id_produk'];
    $whid     = $row['toko_kode'];
    $itemid   = $row['kode'];

    $apiUrl = 'https://bmp.my.id/bk/api/get_price.php'
            . '?whid=' . urlencode($whid)
            . '&itemid=' . urlencode($itemid);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_SSL_VERIFYPEER => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        $errorLog[] = "Gagal API price WHID {$whid} ITEM {$itemid}";
        continue;
    }

    $data = json_decode($response, true);

    if (!is_array($data) || !isset($data['price'])) {
        $errorLog[] = "Response tidak valid WHID {$whid} ITEM {$itemid}";
        continue;
    }

    $stok  = (int)($data['qty'] ?? 0);
    $harga = (int)($data['price'] ?? 0);

    $update->bind_param(
        "iii",
        $stok,
        $harga,
        $idProduk
    );

    if ($update->execute()) {
        $totalUpdate++;
    }
}

/* ===============================
   RESPONSE
================================ */
echo json_encode([
    'status'  => 'success',
    'message' => 'Update stok & harga produk selesai',
    'result'  => [
        'updated' => $totalUpdate
    ],
    'errors' => $errorLog
]);
