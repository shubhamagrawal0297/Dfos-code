<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.Pending{
		color: orange;
	}
	.Completed{
		color:green;
	}
	.Submitted{
		color:blue;
	}
	.moduleButton{
		margin-right: 10px;
		background: #f4f5f8;
		color: #000;
	}
	.moduleButtonActive{
		background: #5867dd;
		border-color: #5867dd;
		color: #fff;
	}
</style>
<div class="m-content">

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						Task By Me
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<!--begin: Search Form -->
			<?php $this->load->view("layout/flash_messages"); ?>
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
			
			<div class="row col-md-12">
				<?php 
					$module_id = isset($_GET['module_id']) ? $_GET['module_id'] : 1;
					
					foreach ($module_list as $key => $value) {

						$url = site_url()."admin/audit/taskbyme/list?module_id=".$value->module_id;

						if($value->module_type == "audit")	{

							if($value->module_type == "mom"){
								$url = site_url()."admin/tags/task/list?module_id=".$value->module_id;
							}
							if($value->module_type == "tags"){
								$url = site_url()."admin/mom/task/tome/list?module_id=".$value->module_id;
							}
				?>
					<a href="<?=$url;?>" class="btn moduleButton <?=$module_id == $value->module_id ? 'moduleButtonActive' : '';?>" rel="<?=$value->module_id;?>" ><?=$value->module_name;?></a>
				<?php
						}
					}
				?>
			</div><br>

			<div class="m-portlet__body">
				<ul class="nav nav-pills nav-fill" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" data-toggle="tab" href="#m_tabs_5_1">
							Today's Task
						</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" href="#m_tabs_5_2">
							All Task
						</a>
					</li>
				</ul>
				<div class="tab-content">
					<div class="tab-pane active" id="m_tabs_5_1" role="tabpanel">
						<table class="m-datatable" id="html_table_task" width="100%">
							<thead>
								<tr>
									<th title="Field #2">
										Checksheet Name
									</th>
									<th>
										<?=$dylabels->resource_label;?> Name
									</th>
									<th>
										Audit Date
									</th>
									<th>
										Audit Status
									</th>
								</tr>
							</thead>
							<tbody>
								<?php
									if(isset($taskbyme_list) && $taskbyme_list !=''){
										foreach ($taskbyme_list as $key => $value) {
								?>
								<tr>
									<td>
										<a href="<?=site_url();?>admin/audit/taskbyme/view/<?=$value->audit_unique_id;?>"><?=$value->checksheet_name;?></a>
									</td>
									<td>
										<?=$value->location_name;?>
									</td>
									<td>
										<?=date("d M, Y",strtotime($value->created_at));?> | <?=date("h:i A",strtotime($value->created_at));?>
									</td>
									<td>
										<strong class="<?=$value->task_status;?>"><?=$value->task_status;?></strong>
									</td>
								</tr>
								<?php
										}
									}
								?>
							</tbody>
						</table>
					</div>
					<div class="tab-pane" id="m_tabs_5_2" role="tabpanel">
						<table class="m-datatable_1" id="html_table" width="100%">
							<thead>
								<tr>
									<th title="Field #2">
										Checksheet Name
									</th>
									<th>
										<?=$dylabels->resource_label;?> Name
									</th>
									<th>
										Audit Date
									</th>
									<th>
										Audit Status
									</th>
								</tr>
							</thead>
							<tbody>
								<?php
									if(isset($taskbyme_list) && $taskbyme_list !=''){
										foreach ($taskbyme_list as $key => $value) {
								?>
								<tr>
									<td>
										<a href="<?=site_url();?>admin/audit/taskbyme/view/<?=$value->audit_unique_id;?>"><?=$value->checksheet_name;?></a>
									</td>
									<td>
										<?=$value->location_name;?>
									</td>
									<td>
										<?=date("d M, Y",strtotime($value->created_at));?> | <?=date("h:i A",strtotime($value->created_at));?>
									</td>
									<td>
										<strong class="<?=$value->task_status;?>"><?=$value->task_status;?></strong>
									</td>
								</tr>
								<?php
										}
									}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			
		</div>
	</div>
</div>
		
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script type="text/javascript">
	$(function () {
		$('.m-datatable_1').mDatatable({
	    });
	});
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
	  	$('.m-datatable_1').mDatatable({
	    });
	    $('.m-datatable').mDatatable({
	    });
	});
</script>