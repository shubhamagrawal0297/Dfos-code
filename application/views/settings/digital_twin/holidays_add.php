<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
	.editIcon, .deleteIcon, .qrcodeBtn{
		font-size: 16px !important;
    	margin-left: 0px !important;
	}
	.action_btn{
		display: initial !important;
		background: rgba(239,239,239) !important;
	}
	.action_btn:hover{
		text-decoration: none;
	}
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
		border: 1px solid grey;
	}
	#sample_new_1 > thead{
        /* background: rgb(30,62,158) !important;rgb(255 255 255) */
        background: rgb(255 255 255) !important;
        color: white;
        vertical-align: middle;
        border: 0;
		border: 1px solid grey;
    }
	.hidden {
        visibility: hidden;
    }
	.tbl-padding {
		padding-right: 15px;
    	padding-left: 15px;
	}
	.txt-box {
		width: 100%;
	}
	.position-relative {
    	position: relative;
	}
	.time-input-icon {
		position: absolute;
		right: 12px;
		top: 50%;
		transform: translateY(-50%);
		pointer-events: none;
		width: 18px;
		height: 18px;
	}
	#sample_new_1 td {
		vertical-align: middle !important;
	}
	#sample_new_1 .datepicker.txt-box {
		height: 38px;
		padding-right: 36px;
	}
	.holiday-action {
		display: flex;
		align-items: center;
		min-height: 38px;
	}
	.holiday-action .removebooleantag {
		float: none !important;
		margin: 0 !important;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 32px;
		height: 32px;
		line-height: 1;
	}
	.holiday-action .removebooleantag img {
		display: block;
		width: 16px;
		height: 16px;
	}
	.add-new-btn {
        background-color: #f5f5f5;
        width: 110px;
        height: 37px;
        border-radius: 6px;
        padding: 10px;
        cursor: pointer;
        float: left;
        margin-top: 3px;
		margin-left: 30px;
    }
	.m-top {
		margin-top: 20px !important;
	}
	#userInsert1 .m-portlet__foot {
		border-top: 1px solid #E1E2E9 !important;
		padding: 24px !important;
	}
	#sample_new_1 {
		border-bottom: 1px solid #E1E2E9 !important;
		border-top: 1px solid #E1E2E9 !important;
	}
	.addNewRow { margin-top: 16px; margin-bottom: 13px;}
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
	<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/store_holidays');?>" id="userInsert1"> 
		<div class="m-portlet m-portlet--mobile bg-white rounded-12 m-top">
			<div class="m-portlet__head">
				<div class="m-portlet__head-caption">
					<div class="m-portlet__head-title" style="width:100%;">
						<span class="m-portlet__head-icon m--hide">
							<i class="la la-gear"></i>
						</span>
						<h3 class="m-portlet__head-text">
							Holidays Add
						</h3>
						<!-- <a href="<?=site_url("admin/digital-twin-new/shift");?>" class="btn btn-white hidden mt-3" style="float: right; width:75px !important;" >Back</a> -->
					</div>
				</div>
			</div>
			<div class="m-portlet__body">
				<?php $this->load->view("layout/flash_messages"); ?>
				<!-- <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/store_holidays');?>" id="userInsert1">  -->
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<input type="hidden" name="company_id" value="<?=$company_id?>">
					<div class="tbl-padding">
						<table id="sample_new_1" class="table table-bordered display resourceTbl dataTable hidden" style="width:100%;">
							<thead>
								<tr>
									<!-- <th>Year</th> -->
									<th>Date</th>
									<th>Remark</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php if(!empty($holiday_list)) {
									foreach ($holiday_list as $key => $row) { ?>
									<tr>
									<!--   <td>
											
											<input type="text" class="form-control m-input" value="<?=!empty($row->holiday_year) ? $row->holiday_year : '';?>" name="holiday_year[]" placeholder="year" >
										</td> -->
										<td>
											<input type="hidden" name="id[]" value="<?=$row->id;?>" >
											<div class="position-relative"><input type="text" name="holiday_date[]" class="form-control m-input datepicker txt-box " value="<?=!empty($row->holiday_date) ? date('m/d/Y',strtotime($row->holiday_date)) : date('m/d/Y');?>" placeholder="Select Date" onkeydown="event.preventDefault()" required  ><img src="<?=site_url();?>assets/image_used/Group 1183.svg" class="time-input-icon" alt=""></div>
										</td>
										<td>
											<input type="text" name="holiday_remark[]" class="form-control m-input"  value="<?=!empty($row->holiday_remark) ? $row->holiday_remark : '';?>" placeholder="remark">
										</td>
										<td>
										<!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removebooleantag" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"></i> -->
										<div class="holiday-action"><i style="cursor: pointer;" class="removebooleantag" data-id="<?=$row->id;?>" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Delete.svg" alt=""></i></div>
										</td>
									</tr>
									<?php } }else{ ?>
									<tr>
									<!--   <td>
											<input type="text" class="form-control m-input" name="holiday_year[]" placeholder="year" >
										</td> -->
										<td>
											<div class="position-relative"><input type="text" name="holiday_date[]" onkeydown="event.preventDefault()" required class="form-control m-input datepicker txt-box " value="<?= date('m/d/Y'); ?>" placeholder="Select Date"><img src="<?=site_url();?>assets/image_used/Group 1183.svg" class="time-input-icon" alt=""></div>
										</td>
										<td>
											<input type="text" name="holiday_remark[]" class="form-control m-input" value="" placeholder="remark">
										</td>
										<td>
										<!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removebooleantag" data-id="" data-rel="checkboxOptionTable"></i> -->
										<div class="holiday-action"><i style="cursor: pointer;" class="removebooleantag" data-id="" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Delete.svg" alt=""></i></div>
										</td>
									</tr>
								<?php }?>
							</tbody>
						</table>
						<div class="row">
							<div class="col-md-12">
									<button type="button" class="btn btn-add addcloneTableRow addNewRow hidden" id="btnAddUser" data-rel="checkboxOptionTable" fdprocessedid="3y4wwt"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add New</button>
									<!-- <button type="button" class="cloneTableRow btn btn-add addNewRow" data-rel="checkboxOptionTable"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" style="margin-right:6px;">Add New</button> -->
							</div>
						</div>
					</div>
					
				<!-- </form> -->
			</div>
			<div class="m-portlet__foot m-portlet__foot--fit">
				<div class="m-form__actions">
					<div class="row">
						<div class="col-12">
							<!-- <strong style="text-decoration: underline;cursor: pointer;margin-right: 20px;" class="addcloneTableRow hidden" data-rel="checkboxOptionTable" >Add New Value</strong> -->
							<!-- <a class="addcloneTableRow btn add-new-btn hidden" data-rel="checkboxOptionTable" ><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add New</a> -->
							<!-- <button type="button" class="btn btn-add addcloneTableRow addNewRow hidden" id="btnAddUser" data-rel="checkboxOptionTable" fdprocessedid="3y4wwt"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 8px;">Add New</button> -->
							<button type="Submit" class="btn btn-success hidden">
								Submit
							</button>
							<a href="<?=site_url("admin/digital-twin-new/shift");?>" class="btn btn-secondary hidden" style="margin-right: 20px;">Cancel</a>
							<!-- <input class="btn btn-primary m-btn hidden" style="margin-right: 30px;" type="submit" name="submit" value="Submit"> -->
						</div>
					</div>
				</div>

			</div>
		</div>
	</form>

	<!-- <div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th style="width: 20%;">Controls</th>
						<th>Mapping</th>
						<th>Alarm Name</th>
						<th>Parameter</th>
						<th>Parameter Type</th>
						<th><?=$dylabels->resource_label;?></th>
						<th>Users</th>
						<th>Created</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($alarm_list){
							foreach ($alarm_list as $key => $value) {
					?>
					<tr>
						<td style="width: 20%;">
							<a class="btn action_btn" href="<?=site_url();?>admin/alarm/list?alarm_id=<?=$value->alarm_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
							<a class="btn action_btn" href="<?=site_url();?>admin/alarm/delete/<?=$value->alarm_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
						</td>
						<td style="text-align: center;">
							<?php
								if($value->parameter_type == 'boolean'){ ?>
									<a href="<?=site_url();?>admin/booleanList/<?=$value->parameter_id;?>"><i class="fa fa-exchange" style="color:#000"></i></a>
								<?php }else if($value->parameter_type == 'counter') { ?>
									<a href="<?=site_url();?>admin/counterList/<?=$value->parameter_id;?>" ><i class="fa fa-calculator" style="color:#000"></i></a>
							<?php }else if($value->parameter_type == 'analog'){ ?>
									<a href="<?=site_url();?>admin/temperatureList/<?=$value->parameter_id;?>"><i class="fa fa-clock-o" style="color:#000"></i></a>
							<?php } ?>
                        </td>
						<td><?=$value->alarm_name;?></td>
						<td><?=$value->parameter_name;?></td>
						<td><?=strtoupper($value->parameter_type);?></td>
						<td><?=$value->resource_name;?></td>
						<td><?=$value->user_name;?></td>
						<td><?=$value->created_at;?></td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
		</div>
	</div> -->
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<script type="text/javascript">
	$( ".datepicker" ).datepicker();
	$('#sample_new_1').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
</script>
<script type="text/javascript">
	function removeHolidayRow($row) {
		var table = $('#sample_new_1').DataTable();
		table.row($row).remove().draw(false);
	}
	$(".addcloneTableRow").click(function(){
		/*<td><input type="year" class="form-control m-input" name="holiday_year[]" placeholder="year" ></td>*/
        // var row_html = '<tr><td><input type="text" name="holiday_date[]" class="form-control datepicker m-input" onkeydown="event.preventDefault()" required ></td><td><input type="text" name="holiday_remark[]" class="form-control m-input" value="" placeholder="remark"></td><td><i style="float: left;cursor: pointer;" class="fa fa-close ml-3 removebooleantag" data-id="" data-rel="checkboxOptionTable"></i></td></tr>';
        var row_html = '<tr><td><div class="position-relative"><input type="text" name="holiday_date[]" class="form-control datepicker m-input txt-box" onkeydown="event.preventDefault()" placeholder="Select Date" value="<?= date('m/d/Y'); ?>" required ><img src="<?=site_url();?>assets/image_used/Group 1183.svg" class="time-input-icon" alt=""></div></td><td><input type="text" name="holiday_remark[]" class="form-control m-input" value="" placeholder="remark"></td><td><div class="holiday-action"><i style="cursor: pointer;" class="removebooleantag" data-id="" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Delete.svg" alt=""></i></div></td></tr>';
        var $row = $(row_html);
        $('#sample_new_1').DataTable().row.add($row.get(0)).draw(false);
        $row.find('.datepicker').datepicker();
    });
    $("#sample_new_1").on('click','.removebooleantag',function(){
        var id = $(this).attr("data-id");
        var $row = $(this).closest('tr');
        if(typeof id !='undefined' && id !== ''){
//@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
                removeHolidayRow($row);
                delete_holidays(id);
    }
});
            return;
        }
        removeHolidayRow($row);
    });
    function delete_holidays(id){
        $.ajax({
            type: 'get',
            url: site_url+"admin/settings/digital_twin/DigitaltwinController/delete_holiday",
            data: {id:id},
            success: function (data) {

            }
        });
    }
	$(document).ready(function(){
		$('.hidden').css('visibility', 'visible');
	});
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
