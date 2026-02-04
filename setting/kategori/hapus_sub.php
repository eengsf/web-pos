<?php
session_start();
include '../../config.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan.";
    exit;
}

$id = (int)$_GET['id'];
$id2 = (int)$_GET['id2'];

$stmt = $con->prepare("DELETE FROM sub_kategori WHERE id_sub_kategori = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: edit?v=$id2&hapus=success");
} else {
    echo "Gagal menghapus data.";
}
?>
