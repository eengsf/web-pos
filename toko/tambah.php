<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: ../../login");
}
$menu_aktif = 'toko';
$header_menu_aktif = '';
include '../config.php';
if (!cekAksesMenu($con, $menu_aktif)) { header("Location: {$base_url}403"); exit; }
include '../layout/header.php';
include 'tambah-data.php';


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
											<h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Tambah Data Toko</h1>
											<!--end::Title-->
											<!--begin::Breadcrumb-->
											<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
												
												<li class="breadcrumb-item text-muted">Data Toko</li>
                                                <!--begin::Item-->
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-500 w-5px h-2px"></span>
												</li>
												<!--begin::Item-->
												<li class="breadcrumb-item text-muted">Tambah Data Toko</li>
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
                                                <form method="post" action="<?php echo $base_url;?>toko/tambah" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-md-12 text-end">
                                                            <a href="<?php echo $base_url;?>toko/" class="btn btn-warning btn-sm"><i class="fa fa-backward"></i>Kembali</a>
                                                        </div>
                                                        
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="nama" class="form-label">Nama Toko:</label>
                                                                <input type="text" name="nama" id="nama" class="form-control" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="alamat" class="form-label">Alamat:</label>
                                                                <textarea name="alamat" id="alamat" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="password" class="form-label">Provinsi</label>
                                                            <div class="input-group">
                                                                <select name="provinsi" id="provinsi" class="form-control">
                                                                    <option value="">-- Pilih Provinsi --</option>
                                                                    <?php while($row = $result_prov->fetch_assoc()){?>
                                                                        <option value="<?= $row['provinsi_kode']?>"><?= $row['provinsi_nama'];?></option>
                                                                    <?php }?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="password" class="form-label">Kabupaten / Kota</label>
                                                            <div class="input-group">
                                                                <select name="kabkota" id="kabkota" class="form-control">
                                                                    <option value="">-- Pilih Kabupaten/Kota --</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="password" class="form-label">Kecamatan</label>
                                                            <div class="input-group">
                                                                <select name="kecamatan" id="kecamatan" class="form-control">
                                                                    <option value="">-- Pilih Kecamatan --</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="password" class="form-label">Kelurahan</label>
                                                            <div class="input-group">
                                                                <select name="kelurahan" id="kelurahan" class="form-control">
                                                                    <option value="">-- Pilih Kelurahan --</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="deskripsi_toko" class="form-label">Deskripsi:</label>
                                                                <textarea name="deskripsi_toko" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="telepon_toko" class="form-label">Telepon:</label>
                                                                <input type="text" name="telepon_toko" id="telepon_toko" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('#provinsi').change(function () {
    let provinsi_kode = $(this).val();
    $('#kabkota').html('<option value="">Loading...</option>');
    if (provinsi_kode !== '') {
        $.ajax({
            url: '<?= $path_ajax?>ajax/get_kabkota.php',
            type: 'POST',
            data: { provinsi_kode: provinsi_kode },
            dataType: 'html',
            success: function (response) {
                $('#kabkota').html(response);
            },
            error: function () {
                $('#kabkota').html('<option value="">Gagal mengambil data</option>');
            }
        });
    } else {
        $('#kabkota').html('<option value="">-- Pilih Kabupaten/Kota --</option>');
    }
});
$('#kabkota').change(function () {
    let kabkota_kode = $(this).val();
    $('#kecamatan').html('<option value="">Loading...</option>');
    if (kabkota_kode !== '') {
        $.ajax({
            url: '<?= $path_ajax?>ajax/get_kecamatan.php',
            type: 'POST',
            data: { kabkota_kode: kabkota_kode },
            dataType: 'html',
            success: function (response) {
                $('#kecamatan').html(response);
            },
            error: function () {
                $('#kecamatan').html('<option value="">Gagal mengambil data</option>');
            }
        });
    } else {
        $('#kecamatan').html('<option value="">-- Pilih Kecamatan --</option>');
    }
});
$('#kecamatan').change(function () {
    let kecamatan_kode = $(this).val();
    $('#kelurahan').html('<option value="">Loading...</option>');
    if (kecamatan_kode !== '') {
        $.ajax({
            url: '<?= $path_ajax?>ajax/get_kelurahan.php',
            type: 'POST',
            data: { kecamatan_kode: kecamatan_kode },
            dataType: 'html',
            success: function (response) {
                $('#kelurahan').html(response);
            },
            error: function () {
                $('#kelurahan').html('<option value="">Gagal mengambil data</option>');
            }
        });
    } else {
        $('#kelurahan').html('<option value="">-- Pilih kelurahan --</option>');
    }
});
</script>

<?php
include '../layout/footer.php';
?>