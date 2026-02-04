<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'produk';
$header_menu_aktif = '';
include '../config.php';
include '../layout/header.php';

// Ambil ID dari URL
$id = isset($_GET['v']) ? intval($_GET['v']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href = '{$base_url}produk';</script>";
    exit;
}

// Ambil data lama
$stmt = $con->prepare("SELECT * FROM produk WHERE id_produk = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}produk';</script>";
    exit;
}


$sql2 = "SELECT * FROM produk_foto
        WHERE produk_id = ?
        ORDER BY id_produk_foto DESC";
$stmt2 = $con->prepare($sql2);
$stmt2->bind_param("i", $id);
$stmt2->execute();
$result = $stmt2->get_result();

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
                }).then(() => { window.location.href = '{$base_url}produk/foto?v=' + encodeURIComponent('{$id}');});
            </script>";
            return;
        }

        if (!in_array($file_type, $allowed_types)) {
            echo "<script>
                Swal.fire({
                    title: 'Format File Tidak Didukung!',
                    text: 'Hanya file gambar (JPG, PNG, WEBP, GIF) yang diperbolehkan.',
                    icon: 'error'
                }).then(() => {window.location.href = '{$base_url}produk/foto?v=' + encodeURIComponent('{$id}');});
            </script>";
            return;
        }

        $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
        $file_new = uniqid('produk_d') . '.' . $file_ext;

        $upload_dir = realpath(__DIR__ . '/../uploads/a_produk_d');
        if (!$upload_dir) {
            $upload_dir = __DIR__ . '/../uploads/a_produk_d';
            mkdir($upload_dir, 0777, true);
        }
        $file_path = $upload_dir . '/' . $file_new;
        
        if (move_uploaded_file($file_tmp, $file_path)) {
            $file_path_save = $domain.$base_url.'uploads/a_produk_d/' . $file_new;

            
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



    $query = "INSERT INTO produk_foto (
        produk_id, foto
        ) VALUES (?, ?)";

    $stmt = $con->prepare($query);
    $stmt->bind_param(
        "is",
        $id, $file_path_save
    );

    if ($stmt->execute()) {
        echo "
            <script>
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Varian berhasil ditambahkan.',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => { window.location.href = '{$base_url}produk/foto?v=' + encodeURIComponent('{$id}');});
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
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Foto Produk</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
                            <li class="breadcrumb-item text-muted">Data Produk</li>
                            <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
                            <li class="breadcrumb-item text-muted">Foto Produk</li>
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
							<a href="<?php echo $base_url;?>produk/" class="btn btn-warning"><i class="fa fa-backward"></i> Kembali</a>
						</div>
					</div>
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card card-body">
                                        <div class="alert alert-success text-center"><h3>Info Produk</h3></div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-4 mt-2">
                                                    <label for="kode" class="form-label">Kode Produk:</label>
                                                    <input type="text" disabled value="<?= $data['kode'];?>" name="kode" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-4 mt-2">
                                                    <label for="nama" class="form-label">Nama:</label>
                                                    <input type="text" disabled value="<?= $data['nama'];?>" name="nama" class="form-control" required>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="mb-4 mt-2">
                                                    <label for="foto" class="form-label">Thumbnail Produk:</label> <br>
                                                    <?php if(!empty($data['foto'])){?>
                                                    <a href="<?= $data['foto']?>" class="btn btn-warning btn-sm mb-2" target=_blank><i class="fa fa-download"></i> Foto</a> <br>
                                                    <?php }?>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <form method="post" enctype="multipart/form-data">
                                        <div class="card card-body">
                                            <div class="alert alert-success text-center"><h3>Form Tambah Foto</h3></div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-4 mt-2">
                                                        <label for="foto" class="form-label">Foto:</label>
                                                        <input type="file" name="foto" id="foto" class="form-control" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-12 text-end">
                                                    <button type="submit" class="btn btn-info w-100"><i class="fa fa-save"></i> Tambah</button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </form>
                                </div>
                                <div class="col-md-12">
                                    <div class="card card-body">
                                        <div class="alert alert-success text-center"><h3>List Foto Produk</h3></div>
                                        <table id="riwayatTable" class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_sales_table">
											<thead>
												<tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
													<th class="">No</th>
													<th class="">Foto</th>
                                                    <th>Actions</th>
												</tr>
											</thead>
                                            <?php $i=0; if ($result->num_rows > 0): ?>
											<tbody class="fw-semibold text-gray-600">
                                                <?php while($row = $result->fetch_assoc()): $i++;?>
												<tr>
                                                    <td><?php echo $i;?></td>
                                                   
													<td> 
														<?php if(!empty($row['foto'])){?>
                                                        <img src="<?php echo $row['foto']?>" alt="" width="150px;">
														<?php }?>
													</td>
														
													<td class="text-end" style="width:15%;">
														<a title="Hapus" href="javascript:void(0);" onclick="hapusData(<?php echo $row['id_produk_foto']; ?>,<?php echo $row['produk_id']; ?>)" class="btn btn-sm btn-danger text-white"> <span class="fa fa-trash"></span></a>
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
                    </div> <!-- end::card-body -->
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
</script>	
<script>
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
            window.location.href = "<?php echo $base_url; ?>produk/hapus-foto?id=" + id + "&id2=" + id2;
        }
    });
}
</script>
<?php include '../layout/footer.php'; ?>
