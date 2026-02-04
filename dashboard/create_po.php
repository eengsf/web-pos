<?php
include '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(!empty($_POST['produk_id'])){
        foreach($_POST['produk_id'] as $id){
            $sql = $con->prepare("SELECT stok, minimal_stok FROM produk WHERE id_produk=?");
            $sql->bind_param("i", $id);
            $sql->execute();
            $res = $sql->get_result()->fetch_assoc();
            $sql->close();

            $jumlah_po = $_POST['jumlah_po'];
            if($jumlah_po > 0){
                $stmt = $con->prepare("
                    INSERT INTO produk_po (produk_id, jumlah, status)
                    VALUES (?, ?, 'Menunggu')
                ");
                $stmt->bind_param("ii", $id, $jumlah_po);
                $stmt->execute();
                $stmt->close();
            }
        }

        // REDIRECT DENGAN FLAG
        header("Location: index.php?po=success");
        exit;
    }else{
        header("Location: index.php?po=failed");
    }
    
}

/* PO satuan */
if(isset($_GET['produk_id'])){
    $id = (int)$_GET['produk_id'];
    $jumlah = (int)$_GET['jumlah'];

    if($jumlah > 0){
        $stmt = $con->prepare("
            INSERT INTO produk_po (produk_id, jumlah, status)
            VALUES (?, ?, 'Menunggu')
        ");
        $stmt->bind_param("ii", $id, $jumlah);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php?po=success");
    exit;
}
