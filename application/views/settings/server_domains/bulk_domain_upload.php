<!-- 
	Added By : Maulik - 06-08-2024 bulk upload domains
-->

<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
	.action-switch {
		float: right;
		margin-top: -50px;
	}
</style>
<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
	<div class="d-flex align-items-center">
		<div class="mr-auto">
			<h3 class="m-subheader__title m-subheader__title--separator">
				Dashboard
			</h3>
		</div>
	</div>
</div> -->
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div style="display: block;text-align: right;">
				<!-- <a href="<?= site_url(); ?>admin/user/csv_upload" class="btn btn-primary" style="margin-bottom: 10px;text-align: right;">User Bulk Upload</a> -->
			</div>
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								Bulk Domain Upload
							</h3>
						</div>
						<div class="action-switch">
							<a href="<?= site_url(); ?>admin/server-domain/list" class="btn btn-secondary">Back</a>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/server-domain/insert/csv" id="domainInsert" novalidate enctype="multipart/form-data">

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<div class="m-portlet__body">

						<div class="row col-md-12">
							<div class="col-md-4">
								<div class="form-group">
									<label>Name</label>
									<input type="file" name="domain_csv" class="form-control" required="" value="" accept=".csv" />

									<a href="<?= site_url(); ?>sample_csv/domain_sample_csv.csv" download>Download sample file</a>

								</div>
							</div>

							<div class="col-md-2" style="margin-top: 2.3rem;">
								<div class="form-group">
									<button type="Submit" class="btn btn-success">Upload</button>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>


<?php $this->load->view("layout/footer"); ?>

