<?php
include '../config.php';

if (isset($_POST['provinsi_kode'])) {

    $provinsi_kode = $_POST['provinsi_kode'];
    $selected = $_POST['selected'] ?? ''; // untuk edit

    $sql = "SELECT kabkota_kode, kabkota_nama 
            FROM m_kabkota 
            WHERE provinsi_kode = ?
            ORDER BY kabkota_nama ASC";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $provinsi_kode);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<option value="">-- Pilih Kabupaten/Kota --</option>';

    while ($row = $result->fetch_assoc()) {
        $sel = ($row['kabkota_kode'] == $selected) ? 'selected' : '';
        echo '<option value="'.$row['kabkota_kode'].'" '.$sel.'>'
                .$row['kabkota_nama'].
             '</option>';
    }
}
