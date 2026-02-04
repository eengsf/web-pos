<?php
include '../config.php';

if (isset($_POST['kabkota_kode'])) {

    $kabkota_kode = $_POST['kabkota_kode'];
    $selected = $_POST['selected'] ?? ''; // untuk form edit

    $sql = "SELECT kecamatan_kode, kecamatan_nama 
            FROM m_kecamatan 
            WHERE kabkota_kode = ?
            ORDER BY kecamatan_nama ASC";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $kabkota_kode);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<option value="">-- Pilih Kecamatan --</option>';

    while ($row = $result->fetch_assoc()) {
        $sel = ($row['kecamatan_kode'] == $selected) ? 'selected' : '';
        echo '<option value="'.$row['kecamatan_kode'].'" '.$sel.'>'
                .$row['kecamatan_nama'].
             '</option>';
    }
}
