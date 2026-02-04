<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'banner';
$header_menu_aktif = 'setting';
include '../../config.php';
include '../../layout/header.php';

// Ambil ID dari URL
$id = isset($_GET['v']) ? intval($_GET['v']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href = '{$base_url}setting/banner/';</script>";
    exit;
}

// Ambil data lama
$stmt = $con->prepare("SELECT * FROM banner WHERE id_banner = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}setting/banner/';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama         = $_POST['nama'];
    
    $upload_baru = false;
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === 0) {
        $max_size = 5 * 1024 * 1024; // 5 MB
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];
        $file_name = $_FILES['banner']['name'];
        $file_tmp  = $_FILES['banner']['tmp_name'];
        $file_type = mime_content_type($file_tmp); 
        $file_size = $_FILES['banner']['size'];
        // Cek ukuran file
        if ($file_size > $max_size) {
            echo "<script>
                Swal.fire({
                    title: 'Ukuran File Terlalu Besar!',
                    text: 'Ukuran maksimal file adalah 5 MB.',
                    icon: 'warning'
                }).then(() => {window.location.href = '{$base_url}setting/banner/edit?v=' + encodeURIComponent('{$id}');});
            </script>";
            return;
        }
        if (!in_array($file_type, $allowed_types)) {
            echo "<script>
                Swal.fire({
                    title: 'Format File Tidak Didukung!',
                    text: 'Hanya file gambar (JPG, PNG, WEBP, GIF) yang diperbolehkan.',
                    icon: 'error'
                }).then(() => {window.location.href = '{$base_url}setting/banner/edit?v=' + encodeURIComponent('{$id}');});
            </script>";
            return;
        }
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_new = uniqid('banner') . '.' . $file_ext;

        $upload_dir = realpath(__DIR__ . '/../../uploads/a_banner');
        if (!$upload_dir) {
            $upload_dir = __DIR__ . '/../../uploads/a_banner';
            mkdir($upload_dir, 0777, true);
        }
        $file_path = $upload_dir . '/' . $file_new;
        $file_path_save = $domain.$base_url.'uploads/a_banner/' . $file_new;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $stmt = $con->prepare("UPDATE banner SET banner = ?, nama  = ? WHERE id_banner = ?");
            $stmt->bind_param("ssi", 
                $file_path_save, 
                $nama,
                $id
            );
            
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Gagal mengupload gambar banner.',
                    icon: 'error'
                });
            </script>";
            exit;
        }
    }else{
       $stmt = $con->prepare("UPDATE banner SET nama  = ? WHERE id_banner = ?");
            $stmt->bind_param("si", 
                $nama,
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
                }).then(() => { window.location.href = '{$base_url}setting/banner/edit?v=' + encodeURIComponent('{$id}');});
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

<!-- HTML form -->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar pt-5 pt-lg-10">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack flex-wrap">
                <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                    <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Edit Banner</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
						    <li class="breadcrumb-item text-muted">Setting</li>
							<li class="breadcrumb-item">
								<span class="bullet bg-gray-500 w-5px h-2px"></span>
							</li>
                            <li class="breadcrumb-item text-muted">Banner</li>
							<li class="breadcrumb-item">
								<span class="bullet bg-gray-500 w-5px h-2px"></span>
							</li>
							<li class="breadcrumb-item text-muted">Edit Banner</li>
						</ul>
                    </div>
                </div>
            </div>
        </div>

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card card-flush">
                    <div class="card-header align-items-center py-5 gap-2 gap-md-5">
						<div class="card-toolbar flex-row-fluid justify-content-end gap-5">
							<a href="<?php echo $base_url;?>setting/banner/" class="btn btn-warning"><i class="fa fa-backward"></i> Kembali</a>
						</div>
					</div>
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    
                                    <div class="col-md-12">
                                        <div class="mb-4 mt-2">
                                            <label for="nama" class="form-label">Nama:</label>
                                            <input type="text" name="nama" id="nama" class="form-control" value="<?= $data['nama'];?>">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <div class="mb-4 mt-2">
                                            <label for="banner" class="form-label">Banner:</label> <br>
                                            <img src="<?= $data['banner'];?>" style="width:150px; height:150px;">
                                            <input type="file" name="banner" id="banner" class="form-control">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12 text-end">
                                        <button type="submit" class="btn btn-info w-100"><i class="fa fa-save"></i>Submit</button>
                                    </div>
                                </div>


                            </form>
                        </div>
                    </div> <!-- end::card-body -->
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>
