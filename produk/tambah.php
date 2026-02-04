<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: ../../login");
}
$menu_aktif = 'produk';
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
											<h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Tambah Data Produk</h1>
											<!--end::Title-->
											<!--begin::Breadcrumb-->
											<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
												
												<li class="breadcrumb-item text-muted">Data Produk</li>
                                                <!--begin::Item-->
												<li class="breadcrumb-item">
													<span class="bullet bg-gray-500 w-5px h-2px"></span>
												</li>
												<!--begin::Item-->
												<li class="breadcrumb-item text-muted">Tambah Data Produk</li>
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
                                                <form method="post" action="<?php echo $base_url;?>produk/tambah" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-md-12 text-end">
                                                            <a href="<?php echo $base_url;?>produk/" class="btn btn-warning"><i class="fa fa-backward"></i>Kembali</a>
                                                        </div>
                                                        
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="toko_kode" class="form-label">Toko:</label>
                                                                <select name="toko_kode" id="toko_kode" class="form-control" required>
                                                                    <?php if($_SESSION['role'] == 'SADM'){?>
                                                                    <option value="">-Pilih Toko-</option>
                                                                    <?php if ($result_toko->num_rows > 0): 
                                                                         while($row = $result_toko->fetch_assoc()): $i++;?>
                                                                    <option value="<?=$row['kode_toko'];?>"><?= $row['nama_toko'];?>  [<?= $row['kode_toko'];?>]</option>
                                                                    <?php endwhile;
                                                                    endif; ?>
                                                                    <?php }else{?>
                                                                    <option value="<?= $_SESSION['kode']?>">[<?= $_SESSION['nama_toko']?>]</option>
                                                                    <?php }?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="nama" class="form-label">Nama Produk:</label>
                                                                <input type="text" name="nama" id="nama" class="form-control" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="pid" class="form-label">PID:</label>
                                                                <input type="text" name="pid" id="pid" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="deskripsi" class="form-label">Deskripsi:</label>
                                                                <textarea name="deskripsi" class="form-control"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="harga" class="form-label">Harga:</label>
                                                                <input type="text" name="harga" id="harga" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="diskon" class="form-label">% Diskon:</label>
                                                                <input type="text" name="diskon" id="diskon" class="form-control" value="0" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                                            </div>
                                                        </div> -->
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="stok" class="form-label">Stok:</label>
                                                                <input type="text" name="stok" id="stok" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="satuan" class="form-label">Satuan:</label>
                                                                <select name="satuan" id="satuan" class="form-control" required>
                                                                    <option value="">-Pilih Satuan-</option>
                                                                    <?php $i=0; if ($result_satuan->num_rows > 0): 
                                                                         while($row = $result_satuan->fetch_assoc()): $i++;?>
                                                                    <option value="<?=$row['satuan'];?>"><?= $row['satuan'];?></option>
                                                                    <?php endwhile;
                                                                     endif; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="kategori" class="form-label">Kategori & Sub Kategori:</label>
                                                                <select name="kategori" id="kategori" class="form-control" required>
                                                                    <option value="">-Pilih Kategori & Sub Kategori-</option>
                                                                    <?php $i=0; if ($result->num_rows > 0): 
                                                                         while($row = $result->fetch_assoc()): $i++;?>
                                                                    <option value="<?=$row['id_sub_kategori'].'~'.$row['kategori_id']?>"><?= $row['nama_kategori'];?> - <?= $row['nama'];?></option>
                                                                    <?php endwhile;
                                                                     endif; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-4 mt-2">
                                                                <label for="foto" class="form-label">Foto:</label>
                                                                <input type="file" name="foto" id="foto" class="form-control" required>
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
include '../layout/footer.php';
?>