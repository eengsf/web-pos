<?php
session_start();
include '../config.php';

$toko_kode = $_SESSION['toko_kode'];
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$limit = 9;
$offset = ($page - 1) * $limit;

/* WHERE */
$where = " WHERE toko_kode = ?";
$params = [$toko_kode];
$types  = "s";

if (strlen($search) >= 3) {
    $where .= " AND nama LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

/* TOTAL */
$sqlCount = "SELECT COUNT(*) total FROM produk $where";
$stmt = $con->prepare($sqlCount);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$total = $result->fetch_assoc()['total'];
$stmt->close();

/* DATA */
$sql = "SELECT id_produk, nama, harga, stok, satuan, foto
        FROM produk
        $where
        ORDER BY nama ASC
        LIMIT ? OFFSET ?";

$params2 = array_merge($params, [$limit, $offset]);
$types2  = $types . "ii";

$stmt = $con->prepare($sql);
$stmt->bind_param($types2, ...$params2);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

$stmt->close();

echo json_encode([
    'data' => $data,
    'total' => $total,
    'page' => $page,
    'pages' => ceil($total / $limit)
]);
