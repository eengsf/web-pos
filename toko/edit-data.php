<?php 
// Ambil ID dari URL
$id = isset($_GET['v']) ? intval($_GET['v']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href = '{$base_url}toko';</script>";
    exit;
}


// Ambil data lama
$stmt = $con->prepare("SELECT *  FROM toko WHERE id_toko = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}toko';</script>";
    exit;
}

$sql_provinsi = "SELECT * FROM m_provinsi ORDER BY provinsi_kode ASC";
$result_provinsi = $con->query($sql_provinsi);

$result_provinsi2 = $con->query($sql_provinsi);

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_toko         = $_POST['nama_toko'];
    $alamat_toko         = $_POST['alamat_toko'];
    $provinsi_toko         = $_POST['provinsi_toko'];
    $kabkota_toko         = $_POST['kabkota_toko'];
    $kecamatan_toko         = $_POST['kecamatan_toko'];
    $kelurahan_toko         = $_POST['kelurahan_toko'];
    $telepon_toko         = $_POST['telepon_toko'];
    $deskripsi_toko         = $_POST['deskripsi_toko'];
    
    $stmt = $con->prepare("UPDATE toko SET nama_toko = ?, alamat_toko = ?, provinsi_toko = ? , kabkota_toko = ? , kecamatan_toko = ? , kelurahan_toko = ? , telepon_toko = ? , deskripsi_toko = ? WHERE id_toko = ?");
    $stmt->bind_param("ssssssssi", 
        $nama_toko, 
        $alamat_toko,
        $provinsi_toko, 
        $kabkota_toko,
        $kecamatan_toko, 
        $kelurahan_toko,
        $telepon_toko, 
        $deskripsi_toko,
        $id
    );
    if ($stmt->execute()) {
            echo "
                <script>
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data berhasil diubah.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '{$base_url}toko/edit?v=' + encodeURIComponent('{$id}');
                    });
                </script>";
        } else {
            echo "
                <script>
                    Swal.fire({
                        title: 'Oops!',
                        text: 'Gagal mengubah data:.'". $stmt->error.",
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '{$base_url}toko/edit?v=' + encodeURIComponent('{$id}');
                    });
                </script>";
        }

    $stmt->close();
}

?>