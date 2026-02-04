<?php 

$toko_kode = $_SESSION['toko_kode'];

$trx_id = $_GET['v'];
if(empty($trx_id)){
    header("Location: {$base_url}403"); exit;
}

$stmt = $con->prepare("SELECT * FROM transaksi WHERE kode_transaksi = ?");
$stmt->bind_param("s", $trx_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}transaksi';</script>";
    exit;
}

$sqlDetail = "SELECT transaksi_detail.*, produk.nama, produk.harga AS harga_produk 
              FROM transaksi_detail 
              LEFT JOIN produk ON produk.id_produk = transaksi_detail.produk_id
              WHERE transaksi_detail.kode_transaksi = ?
              ORDER BY transaksi_detail.id_transaksi_detail ASC";

$stmtP = $con->prepare($sqlDetail);
$stmtP->bind_param("s", $trx_id);
$stmtP->execute();
$detail_trx = $stmtP->get_result();

$toko_kode = $data['toko_kode'];
$stmtToko = $con->prepare("SELECT * FROM toko WHERE kode_toko = ?");
$stmtToko->bind_param("s", $toko_kode);
$stmtToko->execute();
$resultToko = $stmtToko->get_result();
$data_toko = $resultToko->fetch_assoc();

$id_customer = $data['customer_id'];
if(!empty($id_customer)){
    $stmtC = $con->prepare("SELECT * FROM customer WHERE id_customer = ?");
    $stmtC->bind_param("i", $id_customer);
    $stmtC->execute();
    $resultC = $stmtC->get_result();
    $cust = $resultC->fetch_assoc();

    $poin_cashback = $cust['poin_cashback'] ?? 0;
}else{
    $poin_cashback = 0;
}



$cart = [];
$grand_total = 0;

while ($row = $detail_trx->fetch_assoc()) {
    $cart[$row['produk_id']] = [
        'nama'     => $row['nama'],
        'harga'    => (int)$row['harga'],
        'qty'      => (int)$row['qty'],
        'subtotal' => (int)$row['subtotal']
    ];
    $grand_total += $row['subtotal'];
}




?>