<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'perusahaan';
$header_menu_aktif = 'setting';
include '../../config.php';
include '../../layout/header.php';

$id = 1;

$stmt = $con->prepare("SELECT * FROM perusahaan WHERE id_perusahaan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}setting/perusahaan';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama          = $_POST['nama'];
    $alamat  = $_POST['alamat'];
    $keterangan        = $_POST['keterangan'];
    $tambahan        = $_POST['tambahan'];
   
    // Ambil data lama terlebih dahulu
    $stmt_old = $con->prepare("SELECT logo FROM perusahaan WHERE id_perusahaan = ?");
    $stmt_old->bind_param("i", $id);
    $stmt_old->execute();
    $result_old = $stmt_old->get_result();
    $row_old = $result_old->fetch_assoc();
    $foto_lama = $row_old['logo'];
    $stmt_old->close();

    // Handle file upload jika ada
    $upload_baru = false;
    if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] === 0) {
        $file_name = $_FILES['lampiran']['name'];
        $file_tmp  = $_FILES['lampiran']['tmp_name'];
        $file_ext  = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_new  = uniqid('lampiran') . '.' . $file_ext;

        $upload_dir = realpath(__DIR__ . '/../../uploads/t_logo');
        if (!$upload_dir) {
            $upload_dir = __DIR__ . '/../../uploads/t_logo';
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . '/' . $file_new;
        $file_path_save = 'uploads/t_logo/' . $file_new;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $upload_baru = true;

            // (Opsional) Hapus file lama jika ada dan bukan kosong
            if (!empty($foto_lama) && file_exists(__DIR__ . '/../../' . $foto_lama)) {
                unlink(__DIR__ . '/../../' . $foto_lama);
            }
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Gagal mengupload logo baru.',
                    icon: 'error'
                });
            </script>";
            exit;
        }
    }

    // Simpan ke DB
    if ($upload_baru) {
        $sql = "UPDATE perusahaan SET nama = ?, tambahan = ?, alamat = ?, keterangan = ?, logo = ? WHERE id_perusahaan = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sisssi", $nama, $tambahan, $alamat, $keterangan, $file_path_save, $id);
    } else {
       $sql = "UPDATE perusahaan SET nama = ?, tambahan = ? , alamat = ?, keterangan = ? WHERE id_perusahaan = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sissi", $nama, $tambahan, $alamat, $keterangan, $id);
    }

    if ($stmt->execute()) {
        echo "
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'data berhasil diperbarui.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '{$base_url}setting/perusahaan/';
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
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Perusahaan</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
						    <li class="breadcrumb-item text-muted">Setting</li>
							<li class="breadcrumb-item">
								<span class="bullet bg-gray-500 w-5px h-2px"></span>
							</li>
                            <li class="breadcrumb-item text-muted">Perusahaan</li>
							
						</ul>
                    </div>
                </div>
            </div>
        </div>

        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-xxl">
                <div class="card card-flush">
                    
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="nama" class="form-label">Nama Perusahaan:</label>
                                            <input type="text" name="nama" id="nama" class="form-control" value="<?= $data['nama'];?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="alamat" class="form-label">Alamat:</label>
                                             <input type="text" name="alamat" id="alamat" class="form-control" value="<?= $data['alamat'];?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="keterangan" class="form-label">Keterangan:</label>
                                             <input type="text" name="keterangan" id="keterangan" class="form-control" value="<?= $data['keterangan'];?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="tambahan" class="form-label">Ad-ON Biaya:</label>
                                             <input type="number" name="tambahan" id="tambahan" class="form-control" value="<?= $data['tambahan'];?>">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="lampiran" class="form-label">Logo:</label> <br>
                                            <a target=_blank href="<?=$base_url.$data['logo'];?>" class="btn btn-warning btn-sm mb-1">Lihat Logo</a><br>
                                            <input type="file" name="lampiran" id="lampiran" class="form-control">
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
