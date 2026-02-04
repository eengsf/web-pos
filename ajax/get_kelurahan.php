<?php
include '../config.php';

if (isset($_POST['kecamatan_kode'])) {

    $kecamatan_kode = $_POST['kecamatan_kode'];
    $selected = $_POST['selected'] ?? ''; // untuk form edit

    $sql = "SELECT kelurahan_kode, kelurahan_nama 
            FROM m_kelurahan 
            WHERE kecamatan_kode = ?
            ORDER BY kelurahan_nama ASC";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $kecamatan_kode);
    $stmt->execute();
    $result = $stmt->get_result();

    echo '<option value="">-- Pilih Kelurahan --</option>';

    while ($row = $result->fetch_assoc()) {
        $sel = ($row['kelurahan_kode'] == $selected) ? 'selected' : '';
        echo '<option value="'.$row['kelurahan_kode'].'" '.$sel.'>'
                .$row['kelurahan_nama'].
             '</option>';
    }
}
