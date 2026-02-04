<!DOCTYPE html>
<html lang="en">
<head>
	<title><?= $app['nama']?> - <?= $app['keterangan']?></title>
    <meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="robots" content="index, follow" />
	<meta name="language" content="id" />
	<meta name="author" content="<?= $app['nama']; ?>" />
	<meta name="publisher" content="<?= $app['nama']; ?>" />
	<link rel="shortcut icon" href="<?= $app['logo'];?>" />

		<!-- Meta SEO -->
	<meta name="description" content="<?= strip_tags($app['keterangan']); ?>" />
	<meta name="keywords" content="gorden, <?= $app['nama']; ?>,<?= $app['keterangan']; ?>, distributor, produk, bisnis, <?= strtolower($app['nama']); ?>" />

    <!-- Bootstrap 4 -->
	 


    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
	 <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	<!-- Select2 JS -->
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .product-card img {
            height: 180px;
            object-fit: cover;
        }
		.logo-navbar {
			width: 120px;   /* kecil */
			height: auto;
			padding-left:15px;
		}

		@media (max-width: 576px) {
			.logo-navbar {
				width: 45px; /* lebih kecil di mobile */
			}
		}

		/* warna teks navbar */
		.navbar-nav .nav-link {
			color: #000 !important;
			font-weight: 500;
			padding-bottom: 6px;
		}

		/* garis bawah untuk menu aktif */
		.navbar-nav .active .nav-link {
			border-bottom: 3px solid #8c8f42;
		}

		.garis-bawah {
			display: inline-block;
			border-bottom: 5px solid #8c8f42;
			padding-bottom: 3px; /* opsional agar garis tidak terlalu nempel */
		}

		.garis-bawah-kanan {
			display: inline-block;
			border-bottom: 5px solid #8c8f42;
			padding-bottom: 3px;
			float: right;
		}

		.bg-pink{
			background-color:#7d804e;
			color:white;
		}

		.bg-footer{
			border: 1px solid #6e704d;
			background-color:#f2f2ed;
			color:#6e704d;
		}

		.text-pink{
			color:#8c8f42;
		}
		.fs-22{
			font-size:22px;
		}
		.fs-40{
			font-size:40px;
		}
		.fs-16{
			font-size:16px;
		}
		.fs-18{
			font-size:18px;
		}
		.fs-14{
			font-size:14px;
		}

		.fs-12{
			font-size:12px;
		}

		/* garis saat hover */
		.navbar-nav .nav-link:hover {
			color: #8c8f42 !important;
		}

		.banner-img {
			width: 100%;
			height: auto;
			object-fit: contain;
			background-color: #f5f5f5; /* opsional, biar rapi */
		}

		/* Laptop/Desktop (≥ 992px) */
		@media (min-width: 992px) {
			.banner-img {
				height: 500px;      /* tinggi tetap */
				object-fit: contain; /* gambar tidak terpotong */
				background-color: #f5f5f5; /* area kosong diberi background */
			}
		}

		.bg-produk {
			max-height: 300px;
			width: 100%;
			object-fit: cover; /* agar rapi, tidak melar */
			display: block;
		}

		.nav-search {
			position: relative;
			width: 250px;
		}

		.nav-search input {
			padding-left: 38px;
			border-radius: 20px;
		}

		.nav-search .fa-search {
			position: absolute;
			top: 50%;
			left: 12px;
			transform: translateY(-50%);
			color: #888;
		}

		.btn-lihat-semua {
			background: #ffffff;
			border: 2px solid #8d9948ff;
			color: #738635ff;
			padding: 10px 25px;
			border-radius: 30px;
			font-weight: 600;
			transition: 0.3s;
		}

		.btn-lihat-semua:hover {
			background: #b0e768ff;
			color: #fff;
		}

		.btn-kategori {
			background: #8c8f42;
			color: #fff;
			border-radius: 25px;
			padding: 8px 18px;
			font-weight: bold;
			border: none;
		}

		.btn-kategori:hover {
			background: #e9ef32ff;
			color: #fff;
		}

		.dropdown-item:hover {
			background-color: #ffe0f1;
			color: #8c8f42;
		}

		.varian-box {
			border: 2px solid #ddd;
			transition: 0.2s;
			cursor: pointer;
			background: white;
		}
		.varian-radio:checked + .varian-box {
			border: 2px solid #ff5599;
			background: #ffe6f0;
		}
		.qty-btn {
			width: 35px;
			height: 35px;
		}

    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="#">
        <img src="<?= $app['logo']; ?>" alt="Logo" class="logo-navbar" >
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item <?php if($menu_aktif == 'beranda'){ echo "active";}?>"><a class="nav-link mr-2" href="beranda">Beranda</a></li>
            <li class="nav-item <?php if($menu_aktif == 'list-produk'){ echo "active";}?>"><a class="nav-link mr-2" href="list-produk">Produk</a></li>
            <li class="nav-item <?php if($menu_aktif == 'list-toko'){ echo "active";}?>"><a class="nav-link mr-2" href="list-toko">Toko</a></li>
            <li class="nav-item <?php if($menu_aktif == 'promosi'){ echo "active";}?>"><a class="nav-link mr-2" href="promosi?diskon=1">Promosi</a></li>
            <li class="nav-item <?php if($menu_aktif == 'favorite'){ echo "active";}?>"><a class="nav-link mr-2" href="favorite">Favorite</a></li>
		</ul>
		<form action="list-produk" method="get" class="nav-search d-none d-lg-block ml-2">
            <i class="fa fa-search"></i>
            <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                   value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        </form>
		
		<a href="keranjang" class="nav-link position-relative d-none d-lg-block">
			<img style="width:25px;" src="<?= $domain.$base_url?>assets/trolley.png" alt="">
			<?php 
			$jumlah_keranjang = 0;
			if (isset($_SESSION['customer_id'])) {
				$cid = $_SESSION['customer_id'];
				$q = $con->query("SELECT SUM(qty) as total FROM cart WHERE customer_id = $cid");
				$d = $q->fetch_assoc();
				$jumlah_keranjang = $d['total'] ?? 0;
			}
			?>
			<!-- Badge jumlah keranjang -->
			<span class="badge badge-danger position-absolute" 
				style="top: 1px; right: -5px; font-size: 12px; border-radius: 50px; padding: 3px 6px;">
				<?= $jumlah_keranjang ?? 0; ?>
			</span>
		</a>
		<ul class="navbar-nav ml-2">
            <li class="nav-item <?php if($menu_aktif == 'akun-saya'){ echo "active";}?>"><a class="nav-link" href="akun-saya"><img style="width:25px;" src="<?= $domain.$base_url?>assets/user.png" alt=""> Akun</a></li>
        </ul>
		<?php if(isset($_SESSION['customer_id'])) { ?>
			<li class="nav-item dropdown ml-2">
				<a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="akunDropdown" role="button"
				data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

					<i class="fa fa-user-circle fs-22 mr-1 text-pink"></i>
				</a>

				<div class="dropdown-menu dropdown-menu-right" aria-labelledby="akunDropdown">
					<a class="dropdown-item" href="akun-saya">
						<i class="fa fa-user mr-2"></i> Akun Saya
					</a>
					<div class="dropdown-divider"></div>
					<a class="dropdown-item text-danger" href="logout-web.php">
						<i class="fa fa-sign-out-alt mr-2"></i> Logout
					</a>
				</div>
			</li>
		<?php } else { ?>
			<!-- <a href="akun-saya" class="btn btn-sm bg-pink ml-3" >
				<i class="fa fa-sign-in-alt"></i> Login
			</a> -->
		<?php } ?>


    </div>
</nav>








