<?php
session_start();
header('Content-Type: application/json');
require_once '../config.php';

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
   PREPARE STATEMENT
================================ */
$cek = $con->prepare(
    "SELECT id_user FROM user WHERE toko_kode = ?"
);

$insert = $con->prepare(
    "INSERT INTO user 
     (toko_kode, username, nama, role, password)
     VALUES (?, ?, ?, ?, ?)"
);

$totalInsert = 0;
$totalSkip   = 0;

/* ===============================
   LOOP TOKO → GENERATE USER
================================ */
while ($toko = $qToko->fetch_assoc()) {

    $kodeToko = trim($toko['kode_toko']);

    if ($kodeToko === '') {
        continue;
    }

    // cek apakah user untuk toko ini sudah ada
    $cek->bind_param("s", $kodeToko);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        $totalSkip++;
        continue;
    }

    // generate data user
    $username = 'kasir_' . strtolower($kodeToko);
    $nama     = 'Kasir ' . strtoupper($kodeToko);
    $role     = 'KSR';
    $pass = $kodeToko.'2026';

    // password default
    $passwordHash = password_hash($pass, PASSWORD_DEFAULT);

    // insert user
    $insert->bind_param(
        "sssss",
        $kodeToko,
        $username,
        $nama,
        $role,
        $passwordHash
    );

    if ($insert->execute()) {
        $totalInsert++;
    }
}

/* ===============================
   RESPONSE
================================ */
echo json_encode([
    'status'  => 'success',
    'message' => 'Generate user dari toko selesai',
    'result'  => [
        'inserted' => $totalInsert,
        'skipped'  => $totalSkip
    ]
]);
