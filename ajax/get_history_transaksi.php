<?php
require '../config.php';
session_start();
$toko_kode = $_SESSION['toko_kode'];

$data = [];

if (!empty($toko_kode)) {
    $sql = "SELECT kode_transaksi, tanggal, total, cashback, total_bayar
            FROM transaksi
            WHERE toko_kode = ?
              AND status_transaksi = 'Y'
            ORDER BY id_transaksi DESC
            LIMIT 20";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $toko_kode);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode([
    'status' => count($data) ? 'ok' : 'empty',
    'data' => $data
]);
