<?php 

$sql = "SELECT A.*,B.nama as nama_kategori FROM sub_kategori as A
		INNER JOIN kategori AS B ON B.id_kategori = A.kategori_id
		ORDER BY nama_kategori ASC";
$result = $con->query($sql);

$sql_toko = "SELECT * FROM toko 
        WHERE toko.status_toko = 'Y'
		ORDER BY id_toko ASC";
$result_toko = $con->query($sql_toko);

$sql_satuan = "SELECT * FROM m_satuan 
		ORDER BY id ASC";
$result_satuan = $con->query($sql_satuan);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $toko_kode         = $_POST['toko_kode'];
    $kode = $toko_kode.'PRD'.date('ymdhis');
    $nama         = $_POST['nama'];
    $deskripsi         = $_POST['deskripsi'];
    $harga         = $_POST['harga'] ?? 0;
    $pid         = $_POST['pid'] ?? 0;
    $stok         = $_POST['stok'] ?? 0;
    $p_kat = explode('~',$_POST['kategori']);
    $kategori_id         = $p_kat[1];
    $sub_kategori_id         = $p_kat[0];
    $satuan         = $_POST['satuan'] ?? 0;
    
    if(empty($toko_kode)){
        echo "<script>
            Swal.fire({
                title: 'Data tidak boleh kosong!',
                text: 'Toko belum dipilih',
                icon: 'warning'
            }).then(() => { window.location.href = '{$base_url}produk/tambah';});
        </script>";
        return;
    }

    if(empty($satuan)){
        echo "<script>
            Swal.fire({
                title: 'Data tidak boleh kosong!',
                text: 'Satuan belum dipilih',
                icon: 'warning'
            }).then(() => { window.location.href = '{$base_url}produk/tambah';});
        </script>";
        return;
    }

    if(empty($sub_kategori_id)){
        echo "<script>
            Swal.fire({
                title: 'Data tidak boleh kosong!',
                text: 'Kategori & Sub Kategori belum dipilih',
                icon: 'warning'
           }).then(() => { window.location.href = '{$base_url}produk/tambah';});
        </script>";
        return;
    }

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
                }).then(() => { window.location.href = '{$base_url}produk/tambah';});
            </script>";
            return;
        }

        if (!in_array($file_type, $allowed_types)) {
            echo "<script>
                Swal.fire({
                    title: 'Format File Tidak Didukung!',
                    text: 'Hanya file gambar (JPG, PNG, WEBP, GIF) yang diperbolehkan.',
                    icon: 'error'
                }).then(() => {window.location.href = '{$base_url}produk/tambah';});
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
        
        if (move_uploaded_file($file_tmp, $file_path)) {
            $file_path_save = $domain.$base_url.'uploads/a_produk/' . $file_new;

            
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
        $file_path_save = NULL;
    }

    $query = "INSERT INTO produk (
        kode, nama, deskripsi, foto, harga, pid, kategori_id, sub_kategori_id, stok, toko_kode, satuan
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($query);
    $stmt->bind_param(
        "ssssisiiiss",
        $kode, $nama, $deskripsi, $file_path_save, $harga, $pid, $kategori_id, $sub_kategori_id, $stok, $toko_kode, $satuan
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
                    window.location.href = '{$base_url}produk/tambah';
                });
            </script>";
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }


    
    $con->close();
}

?>