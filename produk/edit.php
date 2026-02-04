<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'produk';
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
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Edit Data Produk</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
                            <li class="breadcrumb-item text-muted">Data Produk</li>
                            <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
                            <li class="breadcrumb-item text-muted">Edit Data Produk</li>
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
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kode" class="form-label">Kode Produk:</label>
                                            <input type="text" disabled value="<?= $data['kode'];?>" name="kode" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="nama_toko" class="form-label">Toko:</label>
                                            <input type="text" disabled value="<?= $data['nama_toko'];?>"  class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="nama" class="form-label">Nama:</label>
                                            <input type="text" value="<?= $data['nama'];?>" name="nama" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="deskripsi" class="form-label">Deskripsi:</label>
                                            <textarea name="deskripsi" class="form-control" id="deskripsi"><?= $data['deskripsi'];?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="harga" class="form-label">Harga:</label>
                                            <input type="text" value="<?= $data['harga'];?>" name="harga" id="harga" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="pid" class="form-label">PID:</label>
                                            <input type="text" value="<?= $data['pid'];?>" name="pid" id="pid" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="stok" class="form-label">Stok:</label>
                                            <input type="text" value="<?= $data['stok'];?>" name="stok" id="stok" class="form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="satuan" class="form-label">Satuan:</label>
                                            <select name="satuan" id="satuan" class="form-control" required>
                                                <?php $i=0; if ($result_satuan->num_rows > 0): 
                                                 while($row = $result_satuan->fetch_assoc()): $i++;?>
                                                <option <?php if($data['satuan'] == $row['satuan']){ echo 'selected'; }?> value="<?=$row['satuan']?>"><?= $row['satuan'];?></option>
                                                <?php endwhile; endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kategori" class="form-label">Kategori & Sub Kategori:</label>
                                            <select name="kategori" id="kategori" class="form-control" required>
                                                <?php $i=0; if ($result->num_rows > 0): 
                                                 while($row = $result->fetch_assoc()): $i++;?>
                                                <option <?php if($data['sub_kategori_id'] == $row['id_sub_kategori']){ echo 'selected'; }?> value="<?=$row['id_sub_kategori'].'~'.$row['kategori_id']?>"><?= $row['nama_kategori'];?> - <?= $row['nama'];?></option>
                                                <?php endwhile; endif; ?>
                                            </select>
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
