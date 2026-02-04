<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'customer';
$header_menu_aktif = '';
include '../config.php';
include '../layout/header.php';

// Ambil ID dari URL
$id = isset($_GET['v']) ? intval($_GET['v']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href = '{$base_url}customer';</script>";
    exit;
}


// Ambil data lama
$stmt = $con->prepare("SELECT *  FROM customer WHERE id_customer = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}customer';</script>";
    exit;
}

$sql_provinsi = "SELECT * FROM m_provinsi ORDER BY provinsi_kode ASC";
$result_provinsi = $con->query($sql_provinsi);

$result_provinsi2 = $con->query($sql_provinsi);

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama         = $_POST['nama'];
    $email         = $_POST['email'];
    $password         = $_POST['password'];
    $perusahaan_t         = $_POST['perusahaan_t'];
    $alamat_t         = $_POST['alamat_t'];
    $kota_t         = $_POST['kota_t'];
    $provinsi_t         = $_POST['provinsi_t'];
    $kode_pos_t         = $_POST['kode_pos_t'];
    $telepon_t         = $_POST['telepon_t'];
    $perusahaan_k         = $_POST['perusahaan_k'];
    $alamat_k         = $_POST['alamat_k'];
    $provinsi_k         = $_POST['provinsi_k'];
    $kota_k         = $_POST['kota_k'];
    $kode_pos_k         = $_POST['kode_pos_k'];
    $telepon_k         = $_POST['telepon_k'];
    
    if(!empty($password)){
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $con->prepare("UPDATE customer SET password = ?, nama = ?, email = ?, perusahaan_t = ? , alamat_t = ? , kota_t = ? , provinsi_t = ? , kode_pos_t = ? , telepon_t = ? , perusahaan_k = ? , alamat_k = ? , kota_k = ? , provinsi_k = ? , kode_pos_k = ? , telepon_k = ? WHERE id_customer = ?");
        $stmt->bind_param("sssssssssssssssi", 
            $hashed_password,
            $nama, 
            $email,
            $perusahaan_t, 
            $alamat_t,
            $kota_t, 
            $provinsi_t,
            $kode_pos_t, 
            $telepon_t,
            $perusahaan_k, 
            $alamat_k,
            $kota_k, 
            $provinsi_k,
            $kode_pos_k, 
            $telepon_k,
            $id
        );
    }else{
        $stmt = $con->prepare("UPDATE customer SET nama = ?, email = ?, perusahaan_t = ? , alamat_t = ? , kota_t = ? , provinsi_t = ? , kode_pos_t = ? , telepon_t = ? , perusahaan_k = ? , alamat_k = ? , kota_k = ? , provinsi_k = ? , kode_pos_k = ? , telepon_k = ? WHERE id_customer = ?");
        $stmt->bind_param("ssssssssssssssi", 
            $nama, 
            $email,
            $perusahaan_t, 
            $alamat_t,
            $kota_t, 
            $provinsi_t,
            $kode_pos_t, 
            $telepon_t,
            $perusahaan_k, 
            $alamat_k,
            $kota_k, 
            $provinsi_k,
            $kode_pos_k, 
            $telepon_k,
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
                    }).then(() => {
                        window.location.href = '{$base_url}customer/edit?v=' + encodeURIComponent('{$id}');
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
                        window.location.href = '{$base_url}customer/edit?v=' + encodeURIComponent('{$id}');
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
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Detail Customer</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
                            <li class="breadcrumb-item text-muted">Data Customer</li>
                            <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
                            <li class="breadcrumb-item text-muted">Detail Customer</li>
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
							<a href="<?php echo $base_url;?>customer/" class="btn btn-warning"><i class="fa fa-backward"></i> Kembali</a>
						</div>
					</div>
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">Informasi</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="nama" class="form-label">Nama:</label>
                                            <input type="text" value="<?= $data['nama'];?>" name="nama" id="nama" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="email" class="form-label">Email:</label>
                                            <input type="text" value="<?= $data['email'];?>" name="email" id="email" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-4 mt-2">
                                            <label for="password" class="form-label">Password:</label>
                                            <span style="font-size:12px; color:red;">(Masukkan password baru jika ingin mengganti password)</span>
                                            <input type="password" name="password" id="password" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="alert alert-info">Alamat Penagihan</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="perusahaan_t" class="form-label">Perusahaan:</label>
                                            <input type="text" value="<?= $data['perusahaan_t'];?>" name="perusahaan_t" id="perusahaan_t" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="alamat_t" class="form-label">Alamat:</label>
                                            <input type="text" value="<?= $data['alamat_t'];?>" name="alamat_t" id="alamat_t" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label>Provinsi</label>
                                        <select class="form-control select2" name="provinsi_t" required>
                                        <?php while($row = $result_provinsi->fetch_assoc()):?>
                                            <option <?php if($data['provinsi_t'] == $row['provinsi_nama']){ echo 'selected';}?> value="<?=$row['provinsi_nama']?>"><?=$row['provinsi_nama']?></option>
                                        <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kota_t" class="form-label">Kota:</label>
                                            <input type="text" value="<?= $data['kota_t'];?>" name="kota_t" id="kota_t" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kode_pos_t" class="form-label">Kode Pos:</label>
                                            <input type="text" value="<?= $data['kode_pos_t'];?>" name="kode_pos_t" id="kode_pos_t" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="telepon_t" class="form-label">No Telepon:</label>
                                            <input type="text" value="<?= $data['telepon_t'];?>" name="telepon_t" id="telepon_t" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="alert alert-info">Alamat Pengiriman</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="perusahaan_k" class="form-label">Perusahaan:</label>
                                            <input type="text" value="<?= $data['perusahaan_k'];?>" name="perusahaan_k" id="perusahaan_k" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="alamat_k" class="form-label">Alamat:</label>
                                            <input type="text" value="<?= $data['alamat_k'];?>" name="alamat_k" id="alamat_k" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label>Provinsi</label>
                                        <select class="form-control select2" name="provinsi_k" required>
                                        <?php while($row = $result_provinsi2->fetch_assoc()):?>
                                            <option <?php if($data['provinsi_k'] == $row['provinsi_nama']){ echo 'selected';}?> value="<?=$row['provinsi_nama']?>"><?=$row['provinsi_nama']?></option>
                                        <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kota_k" class="form-label">Kota:</label>
                                            <input type="text" value="<?= $data['kota_k'];?>" name="kota_k" id="kota_k" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kode_pos_k" class="form-label">Kode Pos:</label>
                                            <input type="text" value="<?= $data['kode_pos_k'];?>" name="kode_pos_k" id="kode_pos_k" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="telepon_k" class="form-label">No Telepon:</label>
                                            <input type="text" value="<?= $data['telepon_k'];?>" name="telepon_k" id="telepon_k" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-12 text-end">
                                        <button type="submit" class="btn btn-info w-100"><i class="fa fa-save"></i> Update</button>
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

<?php include '../layout/footer.php'; ?>
