<?php
    $this->load->view("layout/header");
?>
<style type="text/css">
	.action-switch {
		float: right;
		margin-top: -50px;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								Bulk Downtime Reason Upload
							</h3>
						</div>
						<div class="action-switch">
							<a href="<?= site_url('admin/reason/master/downtime/reason/add'); ?>" class="btn btn-secondary">Back</a>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>/admin/reason_master/ReasonMasterController/downtimeReasonInsertCSV" id="userInsert" novalidate enctype="multipart/form-data">
					<div class="m-portlet__body">
						<div class="row col-md-12">
							<div class="col-md-6">
								<div class="form-group">
									<!-- <label>Name</label> -->
									<input type="file" name="user_csv" class="form-control" required="" value="" accept=".csv" />

									<!-- <a href="<?= site_url(); ?>sample_csv/user_add_csv_techfiles.csv" download>Download sample file</a> -->

								</div>
							</div>
							<div class="col-md-12" style="margin-top: 2.3rem;">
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


