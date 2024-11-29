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
								Bulk Model Upload
							</h3>
						</div>
						<div class="action-switch">
                              <a href="<?=$burl;?>" class="btn btn-secondary">Back</a>
                        </div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/model/insert/csv" id="userInsert" novalidate enctype="multipart/form-data">

					<input type="hidden" name="csrf_token" value="<?=$this->security->get_csrf_hash();?>" />
					
					<div class="m-portlet__body">
						<div class="row col-md-12">
	                        <div class="col-md-12">
	                            <div class="form-group">
	                                <label>SELECT CSV FILE</label>
	                                <input type="file" name="model_csv" class="form-control" required="" value="" accept=".csv" />

	                                <a  href="<?=site_url();?>sample_csv/model_add_csv_techfiles.csv" download>Download sample file</a>

	                            </div>
	                        </div>
	                        <div class="col-md-2 mt-4">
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
<?php $this->load->view("layout/footer");?>
