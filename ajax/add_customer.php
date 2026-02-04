<?php
session_start();
header('Content-Type: application/json');
require_once '../config.php';

if (empty($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Session habis'
    ]);
    exit;
}

$nama       = trim($_POST['nama_customer'] ?? '');
$telepon    = trim($_POST['telepon_customer'] ?? '');
$email     = trim($_POST['email'] ?? '');
$alamat     = trim($_POST['alamat_customer'] ?? '');
$provinsi   = $_POST['provinsi'] ?? null;
$kabkota    = $_POST['kabkota'] ?? null;
$kecamatan  = $_POST['kecamatan'] ?? null;
$kelurahan  = $_POST['kelurahan'] ?? null;

if ($nama === '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Nama customer wajib diisi'
    ]);
    exit;
}

// Generate kode customer
$kode = 'CST' . date('ymdHis') . rand(10,99);

$sql = "INSERT INTO customer 
        (kode, nama, no_telepon, email, alamat, provinsi, kabkota, kecamatan, kelurahan, poin_cashback)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";

$stmt = $con->prepare($sql);
$stmt->bind_param(
    "sssssssss",
    $kode,
    $nama,
    $telepon,
    $email,
    $alamat,
    $provinsi,
    $kabkota,
    $kecamatan,
    $kelurahan
);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Customer berhasil ditambahkan',
        'data' => [
            'id'   => $stmt->insert_id,
            'kode' => $kode,
            'nama' => $nama
        ]
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal menyimpan customer'
    ]);
}
