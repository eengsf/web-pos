<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'kategori';
$header_menu_aktif = 'setting';
include '../../config.php';
include '../../layout/header.php';

// Ambil ID dari URL
$id = isset($_GET['v']) ? intval($_GET['v']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href = '{$base_url}setting/kategori/';</script>";
    exit;
}

// Ambil data lama
$stmt = $con->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}setting/kategori/';</script>";
    exit;
}

$sql2 = "SELECT * FROM sub_kategori 
        WHERE kategori_id = ?
        ORDER BY id_sub_kategori DESC";
$stmt2 = $con->prepare($sql2);
$stmt2->bind_param("i", $id);
$stmt2->execute();
$result2 = $stmt2->get_result();
// var_dump($result2);die();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama          = $_POST['nama'];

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
                }).then(() => {window.location.href = '{$base_url}setting/kategori/edit?v=' + encodeURIComponent('{$id}');});
            </script>";
            return;
        }
        if (!in_array($file_type, $allowed_types)) {
            echo "<script>
                Swal.fire({
                    title: 'Format File Tidak Didukung!',
                    text: 'Hanya file gambar (JPG, PNG, WEBP, GIF) yang diperbolehkan.',
                    icon: 'error'
                }).then(() => {window.location.href = '{$base_url}setting/kategori/edit?v=' + encodeURIComponent('{$id}');});
            </script>";
            return;
        }
        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_new = uniqid('produk') . '.' . $file_ext;

        $upload_dir = realpath(__DIR__ . '/../../uploads/a_kategori');
        if (!$upload_dir) {
            $upload_dir = __DIR__ . '/../../uploads/a_kategori';
            mkdir($upload_dir, 0777, true);
        }
        $file_path = $upload_dir . '/' . $file_new;
        $file_path_save = $domain.$base_url.'uploads/a_kategori/' . $file_new;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $stmt = $con->prepare("UPDATE kategori SET nama = ?, foto = ? WHERE id_kategori = ?");
            $stmt->bind_param("ssi", 
                $nama,
                $file_path_save, 
                $id
            );
            
        } else {
            echo "<script>
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Gagal mengupload foto kategori.',
                    icon: 'error'
                });
            </script>";
            exit;
        }
    }else{
       $stmt = $con->prepare("UPDATE kategori SET nama = ? WHERE id_kategori = ?");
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
                }).then(() => { window.location.href = '{$base_url}setting/kategori/edit?v=' + encodeURIComponent('{$id}');});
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
    $con->close();
   
   

    
}


?>
<?php if (isset($_GET['hapus']) && $_GET['hapus'] == 'success'): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Sukses',
    text: 'Data berhasil dihapus',
    timer: 2000,
    showConfirmButton: false
}).then(() => {
    const url = new URL(window.location.href);
    url.searchParams.delete('hapus');
    window.history.replaceState({}, document.title, url.pathname + url.search);
    location.reload();
});
</script>
<?php endif; ?>
<!-- HTML form -->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar pt-5 pt-lg-10">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack flex-wrap">
                <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                    <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Edit Kategori</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
						    <li class="breadcrumb-item text-muted">Setting</li>
							<li class="breadcrumb-item">
								<span class="bullet bg-gray-500 w-5px h-2px"></span>
							</li>
                            <li class="breadcrumb-item text-muted">Kategori</li>
							<li class="breadcrumb-item">
								<span class="bullet bg-gray-500 w-5px h-2px"></span>
							</li>
							<li class="breadcrumb-item text-muted">Edit Kategori</li>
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
							<a href="<?php echo $base_url;?>setting/kategori/" class="btn btn-warning"><i class="fa fa-backward"></i> Kembali</a>
						</div>
					</div>
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="alert alert-success text-center text-dark">
                                        <h3>Form Ubah Kategori</h3>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="nama" class="form-label">Nama:</label>
                                            <input type="text" name="nama" id="nama" class="form-control" value="<?= $data['nama'];?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="foto" class="form-label">Foto:</label> <br>
                                            <?php if(!empty($data['foto'])){?>
                                            <a href="<?= $data['foto']?>" class="btn btn-warning btn-sm mb-2" target=_blank><i class="fa fa-download"></i> Foto</a> <br>
                                            <?php }?>
                                            <input type="file" name="foto" id="foto" class="form-control">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-12 text-end">
                                        <button type="submit" class="btn btn-info w-100"><i class="fa fa-save"></i>Submit</button>
                                    </div>
                                </div>


                            </form>
                        </div>
                    </div> <!-- end::card-body -->
                    <hr>
                    <div class="card-body mt-4">
                        <div class="mt-4">
                            <div>
                                <div class="row">
                                    <div class="alert alert-success text-center text-dark">
                                        <h3>List Sub Kategori</h3>
                                    </div>
                                    <div class="col-md-12 text-right">
                                        <a href="<?php echo $base_url;?>setting/kategori/tambah_sub?v=<?= $id?>" class="btn btn-info"><i class="fa fa-plus"></i> Tambah</a>
                                    </div>
                                    <div class="col-md-12">
                                        <table id="riwayatTable" class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_sales_table">
											<thead>
												<tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
													<th class="">No</th>
													<th class="">Kode</th>
                                                    <th class="">Nama</th>
                                                    <th class="min-w-100px">Actions</th>
												</tr>
											</thead>
                                            <?php $i=0; if ($result2->num_rows > 0): ?>
											<tbody class="fw-semibold text-gray-600">
                                                <?php while($row = $result2->fetch_assoc()): $i++;?>
												<tr>
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $row['kode']?></td>
                                                    <td><?php echo $row['nama']?></td>
													<td class="text-end" style="width:15%;">
														<a title="Hapus" href="javascript:void(0);" onclick="hapusData(<?php echo $row['id_sub_kategori']; ?>, <?php echo $row['kategori_id']; ?>)" class="btn btn-sm btn-danger text-white"> <span class="fa fa-trash"></span></a>
													</td>
												</tr>
                                                <?php endwhile; ?>     
											</tbody>
                                             <?php endif; ?>
										</table>
                                    </div>
                                    
                                    
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    $('#riwayatTable').DataTable({
        responsive: true,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json" 
        },
        pageLength: 10, 
        lengthChange: true, 
        searching: true, 
        ordering: true,
    });
});

function hapusData(id,id2) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "<?php echo $base_url; ?>setting/kategori/hapus_sub?id=" + id + "&id2=" + id2;
        }
    });
}
</script>	
<?php include '../../layout/footer.php'; ?>
