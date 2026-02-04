<?php
include '../config.php';

$sql = "SELECT id_customer, nama, no_telepon
        FROM customer
        ORDER BY nama ASC";

$result = $con->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id'   => $row['id_customer'],
        'text' => $row['nama'] . 
                  (!empty($row['no_telepon']) ? ' (' . $row['no_telepon'] . ')' : '')
    ];
}

echo json_encode($data);
