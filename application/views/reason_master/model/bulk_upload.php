<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$burl = site_url('admin/model/add');
if(!empty($location_id) && $location_id > 0){
	$burl = site_url('admin/mould/add/').$location_id;
}
$this->load->view("layout/header");
?>
<style type="text/css">
	.action-switch {
    float: right;
    margin-top: -50px;
}
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>

	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Bulk Model Upload</h3>
                </div>
                <!-- <div style="float: right; margin-top: -50px;">
                    <a href="<?=$burl;?>" class="btn btn-secondary">Back</a>
                </div> -->
            </div>
        </div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/model/insert/csv" id="userInsert" novalidate enctype="multipart/form-data">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="m-portlet__body">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>SELECT CSV FILE</label>
								<input type="file" name="model_csv" class="form-control" required="" value="" accept=".csv" />
							</div>
						</div>
					</div>
					<div class="row">
                        <div class="ml-3 mb-3">
                            <button type="button" onclick="window.location.href='<?=site_url();?>sample_csv/model_add_csv_techfiles.csv'" download="" class="btn btn-secondary downloadBtn"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                        </div>
                    </div>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success"> Submit </button>
                                <button type="button" onclick="window.location.href='<?=$burl;?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/newDesignJsCss");?>
