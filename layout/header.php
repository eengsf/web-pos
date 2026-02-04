<!DOCTYPE html>

<html lang="en">
	<!--begin::Head-->
	<head>
<base href="../../../" />
		<title>ADMIN PANEL - <?= $data_config['nama']?></title>
		<meta charset="utf-8" />
		<meta name="description" content="web pos" />
		<meta name="keywords" content="web pos" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="en_US" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="web pos" />
		<meta property="og:url" content="https://keenthemes.com/metronic" />
		<meta property="og:site_name" content="web pos" />
		<link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
		<link rel="shortcut icon" href="<?= $base_url.$data_config['logo'];?>" />
		<!--begin::Fonts(mandatory for all pages)-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
		<!--end::Fonts-->
		<!--begin::Vendor Stylesheets(used for this page only)-->
		<link href="<?php echo $base_url;?>assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
         <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
		<!--end::Vendor Stylesheets-->
		<!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
		<link href="<?php echo $base_url;?>assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
		<link href="<?php echo $base_url;?>assets/css/style.bundle.css?v=1" rel="stylesheet" type="text/css" />

		<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css"> -->

		<!-- jQuery (required for DataTables) -->
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

		<!-- DataTables JS -->
		<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
		<!--end::Global Stylesheets Bundle-->
		<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
		<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>

		<!-- Select2 CSS -->
		<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

		<!-- Select2 JS -->
		<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

		<style>
			.select2-container .select2-selection--single {
				height: calc(2.25rem + 2px); /* Menyamakan tinggi dengan input Bootstrap */
				padding-top: 0.395rem;
				padding-bottom: 0.395rem;
			}

			.select2-container .select2-selection--single .select2-selection__rendered {
				line-height: calc(2.25rem + 3px); /* Sesuaikan posisi teks */
			}
			.breadcrumb-item .text-muted{
				color:white;
			}
		</style>



	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_app_body" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
		<!--begin::Theme mode setup on page load-->
		<!--end::Theme mode setup on page load-->
		<!--begin::App-->
		<div class="d-flex flex-column flex-root app-root" id="kt_app_root">
			<!--begin::Page-->
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">
				<!--begin::Header-->
				<div id="kt_app_header" class="app-header">
					<!--begin::Header container-->
					<div class="app-container container-fluid d-flex align-items-stretch flex-stack" id="kt_app_header_container">
						<!--begin::Sidebar toggle-->
						<div class="d-flex align-items-center d-block d-lg-none ms-n3" title="Show sidebar menu">
							<div class="btn btn-icon btn-active-color-primary w-35px h-35px me-2" id="kt_app_sidebar_mobile_toggle">
								<i class="ki-outline ki-abstract-14 fs-2"></i>
							</div>
							<!--begin::Logo image-->
							<a>
								<img alt="Logo" src="<?= $base_url.$data_config['logo'];?>" class="h-30px" />
							</a>
							<!--end::Logo image-->
						</div>
						<!--end::Sidebar toggle-->
						<!--begin::Toolbar wrapper-->
						<div class="app-navbar flex-lg-grow-1" id="kt_app_header_navbar">
							
							<div class="app-navbar-item d-flex align-items-stretch flex-lg-grow-1">
								<!-- <span class="fs-1 pt-10 fw-bold text-white"><?= $data_config['keterangan'];?></span> -->
								<img src="<?= $base_url?>assets/technology.png" alt="">
							</div>
							<!-- <div class="app-navbar-item ms-1 ms-md-3">
								<div class="btn btn-icon btn-custom btn-color-gray-600 btn-light btn-active-color-primary position-relative"
									data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
									data-kt-menu-placement="bottom-end">

									<i class="ki-outline ki-notification-bing fs-2"></i>

									<?php if ($notif_count > 0): ?>
										<span class="position-absolute top-0 start-100 translate-middle badge badge-circle badge-danger fs-8">
											<?= $notif_count ?>
										</span>
									<?php endif; ?>
								</div>

								<div class="menu menu-sub menu-sub-dropdown menu-column w-250px" data-kt-menu="true">
									<div class="menu-item px-3 py-3 border-bottom">
										<span class="fw-bold">Notifikasi Terbaru</span>
									</div>

									<?php if ($notif_count > 0): ?>
										<?php while($notif = $result_notif->fetch_assoc()): ?>
											<div class="menu-item px-3 py-2 border-bottom">
												<div class="d-flex flex-column">
													<span class="fw-semibold"><?= htmlspecialchars($notif['pesan']) ?></span>
													<small class="text-muted"><?= htmlspecialchars($notif['created_by']) ?> - <?= htmlspecialchars($notif['created_at']) ?></small>
												</div>
											</div>
										<?php endwhile; ?>
									<?php else: ?>
										<div class="menu-item px-3 py-3 text-center text-muted">
											Tidak ada notifikasi
										</div>
									<?php endif; ?>

								</div>
							</div> -->
							<!--end::Notifications-->
							<!--begin::Quick links-->
							<div class="app-navbar-item ms-1 ms-md-3">
								<!--begin::Menu- wrapper-->

								<div class="btn btn-icon btn-custom btn-color-gray-600 btn-light btn-active-color-primary w-100px h-35px w-md-100px h-md-40px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
									 <i class="ki-outline ki-user fs-4">  </i><?php echo $_SESSION['nama'];?>
								</div>
								<!--begin::Menu-->
								<div class="menu menu-sub menu-sub-dropdown menu-column w-250px w-lg-325px" data-kt-menu="true">
									<!--begin::Heading-->
									<div class="d-flex flex-column flex-center bgi-no-repeat rounded-top px-9 py-10" style="background-image:url('<?php echo $base_url;?>assets/media/misc/menu-header-bg.jpg')">
										<!--begin::Title-->
										<h3 class="text-white fw-semibold mb-3">Hallo, <?php echo $_SESSION['nama'];?> [<?php echo $_SESSION['role'];?>] </h3>
								
									</div>
									<!--end::Heading-->
									
									<!--begin::View more-->
									<div class="py-2 text-center border-top">
										<a href="<?php echo $base_url;?>logout.php" class="btn btn-danger btn-sm">
										<i class="fa fa-power-off fs-5"></i>Logout</a>
									</div>
									<!--end::View more-->
								</div>
								<!--end::Menu-->
								<!--end::Menu wrapper-->
							</div>
							<!--end::Quick links-->
							
							<!--begin::Header menu toggle-->
							<!--end::Header menu toggle-->
						</div>
						<!--end::Navbar-->
					</div>
					<!--end::Header container-->
				</div>
				<!--end::Header-->
				<!--begin::Wrapper-->
				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper" style="background-color:rgba(216, 242, 255, 1)">
					<!--begin::Sidebar-->
					<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
						<div class="app-sidebar-logo flex-shrink-0 d-none d-md-flex align-items-center px-8" id="kt_app_sidebar_logo">
							<!--begin::Logo-->
							<a href="<?php echo $base_url;?>dashboard/">
								<img alt="Logo" src="<?= $base_url.$data_config['logo'];?>" class="logo-default h-50px h-lg-80px" />
							</a>
							<!--end::Logo-->
							<!--begin::Aside toggle-->
							
							<div class="d-flex align-items-center d-lg-none ms-n3 me-1" title="Show aside menu">
								<div class="btn btn-icon btn-active-color-primary w-30px h-30px" id="kt_aside_mobile_toggle">
									<i class="ki-outline ki-abstract-14 fs-1"></i>
								</div>
							</div>
							<!--end::Aside toggle-->
						</div>
						<!--begin::sidebar menu-->
						<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
							<!--begin::Menu wrapper-->
							<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px">
								<!--begin::Menu-->
								<div class="menu menu-column menu-rounded menu-sub-indention fw-semibold px-1" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
									<!--begin:Menu item-->
									<div class="menu-item pt-5">
										<!--begin:Menu content-->
										<div class="menu-content">
											<span class="menu-heading fw-bold text-uppercase fs-7">Apps</span>
										</div>
										<!--end:Menu content-->
									</div>
									<!--end:Menu item-->
									<?php
										$role = $_SESSION['role'];
										$sql_menu = "SELECT * FROM m_menu WHERE kode_role = '$role' AND (jenis = 'single' OR jenis = 'master') ORDER BY urutan ASC";
										$result_menu = $con->query($sql_menu);	
									 	if ($result_menu->num_rows > 0): 
             							while($row_menu = $result_menu->fetch_assoc()): 
										if($row_menu['jenis'] == 'single'){
										?>
										<div class="menu-item">
											<a class="menu-link <?php if($menu_aktif == $row_menu['kode']){ echo 'active';}?>" href="<?php echo $base_url.$row_menu['url'];?>">
												<span class="menu-icon position-relative">
													<img src="<?= $base_url?>assets/<?= $row_menu['gambar']?>" height="35">
												</span>
												<span class="menu-title"><?= $row_menu['nama']?></span>
											</a>
										</div>
										<?php } else {
										$mstr = $row_menu['kode'];
										$sql_sub = "SELECT * FROM m_menu WHERE master_kode = '$mstr' AND jenis = 'sub' AND kode_role = '$role' ORDER BY urutan ASC";
										$result_sub = $con->query($sql_sub);
										?>
										<div data-kt-menu-trigger="click" class="menu-item <?php if($header_menu_aktif == $mstr){ echo 'here show';}?>" menu-accordion>
											<span class="menu-link">
												<span class="menu-icon">
													<img src="<?= $base_url?>assets/<?= $row_menu['gambar']?>" height="35">
												</span>
												<span class="menu-title"><?= $row_menu['nama']?></span>
												<span class="menu-arrow"></span>
											</span>
											<div class="menu-sub menu-sub-accordion">
												<?php
												if ($result_sub->num_rows > 0): 
             									while($row_sub = $result_sub->fetch_assoc()): 
												?>
												<div class="menu-item">
													<a class="menu-link <?php if($menu_aktif == $row_sub['kode']){ echo 'active';}?>" href="<?php echo $base_url.$row_sub['url'];?>">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title"><?= $row_sub['nama']?></span>
													</a>
												</div>
												<?php endwhile; endif;?>
												
											</div>
										</div>
										<?php }?>
										<?php endwhile; endif;?>
									
								</div>
								<!--end::Menu-->
							</div>
							<!--end::Menu wrapper-->
						</div>
						<!--end::sidebar menu-->
						
					</div>
					<!--end::Sidebar-->