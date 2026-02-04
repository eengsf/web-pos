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
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}kasir';</script>";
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kode_transaksi = $_POST['trx_id'];
    $toko_kode      = $_POST['trx_toko'];
    $customer_id    = $_POST['customer_id'] ?: NULL;
    $pakai_poin        = $_POST['pakai_poin'];
    $poin_dipakai          = $_POST['poin_dipakai'];
    $cart           = json_decode($_POST['cart_json'], true);

    if (empty($cart)) {
        die('Cart kosong');
    }

    $con->begin_transaction();

    try {
        $sts = 'Y';
        $total_bayar = 
        $sqlTrx = "UPDATE transaksi 
                        SET status_transaksi = ?, cashback = ?, total_bayar = total - ?
                        WHERE kode_transaksi = ?";
            $stmtTrx = $con->prepare($sqlTrx);
            $stmtTrx->bind_param("siis", $sts, $poin_dipakai, $poin_dipakai, $kode_transaksi);
            $stmtTrx->execute();

        if ($pakai_poin == 1 && $customer_id) {
            $sqlPoin = "UPDATE customer 
                        SET poin_cashback = poin_cashback - ?
                        WHERE id_customer = ?";
            $stmtPoin = $con->prepare($sqlPoin);
            $stmtPoin->bind_param("ii", $poin_dipakai, $customer_id);
            $stmtPoin->execute();
        }

        if ($pakai_poin == 0) {
            $stmtTotal = $con->prepare("SELECT total FROM transaksi WHERE kode_transaksi = ?");
            $stmtTotal->bind_param("s", $kode_transaksi);
            $stmtTotal->execute();
            $resTotal = $stmtTotal->get_result()->fetch_assoc();
            $total_transaksi = (int)$resTotal['total'];
            $poin_plus = floor($total_transaksi * 0.01);

            $sqlPoin = "UPDATE customer 
                        SET poin_cashback = poin_cashback + ?
                        WHERE id_customer = ?";
            $stmtPoin = $con->prepare($sqlPoin);
            $stmtPoin->bind_param("ii", $poin_plus, $customer_id);
            $stmtPoin->execute();
        }
        

        $con->commit();

        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Transaksi berhasil disimpan'
            }).then(() => {
                window.location.href = '{$base_url}kasir/invoice?v=".$kode_transaksi."';
            });
        </script>";

    } catch (Exception $e) {
        $con->rollback();
        echo 'Gagal transaksi: ' . $e->getMessage();
    }
}



?>