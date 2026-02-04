<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; 
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: login");
}
$menu_aktif = 'toko';
$header_menu_aktif = '';
include '../config.php';
if (!cekAksesMenu($con, $menu_aktif)) { header("Location: {$base_url}403"); exit; }
include '../layout/header.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $sql = "SELECT toko.*, m_provinsi.provinsi_nama, m_kabkota.kabkota_nama, m_kecamatan.kecamatan_nama, m_kelurahan.kelurahan_nama 
	  		FROM toko
			LEFT JOIN m_provinsi ON toko.provinsi_toko = m_provinsi.provinsi_kode
			LEFT JOIN m_kabkota ON toko.kabkota_toko = m_kabkota.kabkota_kode
			LEFT JOIN m_kecamatan ON toko.kecamatan_toko = m_kecamatan.kecamatan_kode
			LEFT JOIN m_kelurahan ON toko.kelurahan_toko = m_kelurahan.kelurahan_kode
            WHERE toko.nama_toko LIKE ? OR toko.alamat_toko LIKE ?
            ORDER BY id_toko DESC";
    $stmt = $con->prepare($sql);
    $likeSearch = '%' . $search . '%';
	
    $stmt->bind_param("ss", $likeSearch, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT toko.*, m_provinsi.provinsi_nama, m_kabkota.kabkota_nama, m_kecamatan.kecamatan_nama, m_kelurahan.kelurahan_nama 
			FROM toko 
			LEFT JOIN m_provinsi ON toko.provinsi_toko = m_provinsi.provinsi_kode
			LEFT JOIN m_kabkota ON toko.kabkota_toko = m_kabkota.kabkota_kode
			LEFT JOIN m_kecamatan ON toko.kecamatan_toko = m_kecamatan.kecamatan_kode
			LEFT JOIN m_kelurahan ON toko.kelurahan_toko = m_kelurahan.kelurahan_kode
		 ORDER BY id_toko DESC";
	$stmt = $con->prepare($sql);
	$stmt->execute();
	$result = $stmt->get_result();

}
// var_dump($result);die();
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
											<h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Data Toko</h1>
											<!--end::Title-->
											<!--begin::Breadcrumb-->
											<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
												
												
												<!--begin::Item-->
												<li class="breadcrumb-item text-muted">Data Toko</li>
												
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
									<div class="card card-flush mt-1">
										<div class="card-header align-items-center py-5 gap-2 gap-md-5">
											<div class="card-toolbar flex-row-fluid justify-content-end gap-5">
												<a href="<?php echo $base_url;?>toko/tambah" class="btn btn-info"><i class="fa fa-plus"></i> Tambah</a>
											</div>
										</div>
                                        
										<div class="card-body">
											<form method="GET" class="mb-5">
												<div class="input-group">
													<input type="text" name="search" class="form-control" placeholder="Masukkan kata kunci..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
													<button class="btn btn-info" type="submit"><i class="fa fa-search"></i> Cari</button>
												</div>
											</form>
											<!--begin::Table-->
											<table id="riwayatTable" class="table align-middle table-row-dashed fs-6 gy-5" id="kt_ecommerce_sales_table">
												<thead>
													<tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
														<th class="">No</th>
                                                        <th class="">Nama</th>
														<th class="">Alamat</th>
                                                        <th class="min-w-100px">Actions</th>
													</tr>
												</thead>
                                                <?php $i=0; if ($result->num_rows > 0): ?>
												<tbody class="fw-semibold text-gray-600">
                                                        <?php while($row = $result->fetch_assoc()): $i++;?>
													<tr>
                                                        <td><?php echo $i;?></td>
														<td> <?php echo $row['nama_toko']?></td>
                                                        <td> <?php echo $row['alamat_toko']?>, <?php echo $row['kelurahan_nama']?>, <?php echo $row['kecamatan_nama']?>, <?php echo $row['kabkota_nama']?>, <?php echo $row['kelurahan_nama']?></td>
														<td class="text-end" style="width:15%;">
															<a title="Edit" class="btn btn-sm btn-warning" href="<?php echo $base_url;?>toko/edit?v=<?php echo $row['id_toko']?>" class="menu-link px-3"><span class="fa fa-edit"></span></a>
															<a title="Hapus" href="javascript:void(0);" onclick="hapusData(<?php echo $row['id_toko']; ?>)" class="btn btn-sm btn-danger text-white"> <span class="fa fa-trash"></span></a>
														</td>
													</tr>
                                                    <?php endwhile; ?>
												</tbody>
                                                 <?php endif; ?>
											</table>
											<!--end::Table-->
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
function hapusData(id) {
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
            window.location.href = "<?php echo $base_url; ?>toko/hapus?id=" + id;
        }
    });
}
</script>
<?php
include '../layout/footer.php';
?>