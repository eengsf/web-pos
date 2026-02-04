<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}

require '../config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_transaksi_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Kode Transaksi</th>
        <th>Tanggal</th>
        <th>Toko / Cabang</th>
        <th>Customer</th>
        <th>Email</th>
        <th>No Telepon</th>
        <th>Total Transaksi</th>
        <th>Cashback</th>
        <th>Total Bayar</th>
      </tr>";

if (!empty($search)) {
    $sql = "SELECT A.*, 
                   B.nama, B.email, B.no_telepon, B.kode,
                   C.nama_toko
            FROM transaksi A
            LEFT JOIN customer B ON A.customer_id = B.id_customer
            LEFT JOIN toko C ON A.toko_kode = C.kode_toko
            WHERE (A.kode_transaksi LIKE ? 
                OR B.nama LIKE ? 
                OR B.email LIKE ? 
                OR A.status_transaksi LIKE ? 
                OR B.kode LIKE ? 
                OR C.nama_toko LIKE ? 
                OR A.tanggal LIKE ?)
            AND A.status_transaksi = 'Y'
            ORDER BY A.id_transaksi DESC";
    $stmt = $con->prepare($sql);
    $like = "%{$search}%";
    $stmt->bind_param("sssssss", $like, $like, $like, $like, $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT A.*, 
                   B.nama, B.email, B.no_telepon, B.kode,
                   C.nama_toko
            FROM transaksi A
            LEFT JOIN customer B ON A.customer_id = B.id_customer
            LEFT JOIN toko C ON A.toko_kode = C.kode_toko
            WHERE A.status_transaksi = 'Y'
            ORDER BY A.id_transaksi DESC";
    $result = $con->query($sql);
}

$i = 1;
while ($row = $result->fetch_assoc()) {

    $customer = !empty($row['customer_id'])
        ? $row['nama'] . ' (' . $row['kode'] . ')'
        : 'UMUM';

    echo "<tr>";
    echo "<td>{$i}</td>";
    echo "<td>{$row['kode_transaksi']}</td>";
    echo "<td>{$row['tanggal']}</td>";
    echo "<td>{$row['nama_toko']}</td>";
    echo "<td>{$customer}</td>";
    echo "<td>{$row['email']}</td>";
    echo "<td>{$row['no_telepon']}</td>";
    echo "<td>{$row['total']}</td>";
    echo "<td>{$row['cashback']}</td>";
    echo "<td>{$row['total_bayar']}</td>";
    echo "</tr>";

    $i++;
}

echo "</table>";
exit;
