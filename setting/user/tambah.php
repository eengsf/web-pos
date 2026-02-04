<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: ../../login");
}
$menu_aktif = 'user';
$header_menu_aktif = 'setting';
include '../../config.php';
include '../../layout/header.php';

$sql_d = "SELECT * FROM toko ORDER BY id_toko DESC";
$result_d = $con->query($sql_d);

$sql_r = "SELECT * FROM m_role ORDER BY id DESC";
$result_r = $con->query($sql_r);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username         = $_POST['username'];
    $nama          = $_POST['nama'];
    $password  = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $alamat        = $_POST['alamat'];
    $jabatan  = $_POST['jabatan'];
    $role  = $_POST['role'];
    $toko  = $_POST['toko'];

    $query = "INSERT INTO user (
            username, password,nama,alamat,jabatan,role,toko_kode
        ) VALUES (?, ?, ?,?,?,?,?)";

        $stmt = $con->prepare($query);
        $stmt->bind_param(
            "sssssss",
            $username,$hashed_password, $nama, $alamat, $jabatan,$role,$toko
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
                    window.location.href = '{$base_url}setting/user/';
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
											<h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Tambah User</h1>
											<!--end::Title-->
											<!--begin::Breadcrumb-->
											<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
												<li class="breadcrumb-item text-muted">Setting</li>
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-500 w-5px h-2px"></span>
												</li>
                                                <li class="breadcrumb-item text-muted">User</li>
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-500 w-5px h-2px"></span>
												</li>
												<li class="breadcrumb-item text-muted">Tambah User</li>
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
                                                <form method="post" action="<?php echo $base_url;?>setting/user/tambah" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="username" class="form-label">Username:</label>
                                                                <input type="text" name="username" id="username" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="password" class="form-label">Password:</label>
                                                                <input type="password" name="password" id="password" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="nama" class="form-label">Nama User:</label>
                                                                <input type="text" name="nama" id="nama" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="alamat" class="form-label">Alamat:</label>
                                                                <input type="text" name="alamat" id="alamat" class="form-control">
                                                            </div>
                                                        </div>
                                                       
                                                        <input type="hidden" value="" name="jabatan" id="jabatan" class="form-control">
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="role" class="form-label">Role:</label>
                                                                <select name="role" id="" class="form-control">
                                                                    <option value="">-Pilih Role-</option>
                                                                    <?php while($row = $result_r->fetch_assoc()): $i++;?>
                                                                    <option value="<?= $row['kode']?>"><?= $row['nama']?></option>
                                                                    <?php endwhile; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="toko" class="form-label">Toko:</label>
                                                                <select name="toko" id="" class="form-control">
                                                                    <option value="">-Pilih Toko-</option>
                                                                    <?php while($row = $result_d->fetch_assoc()): $i++;?>
                                                                    <option value="<?= $row['kode_toko']?>"><?= $row['nama_toko']?></option>
                                                                    <?php endwhile; ?>
                                                                </select>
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
<script>
    tinymce.init({
        selector: '#deskripsi',
        height: 300,
        menubar: false,
        plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });
</script>
<?php
include '../../layout/footer.php';
?>