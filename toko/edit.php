<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'toko';
$header_menu_aktif = '';
include '../config.php';
if (!cekAksesMenu($con, $menu_aktif)) { header("Location: {$base_url}403"); exit; }
include '../layout/header.php';
include 'edit-data.php';


?>

<!-- HTML form -->
<div class="app-main flex-column flex-row-fluid" id="kt_app_main">
    <div class="d-flex flex-column flex-column-fluid">
        <div id="kt_app_toolbar" class="app-toolbar pt-5 pt-lg-10">
            <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack flex-wrap">
                <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                    <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Detail Toko</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
                            <li class="breadcrumb-item text-muted">Data Toko</li>
                            <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
                            <li class="breadcrumb-item text-muted">Detail Toko</li>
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
							<a href="<?php echo $base_url;?>toko/" class="btn btn-warning btn-sm"><i class="fa fa-backward"></i> Kembali</a>
						</div>
					</div>
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">  
                                        <div class="mb-4 mt-2">
                                            <label for="kode_toko" class="form-label">Kode Toko:</label>
                                            <input disabled type="text" value="<?= $data['kode_toko'];?>" name="kode_toko" id="kode_toko" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">  
                                        <div class="mb-4 mt-2">
                                            <label for="nama_toko" class="form-label">Nama Toko:</label>
                                            <input type="text" value="<?= $data['nama_toko'];?>" name="nama_toko" id="nama_toko" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="alamat_toko" class="form-label">Alamat:</label>
                                            <textarea name="alamat_toko" class="form-control" id=""><?= $data['alamat_toko'];?></textarea>
                                        </div>
                                    </div>
                                   
                                    <div class="col-md-6 mt-4">
                                        <label>Provinsi</label>
                                        <select class="form-control select2" name="provinsi_toko" required>
                                        <?php while($row = $result_provinsi->fetch_assoc()):?>
                                            <option <?php if($data['provinsi_toko'] == $row['provinsi_kode']){ echo 'selected';}?> value="<?=$row['provinsi_kode']?>"><?=$row['provinsi_nama']?></option>
                                        <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kabkota_toko" class="form-label">Kota:</label>
                                            <select name="kabkota_toko" id="kabkota_toko" class="form-control select2"></select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kecamatan_toko" class="form-label">Kecamatan:</label>
                                            <select name="kecamatan_toko" id="kecamatan_toko" class="form-control select2"></select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kelurahan_toko" class="form-label">Kelurahan:</label>
                                            <select name="kelurahan_toko" id="kelurahan_toko" class="form-control select2"></select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="telepon_toko" class="form-label">No Telepon:</label>
                                            <input type="text" value="<?= $data['telepon_toko'];?>" name="telepon_toko" id="telepon_toko" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="deskripsi_toko" class="form-label">Deskripsi:</label>
                                            <textarea name="deskripsi_toko" class="form-control" id=""><?= $data['deskripsi_toko'];?></textarea>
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
<script>
$(document).ready(function () {

    let provinsi   = "<?= $data['provinsi_toko'] ?>";
    let kabkota    = "<?= $data['kabkota_toko'] ?>";
    let kecamatan  = "<?= $data['kecamatan_toko'] ?>";
    let kelurahan  = "<?= $data['kelurahan_toko'] ?>";

    // LOAD KAB/KOTA
    function loadKabkota() {
        $.post("<?= $path_ajax ?>ajax/get_kabkota.php", {
            provinsi_kode: provinsi,
            selected: kabkota
        }, function (res) {
            $('#kabkota_toko').html(res);
            loadKecamatan();
        });
    }

    // LOAD KECAMATAN
    function loadKecamatan() {
        $.post("<?= $path_ajax ?>ajax/get_kecamatan.php", {
            kabkota_kode: kabkota,
            selected: kecamatan
        }, function (res) {
            $('#kecamatan_toko').html(res);
            loadKelurahan();
        });
    }

    // LOAD KELURAHAN
    function loadKelurahan() {
        $.post("<?= $path_ajax ?>ajax/get_kelurahan.php", {
            kecamatan_kode: kecamatan,
            selected: kelurahan
        }, function (res) {
            $('#kelurahan_toko').html(res);
        });
    }

    // JALANKAN SAAT EDIT
    if (provinsi !== '') {
        loadKabkota();
    }

    // EVENT CHANGE MANUAL
    $('#provinsi_toko').change(function () {
        provinsi = $(this).val();
        $('#kabkota_toko').html('');
        $('#kecamatan_toko').html('');
        $('#kelurahan_toko').html('');
        loadKabkota();
    });

    $('#kabkota_toko').change(function () {
        kabkota = $(this).val();
        $('#kecamatan_toko').html('');
        $('#kelurahan_toko').html('');
        loadKecamatan();
    });

    $('#kecamatan_toko').change(function () {
        kecamatan = $(this).val();
        $('#kelurahan_toko').html('');
        loadKelurahan();
    });

});
</script>

<?php include '../layout/footer.php'; ?>
