<?php 

// Ambil ID dari URL
$id = isset($_GET['v']) ? intval($_GET['v']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href = '{$base_url}produk';</script>";
    exit;
}

// Ambil data lama
$stmt = $con->prepare("SELECT produk.*, toko.nama_toko FROM produk LEFT JOIN toko ON produk.toko_kode = toko.kode_toko WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}kasir';</script>";
    exit;
}
if ($data['status_transaksi'] != 'N') {
    echo "<script>alert('Transaksi sudah selesai'); window.location.href = '{$base_url}kasir';</script>";
    exit;
}

$sql = "SELECT A.*,B.nama as nama_kategori FROM sub_kategori as A
		LEFT JOIN kategori AS B ON B.id_kategori = A.kategori_id
		ORDER BY nama_kategori ASC";
$result = $con->query($sql);

$sql_satuan = "SELECT * FROM m_satuan 
		ORDER BY id ASC";
$result_satuan = $con->query($sql_satuan);
// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama         = $_POST['nama'];
    $deskripsi         = $_POST['deskripsi'];
    $harga         = $_POST['harga'] ?? 0;
    $diskon         = $_POST['diskon'] ?? 0;
    $stok         = $_POST['stok'] ?? 0;
    $p_kat = explode('~',$_POST['kategori']);
    $kategori_id         = $p_kat[1];
    $sub_kategori_id         = $p_kat[0];
    $pid         = $_POST['pid'];
    $satuan         = $_POST['satuan'];

    $upload_baru = false;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $max_size = 5 * 1024 * 1024; // 5 MB
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];
        $file_name = $_FILES['foto']['name'];
        $file_tmp  = $_FILES['foto']['tmp_name'];
        $file_type = mime_content_type($file_tmp); 
        $file_size = $_FILES['foto']['size'];
        // Cek ukuran file
        if ($file_size > $max_size) {
            echo "<script>
                Swal.fire({
                    title: 'Ukuran File Terlalu Besar!',
                    text: 'Ukuran maksimal file adalah 5 MB.',
                    icon: 'warning'
                }).then(() => {window.location.href = '{$base_url}produk/edit?v=' + encodeURIComponent('{$id}');});
            </script>";
            return;
        }
        if (!in_array($file_type, $allowed_types)) {
            echo "<script>
                Swal.fire({
                    title: 'Format File Tidak Didukung!',
                    text: 'Hanya file gambar (JPG, PNG, WEBP, GIF) yang diperbolehkan.',
                    icon: 'error'
                }).then(() => {window.location.href = '{$base_url}produk/edit?v=' + encodeURIComponent('{$id}');});
            </script>";
            return;
        }
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_new = uniqid('produk') . '.' . $file_ext;

        $upload_dir = realpath(__DIR__ . '/../uploads/a_produk');
        if (!$upload_dir) {
            $upload_dir = __DIR__ . '/../uploads/a_produk';
            mkdir($upload_dir, 0777, true);
        }
        $file_path = $upload_dir . '/' . $file_new;
        $file_path_save = $domain.$base_url.'uploads/a_produk/' . $file_new;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $stmt = $con->prepare("UPDATE produk SET foto = ?, nama  = ?, deskripsi = ?, harga = ?, diskon = ?, kategori_id = ?, sub_kategori_id = ?, stok = ?, pid = ?, satuan = ? WHERE id_produk = ?");
            $stmt->bind_param("sssiiiiissi", 
                $file_path_save, 
                $nama,
                $deskripsi, 
                $harga,
                $diskon,
                $kategori_id,
                $sub_kategori_id,
                $stok,
                $pid,
                $satuan,
                $id
            );
            
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Gagal mengupload foto produk.',
                    icon: 'error'
                });
            </script>";
            exit;
        }
    }else{
       $stmt = $con->prepare("UPDATE produk SET nama  = ?, deskripsi = ?, harga = ?, diskon = ?, kategori_id = ?, sub_kategori_id = ?, stok = ?, pid = ?, satuan = ? WHERE id_produk = ?");
        $stmt->bind_param("ssiiiiissi", 
            $nama,
            $deskripsi, 
            $harga,
            $diskon,
            $kategori_id,
            $sub_kategori_id,
            $stok,
            $pid,
            $satuan,
            $id
        );
        
    }
    if ($stmt->execute()) {
        echo "
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Data berhasil diubah.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => { window.location.href = '{$base_url}produk/edit?v=' + encodeURIComponent('{$id}');});
            </script>";
    } else {
        echo "
            <script>
                Swal.fire({
                    title: 'Error!',
                    text: 'Gagal menyimpan data: " . addslashes($stmt->error) . "',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            </script>";
    }

    $stmt->close();
}


?>