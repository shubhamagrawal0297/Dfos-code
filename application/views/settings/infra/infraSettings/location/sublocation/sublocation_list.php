<?php $this->load->view("layout/header");?>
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

	<div class="m-portlet m-portlet--mobile">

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
	                                Area Add
	                            </h3>
	                        </div>
	                    </div>
	                </div>
	                <?php $this->load->view("layout/flash_messages"); ?>
	                <!--begin::Form-->
	                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/sublocation/insert">

	                	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

	                    <?php if(isset($sublocation_id)) { ?>
	                        <input type="hidden" name="sublocation_id" value="<?=$sublocation_id;?>">
	                    <?php } ?>

	                    <input type="hidden" name="location_id" value="<?=$location_id;?>">

	                    <div class="m-portlet__body">
	                        
	                        <div class="form-group m-form__group row">
	                            <label for="example-email-input" class="form-label">
	                                Name<span id="alert">*</span>
	                            </label>
	                            <input class="form-control m-input" type="text" value="<?=isset($sublocation_id) ? $edit_data->sublocation_name : '';?>" id="example-email-input" name="sublocation_name" required="">
	                        </div>
	                    </div>
	                    <div class="m-portlet__foot m-portlet__foot--fit">
	                        <div class="m-form__actions">
	                            <div class="row">
	                                <div class="col-2"></div>
	                                <div class="col-10">
	                                    <button type="Submit" class="btn btn-success">
	                                        Submit
	                                    </button>
	                                    <button type="reset" class="btn btn-secondary">
	                                        Cancel
	                                    </button>
	                                </div>
	                            </div>
	                        </div>
	                    </div>
	                </form>
	            </div>
	        </div>
	    </div>

		<div class="m-portlet__body">
			<!--begin: Search Form -->
			<div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
				<div class="row align-items-center">
					<div class="col-xl-8 order-2 order-xl-1">
						<div class="form-group m-form__group row align-items-center">
							<div class="col-md-4">
								<div class="m-input-icon m-input-icon--left">
									<input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
									<span class="m-input-icon__icon m-input-icon__icon--left">
										<span>
											<i class="la la-search"></i>
										</span>
									</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--end: Search Form -->
			<!--begin: Datatable -->

			<table class="m-datatable" id="html_table" width="100%">
				<thead>
					<tr>
						<th title="Field #2">
							Name
						</th>
						<th>
							Action
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($sublocation_list) && $sublocation_list !=''){
							foreach ($sublocation_list as $key => $value) {
					?>
					<tr>
						<td>
							<?=$value->sublocation_name;?>
						</td>
						<td>
							<a href="<?=site_url();?>admin/sublocation/list/<?=$location_id;?>?sublocation_id=<?=$value->sublocation_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
							<a href="<?=site_url();?>admin/sublocation/delete/<?=$value->sublocation_id;?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><i class="fa fa-trash-o deleteIcon"></i></a>
						</td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>
			
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
