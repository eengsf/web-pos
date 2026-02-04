<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'db_umkmgoku';

$domain = 'http://localhost:8080/';
$base_url = 'umkmgoku/';

$con = new mysqli($host, $user, $password, $database);

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}
$sql_app = "SELECT * FROM app_settings WHERE id = 1";
$result_app = $con->query($sql_app);
$app = $result_app->fetch_assoc();

$sql_distributor = "SELECT * FROM app_distributor ORDER BY urutan ASC";
$result_dis = $con->query($sql_distributor);

$sql_sales = "SELECT * FROM app_after_sales WHERE jenis = 'left' ORDER BY urutan ASC";
$result_sales = $con->query($sql_sales);

$sql_sales2 = "SELECT * FROM app_after_sales WHERE jenis = 'right' ORDER BY urutan ASC";
$result_sales2 = $con->query($sql_sales2);

$sql_client = "SELECT * FROM app_client ORDER BY urutan ASC";
$result_client = $con->query($sql_client);

$sql_supply = "SELECT * FROM app_supply ORDER BY urutan ASC";
$result_supply = $con->query($sql_supply);

$sql_field_kategori = "SELECT * FROM app_kategori_field ORDER BY urutan_kategori ASC";
$result_kategori = $con->query($sql_field_kategori);


// Ambil IP user
function getUserIP() {
	if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
	elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
	else return $_SERVER['REMOTE_ADDR'];
}

$ip = getUserIP();

// // Hitung jumlah total item (quantity) dalam cart user ini
// $stmt = $con->prepare("SELECT SUM(quantity) as total_items FROM cart WHERE ip_address = ? AND status = 'N' AND quantity > 0");
// $stmt->bind_param("s", $ip);
// $stmt->execute();
// $result = $stmt->get_result();
// $data = $result->fetch_assoc();
// $totalItems = $data['total_items'] ?? 0;
?>
