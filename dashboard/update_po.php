<?php
include '../config.php';

if(!isset($_GET['id_po'])){
    header("Location: index.php");
    exit;
}

$id_po = (int)$_GET['id_po'];

// Ambil data PO
$q = $con->prepare("
    SELECT po.produk_id, po.jumlah
    FROM produk_po po
    WHERE po.id_produk_po = ? AND po.status = 'Menunggu'
");
$q->bind_param("i", $id_po);
$q->execute();
$data = $q->get_result()->fetch_assoc();
$q->close();

if(!$data){
    header("Location: index.php?po=failed");
    exit;
}

// Update stok produk
$updateStok = $con->prepare("
    UPDATE produk
    SET stok = stok + ?
    WHERE id_produk = ?
");
$updateStok->bind_param("ii", $data['jumlah'], $data['produk_id']);
$updateStok->execute();
$updateStok->close();

// Update status PO
$updatePO = $con->prepare("
    UPDATE produk_po
    SET status = 'Diterima'
    WHERE id_produk_po = ?
");
$updatePO->bind_param("i", $id_po);
$updatePO->execute();
$updatePO->close();

// Redirect sukses
header("Location: index.php?po=received");
exit;
