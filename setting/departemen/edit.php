<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'departemen';
$header_menu_aktif = 'setting';
include '../../config.php';
include '../../layout/header.php';

// Ambil ID dari URL
$id = isset($_GET['v']) ? intval($_GET['v']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href = '{$base_url}setting/departemen/';</script>";
    exit;
}

// Ambil data lama
$stmt = $con->prepare("SELECT * FROM departemen WHERE id_departemen = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}setting/departemen/';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama          = $_POST['nama'];
    $kode  = $_POST['kode'];
    $sql = "UPDATE departemen SET nama_departemen = ?, kode_departemen = ? WHERE id_departemen = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssi", $nama,  $kode, $id);
   

    if ($stmt->execute()) {
        echo "
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'data berhasil diperbarui.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '{$base_url}setting/departemen/edit?v=" . $id . "';
            });
        </script>";
    } else {
        echo "Gagal mengupdate data: " . $stmt->error;
    }

    $stmt->close();
    $con->close();
   
   

    
}


?>

<!-- HTML form -->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar pt-5 pt-lg-10">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack flex-wrap">
                <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                    <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Edit Departemen</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
						    <li class="breadcrumb-item text-muted">Setting</li>
							<li class="breadcrumb-item">
								<span class="bullet bg-gray-500 w-5px h-2px"></span>
							</li>
                            <li class="breadcrumb-item text-muted">Departemen</li>
							<li class="breadcrumb-item">
								<span class="bullet bg-gray-500 w-5px h-2px"></span>
							</li>
							<li class="breadcrumb-item text-muted">Edit Departemen</li>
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
							<a href="<?php echo $base_url;?>setting/departemen/" class="btn btn-warning"><i class="fa fa-backward"></i> Kembali</a>
						</div>
					</div>
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="nama" class="form-label">Nama Departemen:</label>
                                            <input type="text" name="nama" id="nama" class="form-control" value="<?= $data['nama_departemen'];?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kode" class="form-label">Kode:</label>
                                            <input type="text" name="kode" id="kode" class="form-control" value="<?= $data['kode_departemen'];?>">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12 text-end">
                                        <button type="submit" class="btn btn-info"><i class="fa fa-save"></i>Submit</button>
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
