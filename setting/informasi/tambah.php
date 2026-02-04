<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: ../../login");
}
$menu_aktif = 'banner';
$header_menu_aktif = 'setting';
include '../../config.php';
include '../../layout/header.php';



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = 'ART'.date('ymdhis');
    $judul         = $_POST['judul'];
    $deskripsi         = $_POST['deskripsi'];
    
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
                }).then(() => { window.location.href = '{$base_url}setting/informasi/tambah';});
            </script>";
            return;
        }

        if (!in_array($file_type, $allowed_types)) {
            echo "<script>
                Swal.fire({
                    title: 'Format File Tidak Didukung!',
                    text: 'Hanya file gambar (JPG, PNG, WEBP, GIF) yang diperbolehkan.',
                    icon: 'error'
                }).then(() => {window.location.href = '{$base_url}setting/informasi/tambah';});
            </script>";
            return;
        }

        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_new = uniqid('artikel') . '.' . $file_ext;

        $upload_dir = realpath(__DIR__ . '/../../uploads/a_artikel');
        if (!$upload_dir) {
            $upload_dir = __DIR__ . '/../../uploads/a_artikel';
            mkdir($upload_dir, 0777, true);
        }
        $file_path = $upload_dir . '/' . $file_new;
        
        if (move_uploaded_file($file_tmp, $file_path)) {
            $file_path_save = $domain.$base_url.'uploads/a_artikel/' . $file_new;

            
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Gagal mengupload foto artikel.',
                    icon: 'error'
                });
            </script>";
            exit;
        }
    }else{
        $file_path_save = NULL;
    }

    $query = "INSERT INTO artikel (
        kode, judul, foto, deskripsi
        ) VALUES (?, ?, ?, ?)";

    $stmt = $con->prepare($query);
    $stmt->bind_param(
        "ssss",
        $kode, $judul, $file_path_save, $deskripsi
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
                    window.location.href = '{$base_url}setting/informasi/tambah';
                });
            </script>";
    } else {
        echo "Gagal menyimpan data: " . $stmt->error;
    }


    
    $con->close();
}


?>
					<!--begin::Main-->
					<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
						<!--begin::Content wrapper-->
						<div class="d-flex flex-column flex-column-fluid">
							<!--begin::Toolbar-->
							<div id="kt_app_toolbar" class="app-toolbar pt-5 pt-lg-10">
								<!--begin::Toolbar container-->
								<div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack flex-wrap">
									<!--begin::Toolbar wrapper-->
									<div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
										<!--begin::Page title-->
										<div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
											<!--begin::Title-->
											<h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Tambah Informasi</h1>
											<!--end::Title-->
											<!--begin::Breadcrumb-->
											<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
												<li class="breadcrumb-item text-muted">Setting</li>
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-500 w-5px h-2px"></span>
												</li>
                                                <li class="breadcrumb-item text-muted">Informasi</li>
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-500 w-5px h-2px"></span>
												</li>
												<li class="breadcrumb-item text-muted">Tambah Informasi</li>
												<!--end::Item-->
											</ul>
											<!--end::Breadcrumb-->
										</div>
										<!--end::Page title-->
									
									</div>
									<!--end::Toolbar wrapper-->
								</div>
								<!--end::Toolbar container-->
							</div>
							<!--end::Toolbar-->
							<!--begin::Content-->
							<div id="kt_app_content" class="app-content flex-column-fluid">
								<!--begin::Content container-->
								<div id="kt_app_content_container" class="app-container container-xxl">
									<!--begin::Products-->
									<div class="card card-flush">
									
										<!--end::Card header-->
										<!--begin::Card body-->
										<div class="card-body pt-0">
                                            <div class="mt-4">
                                                <form method="post" action="<?php echo $base_url;?>setting/informasi/tambah" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-md-12 d-flex justify-content-end">
                                                            <a href="<?= $base_url;?>setting/informasi" class="btn btn-warning btn-sm"><i class="fa fa-backward"></i> Kembali</a>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="judul" class="form-label">Judul:</label>
                                                                <input type="text" name="judul" id="judul" class="form-control" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="foto" class="form-label">Foto:</label>
                                                                <input type="file" name="foto" id="foto" class="form-control" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="mb-4 mt-2">
                                                                <label for="deskripsi" class="form-label">Deskrpsi:</label>
                                                                <textarea name="deskripsi" rows="5" id="deskripsi" class="form-control" required></textarea>
                                                            </div>
                                                        </div>

														
                                                        
                                                        <div class="col-md-12 text-end">
                                                            <button type="submit" class="btn btn-info w-100"><i class="fa fa-plus"></i>Tambah</button>
                                                        </div>
                                                    </div>
                                                    
                                                    
                                                    
                                                    
                                                </form>
                                            </div>
										</div>
										<!--end::Card body-->
									</div>
									<!--end::Products-->
								</div>
								<!--end::Content container-->
							</div>
							<!--end::Content-->
						</div>
						<!--end::Content wrapper-->
						
					</div>
					<!--end:::Main-->

<?php
include '../../layout/footer.php';
?>