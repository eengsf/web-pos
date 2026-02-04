<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; 
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: login");
}
$menu_aktif = 'produk';
$header_menu_aktif = '';
include '../config.php';
if (!cekAksesMenu($con, $menu_aktif)) { header("Location: {$base_url}403"); exit; }
include '../layout/header.php';



$toko_kode = $_SESSION['kode'];
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if($_SESSION['role'] == 'SADM'){
	if (!empty($search)) {
		$sql = "SELECT A.*,B.nama as nama_kategori, C.nama as nama_sub_kategori, D.nama_toko FROM produk as A
				LEFT JOIN kategori AS B ON B.id_kategori = A.kategori_id
				LEFT JOIN sub_kategori AS C ON C.id_sub_kategori = A.sub_kategori_id
				LEFT JOIN toko AS D ON D.kode_toko = A.toko_kode
				WHERE A.nama LIKE ? OR A.kode LIKE ? OR A.deskripsi LIKE ? 
				ORDER BY id_produk DESC";
		$stmt = $con->prepare($sql);
		$likeSearch = '%' . $search . '%';
		$stmt->bind_param("sss", $likeSearch, $likeSearch, $likeSearch);
		$stmt->execute();
		$result = $stmt->get_result();
	} else {
		$sql = "SELECT A.*,B.nama as nama_kategori, C.nama as nama_sub_kategori, D.nama_toko FROM produk as A
				LEFT JOIN kategori AS B ON B.id_kategori = A.kategori_id
				LEFT JOIN sub_kategori AS C ON C.id_sub_kategori = A.sub_kategori_id
				LEFT JOIN toko AS D ON D.kode_toko = A.toko_kode
				ORDER BY id_produk DESC";
		$result = $con->query($sql);
	}
}else{
	if (!empty($search)) {
    $sql = "SELECT A.*,B.nama as nama_kategori, C.nama as nama_sub_kategori, D.nama_toko FROM produk as A
			LEFT JOIN kategori AS B ON B.id_kategori = A.kategori_id
			LEFT JOIN sub_kategori AS C ON C.id_sub_kategori = A.sub_kategori_id
			LEFT JOIN toko AS D ON D.kode_toko = A.toko_kode
            WHERE (A.nama LIKE ? OR A.kode LIKE ? OR A.deskripsi LIKE ? ) AND A.toko_kode = ?
            ORDER BY id_produk DESC";
    $stmt = $con->prepare($sql);
    $likeSearch = '%' . $search . '%';
    $stmt->bind_param("ssss", $likeSearch, $likeSearch, $likeSearch, $toko_kode);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT A.*,B.nama as nama_kategori, C.nama as nama_sub_kategori, D.nama_toko FROM produk as A
			LEFT JOIN kategori AS B ON B.id_kategori = A.kategori_id
			LEFT JOIN sub_kategori AS C ON C.id_sub_kategori = A.sub_kategori_id
			LEFT JOIN toko AS D ON D.kode_toko = A.toko_kode
			WHERE A.toko_kode = '$toko_kode'
			ORDER BY id_produk DESC";
    $result = $con->query($sql);
}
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
										<div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
											<h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Data Produk</h1>
											<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
												<li class="breadcrumb-item text-muted">Data Produk</li>
											</ul>
										</div>									
									</div>
								</div>
							</div>
							<!--end::Toolbar-->
							<!--begin::Content-->
							<div id="kt_app_content" class="app-content flex-column-fluid">
								<!--begin::Content container-->
								<div id="kt_app_content_container" class="app-container container-xxl">
									<div class="card card-flush mt-1">
										<div class="card-header align-items-center py-5 gap-2 gap-md-5">
											<div class="card-toolbar flex-row-fluid justify-content-end gap-5">
												<a href="<?php echo $base_url;?>produk/tambah" class="btn btn-info"><i class="fa fa-plus"></i> Tambah</a>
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
														<th></th>
                                                        <th class="">Produk</th>
														<th class="">Info</th>
                                                        <th>Actions</th>
													</tr>
												</thead>
                                                <?php $i=0; if ($result->num_rows > 0): ?>
												<tbody class="fw-semibold text-gray-600">
                                                        <?php while($row = $result->fetch_assoc()): $i++;?>
													<tr>
                                                        <td><?php echo $i;?></td>
														<td><?php if(!empty($row['foto'])){?>
															<img src="<?php echo $row['foto']?>" class="img-responsive" style="height:100px; width:100px;">
															<?php }?>
														</td>
                                                        <td> 
															<span class="badge badge-secondary">Kode: <?php echo $row['kode']?></span> <br>
															<span class="badge badge-secondary">Nama: <?php echo $row['nama']?></span> <br>
															<span class="badge badge-secondary">Harga: <?php echo $row['harga']?></span> <br>
															<span class="badge badge-secondary">PID: <?php echo $row['pid']?></span><br>
															
														</td>
														<td> 
															<span class="badge badge-secondary">Toko: <?php echo $row['nama_toko'].' - '.$row['toko_kode'] ?></span> <br>
															<span class="badge badge-secondary">Kategori: <?php echo $row['nama_kategori']?></span> <br>
															<span class="badge badge-secondary">Sub Kategori: <?php echo $row['nama_sub_kategori']?></span> <br>
															<span class="badge badge-secondary">Stok: <?php echo $row['stok'].' '.$row['satuan']?></span> <br>
															
														</td>
														
														<td class="text-end" style="width:15%;">
															<a title="Edit" class="btn btn-sm btn-warning"
															href="<?= $base_url;?>produk/edit?v=<?= $row['id_produk'] ?>">
															<span class="fa fa-edit"></span>
															</a>

															<a title="Hapus"
															href="javascript:void(0);"
															onclick="hapusData(<?= $row['id_produk']; ?>)"
															class="btn btn-sm btn-danger text-white">
															<span class="fa fa-trash"></span>
															</a>

															<?php if(!empty($row['barcode'])): ?>
															<a title="Cetak Barcode"
															href="javascript:void(0)"
															onclick="openBarcode(
																'<?= htmlspecialchars($row['nama'], ENT_QUOTES); ?>',
																'<?= $row['barcode']; ?>'
															)"
															class="btn btn-sm btn-info text-white">
															<i class="fa fa-barcode"></i>
															</a>
															<?php endif; ?>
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

					<div class="modal fade" id="modalBarcode" tabindex="-1">
						<div class="modal-dialog modal-dialog-centered">
							<div class="modal-content">

								<div class="modal-header">
									<h5 class="modal-title">
										<i class="fa fa-barcode"></i> Cetak Barcode Produk
									</h5>
									<button type="button" class="btn-close"
											data-bs-dismiss="modal"></button>
								</div>

								<div class="modal-body text-center">

									<div id="printArea">
										<div style="font-size:14px;font-weight:bold;margin-bottom:5px">
											<span id="barcodeNama"></span>
										</div>

										<svg id="barcodeSvg"></svg>
									</div>

								</div>

								<div class="modal-footer">
									<button type="button"
											class="btn btn-success"
											onclick="printBarcode()">
										<i class="fa fa-print"></i> Cetak
									</button>
								</div>

							</div>
						</div>
					</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
function openBarcode(nama, barcode) {

    $('#barcodeNama').text(nama);

    JsBarcode("#barcodeSvg", barcode, {
        format: "CODE128",
        width: 2,
        height: 60,
        displayValue: true,
        fontSize: 14
    });

    $('#modalBarcode').modal('show');
}

function printBarcode() {
    let content = document.getElementById('printArea').innerHTML;

    let w = window.open('', '', 'width=400,height=300');
    w.document.write(`
        <html>
        <head>
            <title>Cetak Barcode</title>
            <style>
                body {
                    text-align:center;
                    font-family: Arial;
                }
            </style>
        </head>
        <body>${content}</body>
        </html>
    `);

    w.document.close();
    w.focus();
    w.print();
    w.close();
}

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
            window.location.href = "<?php echo $base_url; ?>produk/hapus?id=" + id;
        }
    });
}
</script>
<?php
include '../layout/footer.php';
?>