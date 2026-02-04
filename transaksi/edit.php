<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: ../login");
    exit;
}
$menu_aktif = 'transaksi';
$header_menu_aktif = '';
include '../config.php';
include '../layout/header.php';

// Ambil ID dari URL
$id = isset($_GET['v']) ? intval($_GET['v']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location.href = '{$base_url}transaksi';</script>";
    exit;
}


// Ambil data lama
$stmt = $con->prepare("SELECT A.id,A.kode,A.metode_pembayaran,A.tanggal_order,A.total,A.status,B.*  FROM orders as A LEFT JOIN customer as B ON A.customer_id = B.id_customer WHERE A.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location.href = '{$base_url}transaksi';</script>";
    exit;
}

$q = $con->prepare("
    SELECT oi.*, p.nama AS nama_produk, p.foto,
           v.nama AS nama_varian
    FROM order_items oi
    LEFT JOIN produk p ON p.id_produk = oi.produk_id
    LEFT JOIN varian v ON v.id_varian = oi.varian_id
    WHERE oi.order_id = ?
");
$q->bind_param("i", $id);
$q->execute();
$items = $q->get_result();

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updated_at  = date('Y-m-d H:i:s');
    $status         = $_POST['status'];
   
    $stmt = $con->prepare("UPDATE orders SET updated_at = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssi", 
            $updated_at, 
            $status,
            $id
        );
        if ($stmt->execute()) {
            echo "
                <script>
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data berhasil diubah.',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '{$base_url}transaksi/edit?v=' + encodeURIComponent('{$id}');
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
                        window.location.href = '{$base_url}transaksi/edit?v=' + encodeURIComponent('{$id}');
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
                        <h1 class="page-heading text-gray-900 fw-bold fs-3 m-0">Detail Transaksi</h1>
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
                            <li class="breadcrumb-item text-muted">Data Transaksi</li>
                            <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
                            <li class="breadcrumb-item text-muted">Detail Transaksi</li>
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
							<a href="<?php echo $base_url;?>transaksi/" class="btn btn-warning"><i class="fa fa-backward"></i> Kembali</a>
						</div>
					</div>
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <form method="post" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kode" class="form-label">Kode Transaksi:</label>
                                            <input type="text" disabled value="<?= $data['kode'];?>" name="kode" id="kode" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="tanggal_order" class="form-label">Waktu Transaksi:</label>
                                            <input type="text" disabled value="<?= $data['tanggal_order'];?>" name="tanggal_order" id="tanggal_order" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran:</label>
                                            <input type="text" disabled value="<?= $data['metode_pembayaran'];?>" name="metode_pembayaran" id="metode_pembayaran" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="nama" class="form-label">Customer:</label>
                                            <input type="text" disabled value="<?= $data['nama'];?>" name="nama" id="nama" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="email" class="form-label">Email:</label>
                                            <input type="text" disabled value="<?= $data['email'];?>" name="email" id="email" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="foto" class="form-label">Status:</label> <br>
                                            <select name="status" id="status" class="form-control">
                                                <option <?php if($data['status']=='MENUNGGU'){ echo'selected';}?> value="MENUNGGU">MENUNGGU</option>
                                                <option <?php if($data['status']=='DIBATALKAN'){ echo'selected';}?> value="DIBATALKAN">DIBATALKAN</option>
                                                <option <?php if($data['status']=='PROSES'){ echo'selected';}?> value="PROSES">PROSES</option>
                                                <option <?php if($data['status']=='PENGIRIMAN'){ echo'selected';}?> value="PENGIRIMAN">PENGIRIMAN</option>
                                                <option <?php if($data['status']=='SELESAI'){ echo'selected';}?> value="SELESAI">SELESAI</option>
                                            </select>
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
                <div class="card card-flush mb-4 mt-2">
                    <div class="card-body">
                        <h5>Produk Dipesan</h5>

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="80">Foto</th>
                                    <th>Produk</th>
                                    <th width="70">Qty</th>
                                    <th width="130">Harga</th>
                                    <th width="130">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $items->fetch_assoc()): ?>
                                <tr>
                                    <td><img src="<?= $row['foto'] ?>" width="70"></td>

                                    <td>
                                        <?= $row['nama_produk'] ?><br>
                                        <small class="text-muted">Varian: <?= $row['nama_varian'] ?: '-' ?></small>
                                    </td>

                                    <td><?= $row['qty'] ?></td>

                                    <!-- HARGA DARI order_items -->
                                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>

                                    <!-- SUBTOTAL DARI order_items -->
                                    <td>Rp <?= number_format($row['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>

                        <h4 class="text-right mt-3 text-danger">
                            Total: <b>Rp <?= number_format($data['total'], 0, ',', '.') ?></b>
                        </h4>
                    </div>
                </div>

                <div class="card card-flush mt-2">
                    
                    <div class="card-body pt-0">
                        <div class="mt-4">
                            <div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">Alamat Penagihan</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="perusahaan_t" class="form-label">Perusahaan:</label>
                                            <input type="text" readonly value="<?= $data['perusahaan_t'];?>" name="perusahaan_t" id="perusahaan_t" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="alamat_t" class="form-label">Alamat:</label>
                                            <input type="text" readonly value="<?= $data['alamat_t'];?>" name="alamat_t" id="alamat_t" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="provinsi_t" class="form-label">Provinsi:</label>
                                            <input type="text" readonly value="<?= $data['provinsi_t'];?>" name="provinsi_t" id="provinsi_t" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kota_t" class="form-label">Kota:</label>
                                            <input type="text" readonly value="<?= $data['kota_t'];?>" name="kota_t" id="kota_t" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kode_pos_t" class="form-label">Kode Pos:</label>
                                            <input type="text" readonly value="<?= $data['kode_pos_t'];?>" name="kode_pos_t" id="kode_pos_t" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="telepon_t" class="form-label">No Telepon:</label>
                                            <input type="text" readonly value="<?= $data['telepon_t'];?>" name="telepon_t" id="telepon_t" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="alert alert-info">Alamat Pengiriman</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="perusahaan_k" class="form-label">Perusahaan:</label>
                                            <input type="text" readonly value="<?= $data['perusahaan_k'];?>" name="perusahaan_k" id="perusahaan_k" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="alamat_k" class="form-label">Alamat:</label>
                                            <input type="text" readonly value="<?= $data['alamat_k'];?>" name="alamat_k" id="alamat_k" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="provinsi_k" class="form-label">Provinsi:</label>
                                            <input type="text" readonly value="<?= $data['provinsi_k'];?>" name="provinsi_k" id="provinsi_k" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kota_k" class="form-label">Kota:</label>
                                            <input type="text" readonly value="<?= $data['kota_k'];?>" name="kota_k" id="kota_k" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="kode_pos_k" class="form-label">Kode Pos:</label>
                                            <input type="text" readonly value="<?= $data['kode_pos_k'];?>" name="kode_pos_k" id="kode_pos_k" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4 mt-2">
                                            <label for="telepon_k" class="form-label">No Telepon:</label>
                                            <input type="text" readonly value="<?= $data['telepon_k'];?>" name="telepon_k" id="telepon_k" class="form-control">
                                        </div>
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

<?php include '../layout/footer.php'; ?>
