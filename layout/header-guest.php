<!DOCTYPE html>

<html lang="en">
	<!--begin::Head-->
	<head>
<base href="../../../" />
		<title>SECURITY MANAGEMENT SYSTEM UPP KLB 2</title>
		<meta charset="utf-8" />
		<meta name="description" content="terumbu karang" />
		<meta name="keywords" content="terumbu karang" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="en_US" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="terumbu karang" />
		<meta property="og:url" content="https://keenthemes.com/metronic" />
		<meta property="og:site_name" content="terumbu karang" />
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
		<link href="<?php echo $base_url;?>assets/css/style.bundle.css" rel="stylesheet" type="text/css" />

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
					<div class="app-container container-fluid d-flex align-items-stretch flex-stack" id="kt_app_header_container" >
						<!--begin::Sidebar toggle-->
						<div class="d-flex align-items-center d-block d-lg-none ms-n3" title="Show sidebar menu">
							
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
								<span class="fs-1 pt-10 fw-bold text-white"></span>
							</div>
							
							<!--end::Notifications-->
							<!--begin::Quick links-->
							<div class="app-navbar-item ms-1 ms-md-3">
								<!--begin::Menu- wrapper-->

								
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
				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
					<!--begin::Sidebar-->
					<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
						<div class="app-sidebar-logo flex-shrink-0 d-none d-md-flex align-items-center px-8" id="kt_app_sidebar_logo">
							<!--begin::Logo-->
							
							<img alt="Logo" src="<?= $base_url.$data_config['logo'];?>" class="logo-default h-50px h-lg-80px" />
							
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
											<span class="menu-heading fw-bold text-uppercase fs-7">Monitoring</span>
										</div>
										<!--end:Menu content-->
									</div>
									
									<div class="menu-item">
										<a class="menu-link <?php if($menu_aktif == 'paket'){ echo 'active';}?>" href="<?php echo $base_url;?>guest/paket">
											<span class="menu-icon position-relative">
												<img src="<?= $base_url?>assets/box.png" height="35">
											</span>
											<span class="menu-title">Monitoring Paket</span>
										</a>
									</div>
									<div class="menu-item">
										<a class="menu-link <?php if($menu_aktif == 'dokumen'){ echo 'active';}?>" href="<?php echo $base_url;?>guest/dokumen">
											<span class="menu-icon position-relative">
												<img src="<?= $base_url?>assets/documentation.png" height="35">
											</span>
											<span class="menu-title">Monitoring Dokumen</span>
										</a>
									</div>
									<!-- end menu karangku  -->
									
									
									
									
									
									
								</div>
								<!--end::Menu-->
							</div>
							<!--end::Menu wrapper-->
						</div>
						<!--end::sidebar menu-->
						
					</div>
					<!--end::Sidebar-->