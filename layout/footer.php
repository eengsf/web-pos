

	<div class="container mb-6 mt-0">
		<div class="card p-4 bg-secondary">
			<span class="text-center fs-8">POS - WEB © 2025</span>
		</div>
		
	</div>						
	<script>
		$(document).ready(function() {
        	$('#select2').select2({
            	placeholder: "-Pilih-",
            	allowClear: true,
				width: '100%',
        	});
    	});
		
	</script>
</div>
				<!--end::Wrapper-->
			</div>
			<!--end::Page-->
		</div>
		<!--end::App-->
		
		<script>var hostUrl = "<?php echo $base_url;?>assets/";</script>
		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
		<script src="<?php echo $base_url;?>assets/plugins/global/plugins.bundle.js"></script>
		<script src="<?php echo $base_url;?>assets/js/scripts.bundle.js"></script>
		<!--end::Global Javascript Bundle-->
		<!--begin::Vendors Javascript(used for this page only)-->
		<script src="<?php echo $base_url;?>assets/plugins/custom/datatables/datatables.bundle.js"></script>
		<!--end::Vendors Javascript-->
		<!--begin::Custom Javascript(used for this page only)-->
		<script src="<?php echo $base_url;?>assets/js/custom/apps/ecommerce/sales/listing.js"></script>
		<script src="<?php echo $base_url;?>assets/js/widgets.bundle.js"></script>
		<script src="<?php echo $base_url;?>assets/js/custom/widgets.js"></script>
		<script src="<?php echo $base_url;?>assets/js/custom/apps/chat/chat.js"></script>
		<script src="<?php echo $base_url;?>assets/js/custom/utilities/modals/upgrade-plan.js"></script>
		<script src="<?php echo $base_url;?>assets/js/custom/utilities/modals/create-campaign.js"></script>
		<script src="<?php echo $base_url;?>assets/js/custom/utilities/modals/users-search.js"></script>
		<!--end::Custom Javascript-->
		<!--end::Javascript-->
	</body>
	<!--end::Body-->
</html>