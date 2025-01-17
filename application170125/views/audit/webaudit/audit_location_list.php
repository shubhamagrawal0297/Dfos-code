<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>

<div class="m-content">

	<div class="m-portlet m-portlet--mobile">

		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<?=$dylabels->resource_label;?>
					</h3>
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
							<?=$dylabels->resource_label;?> Name
						</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(isset($location_list) && $location_list !=''){
							foreach ($location_list as $key => $value) {
					?>
					<tr>
						<td>
							<?php if(isset($module_id) && $module_id ==3) { ?>
							<a href="<?=site_url();?>admin/training_video/list?location_id=<?=$value->location_id;?>"><?=$value->location_name;?></a>
							<?php } else { ?>
								<a href="<?=site_url();?>admin/audit/checksheet/list?location_id=<?=$value->location_id;?>&department_id=<?=$department_id;?>"><?=$value->location_name;?></a>
							<?php } ?>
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

<script type="text/javascript">
	$(".myChecksheetAudit").addClass("m-menu__item--active");
</script>
