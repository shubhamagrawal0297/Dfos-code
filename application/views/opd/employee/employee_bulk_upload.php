<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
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
<style type="text/css">
	.select2-container{
		width: 100% !important;
	}
	input[type="file"] {
	    color: transparent !important;
	    width: calc(7vw) !important;
	    direction: rtl;
	    border: none;
	}
	label#user_csv-error {
	    width: calc(100vw);
	    text-align: left;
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
								Bulk Employee Upload
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/opd/OPDDashboardController/employeeInsertCSV');?>" id="userInsert" novalidate enctype="multipart/form-data">
					
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					
					<div class="m-portlet__body">
					<div class="col-12 row">
                        <div class="form-group m-form__group col-md-9">
                            <input class="form-control m-input" type="file" value="" name="user_csv" placeholder="Upload User CSV file"  accept=".csv" required="" style="margin-bottom:10px;">
                            <a  href="<?=site_url();?>sample_csv/employee_add_csv_sample.csv" download>Download sample file</a>
                        </div>
                        <div class="col-3">
                            <button type="Submit" class="btn btn-success">
                                Upload
                            </button>
                        </div>
                    </div>

					
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
