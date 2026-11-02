<?php
    $this->load->view("layout/header");
?>
<style type="text/css">
	.action-switch {
		float: right;
		margin-top: -50px;
	}
	#user_csv { padding: 8px;}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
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
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<!--begin::Form-->
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>/admin/reason_master/ReasonMasterController/downtimeReasonInsertCSV" id="userInsert" novalidate enctype="multipart/form-data">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
				<div class="m-portlet__body">
					<div class="row">
						<div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">File</label>
                                <input class="form-control m-input" type="file" accept=".csv" id="user_csv" name="user_csv" required="">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="button" onclick="window.location.href='<?php echo base_url(); ?>sample_csv/downtime_reason_sample_csv.csv'" download="" class="btn btn-secondary downloadBtn" style="margin-top: 30px;"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                        </div>
					</div>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
								<button type="Submit" class="btn btn-success">
                                    Upload
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/reason/master/downtime/reason/csv_upload');?>'" class="btn btn-secondary">Cancel</button>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<!-- @Nilesh@28012026# responsive web desing -->
<style>
    @media (max-width: 767px) {
		.downloadBtn{
			margin-top: 0 !important;
		}
	}
</style>
<!-- #end -->


