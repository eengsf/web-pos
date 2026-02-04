<?php
session_start();
include '../../config.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan.";
    exit;
}

$id = (int)$_GET['id'];

$stmt = $con->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: index?hapus=success");
} else {
    echo "Gagal menghapus data.";
}
?>
