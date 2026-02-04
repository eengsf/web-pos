<?php 


$sql_prov = "SELECT * FROM m_provinsi ORDER BY provinsi_nama ASC";
$result_prov = $con->query($sql_prov);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode         = 'STR'.date('ymdhis');
    $nama         = $_POST['nama'];
    $alamat         = $_POST['alamat'];
    $provinsi         = $_POST['provinsi'];
    $kabkota         = $_POST['kabkota'];
    $kecamatan         = $_POST['kecamatan'];
    $kelurahan         = $_POST['kelurahan'];
    $deskripsi_toko         = $_POST['deskripsi_toko'];
    $telepon_toko         = $_POST['telepon_toko'];

    $query = "INSERT INTO toko (
        kode_toko, nama_toko, deskripsi_toko, alamat_toko, provinsi_toko, kabkota_toko, kecamatan_toko, kelurahan_toko, telepon_toko
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($query);
    $stmt->bind_param(
        "ssssssssi",
        $kode, $nama, $deskripsi_toko, $alamat, $provinsi, $kabkota, $kecamatan, $kelurahan, $telepon_toko
    );
    if ($stmt->execute()) {
        echo "
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data berhasil ditambahkan.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '{$base_url}toko/tambah';
                });
            </script>";
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }
    $con->close();
}

?>