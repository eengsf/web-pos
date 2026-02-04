<?php
session_start();
if(empty($_SESSION['user_id'])){
    header("Location: /web-pos/login");
    exit; 
}
$menu_aktif = 'dashboard';
$header_menu_aktif = '';
include '../config.php';
include '../layout/header.php';

$kode_toko = isset($_GET['kode_toko']) ? $_GET['kode_toko'] : '';

$filter_toko = '';
$filter_toko2 = '';
if (!empty($kode_toko)) {
    $filter_toko = " AND toko_kode = '$kode_toko'";
    $filter_toko2 = " AND p.toko_kode = '$kode_toko'";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note          = $_POST['note'];
	$id_p = 1;
	$sql = "UPDATE perusahaan SET note = ? WHERE id_perusahaan = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("si", $note, $id_p);
	if ($stmt->execute()) {
        echo "
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'note berhasil diperbarui.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = '{$base_url}dashboard/';
            });
        </script>";
    } else {
        echo "Gagal mengupdate data: " . $stmt->error;
    }

    $stmt->close();

    
}

?>
<?php if (isset($_GET['hapus']) && $_GET['hapus'] == 'success'): ?>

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
											<h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">Dashboard</h1>
											<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0">
												<li class="breadcrumb-item text-muted">
													<a href="index.html" class="text-muted text-hover-primary">Dashboard</a>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
							<!--end::Toolbar-->
							<!--begin::Content-->
							<div id="kt_app_content" class="app-content flex-column-fluid">
								<div id="kt_app_content_container" class="app-container container-xxl">
									<div class="card card-flush mt-1">
										<div class="card-header align-items-center py-5 gap-2 gap-md-5">
											<h2 class="text-info text-center pt-4"><?= date('l, d-m-Y')?></h2>
                                            <form method="GET" class="row g-3 mb-4">
                                                <div class="col-md-12">
                                                    <select name="kode_toko" class="form-select" onchange="this.form.submit()">
                                                        <option value="">-- Semua Toko --</option>
                                                        <?php
                                                        $qToko = $con->query("SELECT kode_toko, nama_toko FROM toko");
                                                        while ($toko = $qToko->fetch_assoc()) {
                                                            $selected = ($kode_toko == $toko['kode_toko']) ? 'selected' : '';
                                                            echo "<option value='{$toko['kode_toko']}' $selected>{$toko['nama_toko']}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </form>
										</div>
										<div class="card-body">
											<div class="row">
                                                <div class="col-md-12">
                                                    <div class="alert alert-info text-center"> <h2 class="">Selamat Datang di Web Admin Panel <?= $data_config['nama']?></h2></div>
                                                </div>
												<div class="col-md-3">
                                                    <div class="card" style="border-radius:15px;">
                                                        <div class="card-header">
                                                            <h2 class="text-end pt-6">Produk</h2>
                                                        </div>
                                                        <div class="card-body">
                                                            <?php 
                                                            $sql = "SELECT COUNT(*) AS total FROM produk WHERE 1=1 $filter_toko";
                                                            $result = $con->query($sql);
                                                            $row = mysqli_fetch_assoc($result);
                                                            ?>
                                                            <div class="row">
                                                                <div class="col-md-5">
                                                                    <img src="<?= $base_url?>assets/box.png" height="80"> 
                                                                </div>
                                                                <div class="col-md-7">
                                                                    <div class="row">
                                                                        
                                                                        <div class="col-md-12">
                                                                            <h5 class="text-dark text-end fs-5 alert alert-warning" style="font-size:24px;">  Jumlah: <?= $row['total']?></h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card" style="border-radius:15px;">
                                                        <div class="card-header">
                                                            <h2 class="text-end pt-6">Customer</h2>
                                                        </div>
                                                        <div class="card-body">
                                                            <?php 
                                                            $sql = "SELECT COUNT(*) AS total FROM customer";
                                                            $result = $con->query($sql);
                                                            $row = mysqli_fetch_assoc($result);
                                                            ?>
                                                            <div class="row">
                                                                <div class="col-md-5">
                                                                    <img src="<?= $base_url?>assets/guest-list.png" height="80"> 
                                                                </div>
                                                                <div class="col-md-7">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <h5 class="text-dark text-end fs-5 alert alert-warning" style="font-size:24px;">  Jumlah: <?= $row['total']?></h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>  
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card" style="border-radius:15px;">
                                                        <div class="card-header">
                                                            <h2 class="text-end pt-6">Transaksi</h2>
                                                        </div>
                                                        <div class="card-body">
                                                            <?php 
                                                            $sql = "SELECT COUNT(*) AS total FROM transaksi WHERE status_transaksi = 'Y' $filter_toko";
                                                            $result = $con->query($sql);
                                                            $row = mysqli_fetch_assoc($result);
                                                            ?>
                                                            <div class="row">
                                                                <div class="col-md-5">
                                                                    <img src="<?= $base_url?>assets/borrow.png" height="80"> 
                                                                </div>
                                                                <div class="col-md-7">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <h5 class="text-dark text-end fs-5 alert alert-warning" style="font-size:24px;">  Jumlah: <?= $row['total']?></h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>                                                    
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="card" style="border-radius:15px;">
                                                        <div class="card-header">
                                                            <h2 class="text-end pt-6">Toko</h2>
                                                        </div>
                                                        <div class="card-body">
                                                            <?php 
                                                            $sql = "SELECT COUNT(*) AS total FROM toko";
                                                            $result = $con->query($sql);
                                                            $row = mysqli_fetch_assoc($result);
                                                            ?>
                                                            <div class="row">
                                                                <div class="col-md-5">
                                                                    <img src="<?= $base_url?>assets/store.png" height="80"> 
                                                                </div>
                                                                <div class="col-md-7">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <h5 class="text-dark text-end fs-5 alert alert-warning" style="font-size:24px;">  Jumlah: <?= $row['total']?></h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>                                                    
                                                </div>
                                                <div class="col-md-12 mt-2">
                                                    <div class="card" style="border-radius:15px;">
                                                        <div class="card-header">
                                                            <h2 class="text-end pt-6">Transaksi Toko</h2>
                                                        </div>
                                                        <div class="card-body">
                                                            <?php
                                                            $where = "WHERE status_transaksi = 'Y'";
                                                            if (!empty($kode_toko)) {
                                                                $where .= " AND toko_kode = '$kode_toko'";
                                                            }

                                                            $sqlChart = "
                                                                SELECT 
                                                                    toko.nama_toko,
                                                                    DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
                                                                    COUNT(*) AS total
                                                                FROM transaksi
                                                                LEFT JOIN toko ON toko.kode_toko = transaksi.toko_kode
                                                                $where
                                                                GROUP BY toko.nama_toko, bulan
                                                                ORDER BY bulan ASC
                                                            ";

                                                            $resultChart = $con->query($sqlChart);

                                                            $dataChart = [];
                                                            $labels = [];

                                                            while ($row = $resultChart->fetch_assoc()) {
                                                                $labels[$row['bulan']] = $row['bulan'];
                                                                $dataChart[$row['nama_toko']][$row['bulan']] = $row['total'];
                                                            }

                                                            $labels = array_values($labels);
                                                            $datasets = [];

                                                            $colors = [
                                                                '#0d6efd', '#198754', '#ffc107', '#dc3545',
                                                                '#6f42c1', '#20c997', '#fd7e14'
                                                            ];

                                                            $i = 0;
                                                            foreach ($dataChart as $toko => $bulans) {
                                                                $data = [];
                                                                foreach ($labels as $bulan) {
                                                                    $data[] = $bulans[$bulan] ?? 0;
                                                                }

                                                                $datasets[] = [
                                                                    'label' => $toko,
                                                                    'data' => $data,
                                                                    'backgroundColor' => $colors[$i % count($colors)]
                                                                ];
                                                                $i++;
                                                            }
                                                            ?>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <canvas id="chartTransaksi" height="100"></canvas>
                                                                </div>
                                                                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                                                                <script>
                                                                const ctx = document.getElementById('chartTransaksi').getContext('2d');

                                                                new Chart(ctx, {
                                                                    type: 'bar',
                                                                    data: {
                                                                        labels: <?= json_encode($labels) ?>,
                                                                        datasets: <?= json_encode($datasets) ?>
                                                                    },
                                                                    options: {
                                                                        responsive: true,
                                                                        plugins: {
                                                                            legend: {
                                                                                position: 'top'
                                                                            },
                                                                            title: {
                                                                                display: true,
                                                                                text: 'Jumlah Transaksi Per Cabang Setiap Bulan'
                                                                            }
                                                                        },
                                                                        scales: {
                                                                            y: {
                                                                                beginAtZero: true
                                                                            }
                                                                        }
                                                                    }
                                                                });
                                                                </script>
                                                            </div>
                                                        </div>
                                                    </div>                                                    
                                                </div>
                                                <div class="col-md-12 mt-2">
                                                    <div class="card" style="border-radius:15px;">
                                                        <div class="card-header bg-info text-white">
                                                            <h2 class="text-center pt-4 text-white">Produk Berdasarkan Penjualan</h2>
                                                        </div>
                                                        <div class="card-body" style="background-color:#fff;">
                                                            <?php
                                                            // Ambil total penjualan per produk
                                                            $sqlProduk = "
                                                                SELECT p.nama, p.satuan, SUM(td.qty) AS total_terjual
                                                                FROM produk p
                                                                LEFT JOIN transaksi_detail td ON td.produk_id = p.id_produk
                                                                LEFT JOIN transaksi t ON t.kode_transaksi = td.kode_transaksi AND t.status_transaksi='Y'
                                                                WHERE 1=1 $filter_toko2
                                                                GROUP BY p.id_produk
                                                                ORDER BY total_terjual DESC
                                                            ";
                                                            $resultProduk = $con->query($sqlProduk);

                                                            $produk = [];
                                                            while($row = $resultProduk->fetch_assoc()){
                                                                $produk[] = $row;
                                                            }

                                                            // Tentukan kategori
                                                            $jumlahProduk = count($produk);
                                                            $terlaris = [];
                                                            $sedang = [];
                                                            $tidak_laku = [];

                                                            foreach($produk as $p){
                                                                if($p['total_terjual'] > 0){
                                                                    $terlaris[] = $p;
                                                                } else {
                                                                    $tidak_laku[] = $p;
                                                                }
                                                            }

                                                            $topCount = ceil($jumlahProduk * 0.3); // top 30% sebagai terlaris
                                                            $terlaris = array_slice($terlaris, 0, $topCount);
                                                            $sedang = array_slice($produk, $topCount, $jumlahProduk - $topCount - count($tidak_laku));
                                                            ?>

                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <div style="max-height:300px; overflow-y:auto;">
                                                                        <table class="table table-bordered mb-0">
                                                                            <thead class="bg-success text-white">
                                                                                <tr>
                                                                                    <th class="text-white">Produk Terlaris</th>
                                                                                    <th class="text-white">Terjual</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach($terlaris as $p): ?>
                                                                                    <tr>
                                                                                        <td><?= $p['nama'] ?></td>
                                                                                        <td><?= $p['total_terjual'].' '.$p['satuan'] ?></td>
                                                                                    </tr>
                                                                                <?php endforeach; ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <div style="max-height:300px; overflow-y:auto;">
                                                                        <table class="table table-bordered mb-0">
                                                                            <thead class="bg-warning text-dark">
                                                                                <tr>
                                                                                    <th class="text-white">Produk Sedang</th>
                                                                                    <th class="text-white">Terjual</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach($sedang as $p): ?>
                                                                                    <tr>
                                                                                        <td><?= $p['nama'] ?></td>
                                                                                        <td><?= $p['total_terjual'].' '.$p['satuan'] ?></td>
                                                                                    </tr>
                                                                                <?php endforeach; ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <div style="max-height:300px; overflow-y:auto;">
                                                                        <table class="table table-bordered mb-0">
                                                                            <thead class="bg-danger text-white">
                                                                                <tr>
                                                                                    <th class="text-white">Produk Tidak Laku</th>
                                                                                    <th class="text-white">Terjual</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <?php foreach($tidak_laku as $p): ?>
                                                                                    <tr>
                                                                                        <td><?= $p['nama'] ?></td>
                                                                                        <td><?= '0 '.$p['satuan'] ?></td>
                                                                                    </tr>
                                                                                <?php endforeach; ?>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8 mt-2">
                                                    <div class="card" style="border-radius:15px;">
                                                        <div class="card-header bg-danger">
                                                            <h2 class="text-center pt-4 text-white">Produk Minim Stok</h2>
                                                        </div>
                                                        <div class="card-body" style="background-color:#fff;">
                                                            <?php
                                                            // Filter toko jika ada
                                                            $filter_toko2 = '';
                                                            if(!empty($kode_toko)){
                                                                $filter_toko2 = " AND p.toko_kode = '$kode_toko'";
                                                            }

                                                            // Ambil produk yang minim stok
                                                            $sqlMinStok = "
                                                                SELECT p.id_produk, p.nama, p.satuan, p.stok, p.minimal_stok, t.nama_toko
                                                                FROM produk p
                                                                LEFT JOIN toko t ON p.toko_kode = t.kode_toko
                                                                WHERE p.stok <= p.minimal_stok $filter_toko2
                                                                ORDER BY p.stok ASC
                                                            ";
                                                            $resultMinStok = $con->query($sqlMinStok);
                                                            ?>

                                                            <form method="POST" action="<?= $base_url ?>dashboard/create_po.php">
                                                                <div class="mb-2">
                                                                    <div class="row">
                                                                        <div class="col-md-1">
                                                                            <label>Jumlah PO:</label>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <input type="number" name="jumlah_po" class="form-control" required>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <button type="submit" class="btn btn-info btn-sm pt-2">
                                                                                <i class="fa fa-plus"></i> Buat PO Semua
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div style="max-height:300px; overflow-y:auto;">
                                                                    <table class="table table-bordered mb-0">
                                                                        <thead class="bg-danger text-white">
                                                                            <tr>
                                                                                <th><input type="checkbox" id="checkAll"></th>
                                                                                <th class="text-white" width="5%">No</th>
                                                                                <th class="text-white">Toko/Cabang</th>
                                                                                <th class="text-white">Produk</th>
                                                                                <th class="text-white">Stok</th>
                                                                                <th class="text-white">Minimal Stok</th>
                                                                                <th class="text-white">Jumlah PO</th>
                                                                                <th class="text-white">Aksi</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php $no=0; while($p = $resultMinStok->fetch_assoc()): $no++?>
                                                                                <?php $jumlah_po = ($p['minimal_stok'] + 10) - $p['stok']; ?>
                                                                                <tr>
                                                                                    <td>
                                                                                        <input type="checkbox" name="produk_id[]" value="<?= $p['id_produk'] ?>" data-jumlah="<?= $jumlah_po ?>">
                                                                                    </td>
                                                                                    <td><?= $no;?></td>
                                                                                    <td><?= $p['nama_toko'] ?></td>
                                                                                    <td><?= $p['nama'] ?></td>
                                                                                    <td><?= $p['stok'].' '.$p['satuan'] ?></td>
                                                                                    <td><?= $p['minimal_stok'].' '.$p['satuan'] ?></td>
                                                                                    <td><?= $jumlah_po.' '.$p['satuan'] ?></td>
                                                                                    <td>
                                                                                        <a href="<?= $base_url ?>dashboard/create_po?produk_id=<?= $p['id_produk'] ?>&jumlah=<?= $jumlah_po ?>" class="btn btn-sm btn-success">
                                                                                            <i class="fa fa-plus"></i> Buat PO
                                                                                        </a>
                                                                                    </td>
                                                                                </tr>
                                                                            <?php endwhile; ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                <script>
                                                    // Select all checkbox
                                                    document.getElementById('checkAll').addEventListener('click', function() {
                                                        const checkboxes = document.querySelectorAll('input[name="produk_id[]"]');
                                                        checkboxes.forEach(cb => cb.checked = this.checked);
                                                    });
                                                </script>

                                                <div class="col-md-4 mt-2">
                                                    <div class="card" style="border-radius:15px;">
                                                        <div class="card-header bg-warning">
                                                            <h2 class="text-center pt-4 text-white">Daftar Purchase Order</h2>
                                                        </div>
                                                        <div class="card-body" style="background-color:#fff;">
                                                            <?php
                                                            $filter_po = '';
                                                            if(!empty($kode_toko)){
                                                                $filter_po = " AND p.toko_kode = '$kode_toko'";
                                                            }

                                                            $sqlPO = "
                                                                SELECT po.id_produk_po, po.jumlah, po.status, po.created_at,
                                                                    pr.nama AS nama_produk, pr.satuan, t.nama_toko
                                                                FROM produk_po po
                                                                JOIN produk pr ON pr.id_produk = po.produk_id
                                                                LEFT JOIN toko t ON t.kode_toko = pr.toko_kode
                                                                WHERE 1=1 $filter_po
                                                                ORDER BY po.id_produk_po DESC
                                                            ";
                                                            $resultPO = $con->query($sqlPO);
                                                            ?>

                                                            <div style="max-height:350px; overflow-y:auto;">
                                                                <table class="table table-bordered mb-0">
                                                                    <thead class="bg-warning text-dark">
                                                                        <tr>
                                                                            <th class="text-white">No</th>
                                                                            <th class="text-white">Produk & Toko</th>
                                                                            <th class="text-white">Jumlah</th>
                                                                            <th class="text-white">Aksi</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php $no=1; while($po = $resultPO->fetch_assoc()): ?>
                                                                        <tr>
                                                                            <td><?= $no++ ?></td>
                                                                            <td><?= $po['nama_produk'] ?> <br> <?= $po['nama_toko'] ?></td>
                                                                            <td><?= $po['jumlah'].' '.$po['satuan'] ?> <br>
                                                                                <span class="badge <?= $po['status']=='Menunggu'?'bg-danger':'bg-success' ?> text-white">
                                                                                    <?= $po['status'] ?>
                                                                                </span>
                                                                            </td>
                                                                           
                                                                            <td>
                                                                                <?php if($po['status']=='Menunggu'): ?>
                                                                                    <a href="<?= $base_url ?>dashboard/update_po.php?id_po=<?= $po['id_produk_po'] ?>"
                                                                                    class="btn btn-sm btn-success"
                                                                                    onclick="return confirm('Terima PO dan update stok?')">
                                                                                        Terima
                                                                                    </a>
                                                                                <?php else: ?>
                                                                                    <span class="text-muted">Selesai</span>
                                                                                <?php endif; ?>
                                                                            </td>
                                                                        </tr>
                                                                        <?php endwhile; ?>
                                                                    </tbody>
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
					</div>
<?php if(isset($_GET['po']) && $_GET['po'] == 'success'): ?>
<script>
Swal.fire({
    title: 'Berhasil!',
    text: 'PO otomatis berhasil dibuat.',
    icon: 'success',
    confirmButtonText: 'OK'
}).then(() => {
    // hapus ?po=success dari URL
    window.history.replaceState({}, document.title, window.location.pathname);
});
</script>
<?php endif; ?>

<?php if(isset($_GET['po']) && $_GET['po'] == 'failed'): ?>
<script>
Swal.fire({
    title: 'Peringatan!',
    text: 'Pilih minimal 1 produk PO.',
    icon: 'warning',
    confirmButtonText: 'OK'
}).then(() => {
    window.history.replaceState({}, document.title, window.location.pathname);
});
</script>
<?php endif; ?>
<?php if(isset($_GET['po']) && $_GET['po'] == 'received'): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        title: 'PO Diterima',
        text: 'Stok produk berhasil diperbarui.',
        icon: 'success',
        confirmButtonText: 'OK'
    }).then(() => {
        window.history.replaceState({}, document.title, window.location.pathname);
    });
});
</script>
<?php endif; ?>
<?php
include '../layout/footer.php';
?>