<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'pos_db';

$domain = 'http://localhost:8080/';
$base_url = 'web-pos/';
$asset_url = '';
$path_ajax = 'web-pos/';

$con = new mysqli($host, $user, $password, $database);

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}
$id_config_setting = 1;
$stmt_con = $con->prepare("SELECT * FROM perusahaan WHERE id_perusahaan = ?");
$stmt_con->bind_param("i", $id_config_setting);
$stmt_con->execute();
$result_con = $stmt_con->get_result();
$data_config = $result_con->fetch_assoc();
$app = $data_config;
$user_id = $_SESSION['user_id'] ?? 0;

$notif_count = 0;



function cekAksesMenu(mysqli $con, string $slug_menu): bool
{
    if (empty($_SESSION['role'])) { return false; }
    $role = $_SESSION['role'];
    $sql = "SELECT 1 FROM m_menu WHERE kode = ? AND kode_role = ? LIMIT 1";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ss", $slug_menu, $role);
    $stmt->execute();
    $stmt->store_result();
    return $stmt->num_rows > 0;
}

?>
