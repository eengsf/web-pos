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
   AMBIL DATA KATEGORI
================================ */
$qKategori = $con->query("
    SELECT 
        kode_toko,
        kode,
        id_kategori
    FROM kategori
    WHERE kode IS NOT NULL
      AND kode_toko IS NOT NULL
");

if ($qKategori->num_rows === 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data kategori kosong'
    ]);
    exit;
}

/* ===============================
   PREPARE DB STATEMENT
================================ */
$cek = $con->prepare(
    "SELECT id_produk FROM produk
     WHERE toko_kode = ? 
       AND kode = ?"
);

$insert = $con->prepare(
    "INSERT INTO produk
     (toko_kode, sub_kategori_id, kategori_id, kode, nama, stok, pid)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$totalInsert = 0;
$totalSkip   = 0;
$errorLog    = [];

/* ===============================
   LOOP KATEGORI → API ITEM
================================ */
while ($kat = $qKategori->fetch_assoc()) {

    $whid    = $kat['kode_toko'];
    $itgrpid = $kat['kode'];
    $katid = $kat['id_kategori'];

    $apiUrl = 'https://bmp.my.id/bk/api/get_item.php'
            . '?whid=' . urlencode($whid)
            . '&itgrpid=' . urlencode($itgrpid);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $apiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        $errorLog[] = "Gagal API item WHID {$whid} - {$itgrpid}";
        continue;
    }

    $items = json_decode($response, true);

    if (!is_array($items)) {
        $errorLog[] = "Response item tidak valid WHID {$whid} - {$itgrpid}";
        continue;
    }

    foreach ($items as $row) {

        $kodeProduk = trim($row['itemid'] ?? '');
        $namaProduk = trim($row['itemdesc'] ?? '');
        $stok       = (int)($row['qty'] ?? 0);

        if ($kodeProduk === '') {
            continue;
        }

        // cek duplikat
        $cek->bind_param("ss", $whid, $kodeProduk);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $totalSkip++;
            continue;
        }

        // insert
        $insert->bind_param(
            "siissis",
            $whid,
            $katid,
            $katid,
            $kodeProduk,
            $namaProduk,
            $stok,
            $kodeProduk
        );

        if ($insert->execute()) {
            $totalInsert++;
        }
    }
}

/* ===============================
   RESPONSE
================================ */
echo json_encode([
    'status'  => 'success',
    'message' => 'Sinkronisasi produk selesai',
    'result'  => [
        'inserted' => $totalInsert,
        'skipped'  => $totalSkip
    ],
    'errors' => $errorLog
]);
