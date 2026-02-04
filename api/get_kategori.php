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
   AMBIL DATA TOKO
================================ */
$qToko = $con->query("SELECT kode_toko FROM toko WHERE kode_toko IS NOT NULL");

if ($qToko->num_rows == 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Data toko kosong'
    ]);
    exit;
}

/* ===============================
   PREPARE STATEMENT DB
================================ */
$cek = $con->prepare(
    "SELECT id_kategori FROM kategori 
     WHERE kode_toko = ? AND kode = ?"
);

$insert = $con->prepare(
    "INSERT INTO kategori
     (kode_toko, kode, nama)
     VALUES (?, ?, ?)"
);

$totalInsert = 0;
$totalSkip   = 0;
$log         = [];

/* ===============================
   LOOP TOKO → API KATEGORI
================================ */
while ($toko = $qToko->fetch_assoc()) {
    $whid = $toko['kode_toko'];
    $apiUrl = 'https://bmp.my.id/bk/api/get_kategori.php?whid=' . urlencode($whid);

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
        $log[] = "Gagal API kategori WHID {$whid}";
        continue;
    }

    $dataApi = json_decode($response, true);

    if (!is_array($dataApi)) {
        $log[] = "Response tidak valid WHID {$whid}";
        continue;
    }

    foreach ($dataApi as $row) {

        $kodeKategori = trim($row['itgrpid'] ?? '');
        $namaKategori = trim($row['itgrpname'] ?? '');

        if ($kodeKategori === '' || $namaKategori === '') {
            continue;
        }

        // cek duplikat
        $cek->bind_param("ss", $whid, $kodeKategori);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $totalSkip++;
            continue;
        }

        // insert
        $insert->bind_param("sss", $whid, $kodeKategori, $namaKategori);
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
    'message' => 'Sinkronisasi kategori selesai',
    'result'  => [
        'inserted' => $totalInsert,
        'skipped'  => $totalSkip
    ],
    'log' => $log
]);
