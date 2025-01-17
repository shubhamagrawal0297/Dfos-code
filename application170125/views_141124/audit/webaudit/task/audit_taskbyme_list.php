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
	.nav-link{
		border: 1px solid grey;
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
			<?php $this->load->view("layout/flash_messages"); ?>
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
						<div class="form-group">
			                <span class="btn btn-blueButton resetFilter">Reset</span>
			            </div>
						<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
							<thead>
								<tr>
									<th title="Field #2">
										Checksheet Name
									</th>
									<th>
										<?=$dylabels->resource_label;?> Name
									</th>
									<th>
										Target Date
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

											$target_date = date("Y-m-d",strtotime($value->created_at));

											if($target_date == date("Y-m-d"))	{
								?>
								<tr>
									<td>
										<a href="<?=site_url();?>admin/audit/taskbyme/view/<?=$value->audit_unique_id;?>"><?=$value->checksheet_name;?></a>
									</td>
									<td>
										<?=$value->location_name;?>
									</td>
									<td>
										<?=date("d M, Y",strtotime($value->created_at));?>
									</td>
									<td>
										<strong class="<?=$value->task_status;?>"><?=$value->task_status;?></strong>
									</td>
								</tr>
								<?php
											}
										}
									}
								?>
							</tbody>
						</table>
					</div>
					<div class="tab-pane" id="m_tabs_5_2" role="tabpanel">
						<div class="form-group">
			                <span class="btn btn-blueButton resetFilter2">Reset</span>
			            </div>
						<table id="sample_2" class="table-bordered display nowrap" style="width:100%">
							<thead>
								<tr>
									<th title="Field #2">
										Checksheet Name
									</th>
									<th>
										<?=$dylabels->resource_label;?> Name
									</th>
									<th>
										Target Date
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
										<?=date("d M, Y",strtotime($value->created_at));?>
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

			<!--end: Datatable -->
		</div>
	</div>
</div>
		
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
	$(function () {
		$('#sample_1').dataTable({
	        order: [],
	    });
	    $('#sample_2').dataTable({
	        order: [],
	    });
	});
	$(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            order: [],
          });
    });
    $(document).on('click', '.resetFilter2', function(){
        $('#sample_2').DataTable().destroy();

        $("#sample_2").DataTable({
            order: [],
          });
    });
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
	  	/*$('#sample_1').dataTable({
	        order: [],
	    });
	    $('#sample_2').dataTable({
	        order: [],
	    });*/
	});
</script>