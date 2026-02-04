<?php
// session_start();
header('Content-Type: application/json');
require_once '../config.php';

// if (empty($_SESSION['user_id'])) {
//     echo json_encode([
//         'status' => 'error',
//         'message' => 'Session habis'
//     ]);
//     exit;
// }

$apiUrl = 'https://bmp.my.id/bk/api/get_whid.php';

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
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal menghubungi API gudang'
    ]);
    exit;
}

$dataApi = json_decode($response, true);

if (!is_array($dataApi)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Format response API tidak valid'
    ]);
    exit;
}

/* ===============================
   PREPARE STATEMENT
================================ */
$cek = $con->prepare("SELECT id_toko FROM toko WHERE kode_toko = ?");
$insert = $con->prepare(
    "INSERT INTO toko (kode_toko, nama_toko)
     VALUES (?, ?)"
);

$berhasil = 0;
$duplikat = 0;

foreach ($dataApi as $row) {

    $whid   = trim($row['whid'] ?? '');
    $whname = trim($row['whname'] ?? '');

    if ($whid === '' || $whname === '') {
        continue;
    }

    // Cek duplikat
    $cek->bind_param("s", $whid);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        $duplikat++;
        continue;
    }

    // Insert
    $insert->bind_param("ss", $whid, $whname);
    if ($insert->execute()) {
        $berhasil++;
    }
}

echo json_encode([
    'status'   => 'success',
    'message'  => 'Sinkronisasi gudang selesai',
    'result'   => [
        'inserted' => $berhasil,
        'skipped'  => $duplikat
    ]
]);
