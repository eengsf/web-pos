<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: ../../login");
}
$menu_aktif = 'departemen';
$header_menu_aktif = 'setting';
include '../../config.php';
include '../../layout/header.php';



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama          = $_POST['nama'];
    $kode  = $_POST['kode'];
    
    $query = "INSERT INTO departemen (
            nama_departemen, kode_departemen
        ) VALUES (?, ?)";

        $stmt = $con->prepare($query);
        $stmt->bind_param(
            "ss",
            $nama,$kode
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
                    window.location.href = '{$base_url}setting/departemen/';
                });
            </script>";
            exit;
        } else {
            echo "Gagal menyimpan data: " . $stmt->error;
        }

        $stmt->close();

   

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
											<h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Tambah Departemen</h1>
											<!--end::Title-->
											<!--begin::Breadcrumb-->
											<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
												<li class="breadcrumb-item text-muted">Setting</li>
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-500 w-5px h-2px"></span>
												</li>
                                                <li class="breadcrumb-item text-muted">Departemen</li>
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-500 w-5px h-2px"></span>
												</li>
												<li class="breadcrumb-item text-muted">Tambah Departemen</li>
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
                                                <form method="post" action="<?php echo $base_url;?>setting/departemen/tambah" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="nama" class="form-label">Nama Departemen:</label>
                                                                <input type="text" name="nama" id="nama" class="form-control">
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="kode" class="form-label">Kode Departemen:</label>
                                                                <input type="text" name="kode" id="kode" class="form-control">
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-12 text-end">
                                                            <button type="submit" class="btn btn-info"><i class="fa fa-plus"></i>Tambah</button>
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