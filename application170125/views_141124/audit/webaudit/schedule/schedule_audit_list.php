<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.Pending{
		color: orange !important;
	}
	.Completed{
		color:green !important;
	}
	.Skip{
		color:red !important;
	}
	.pending_date{
        background-color: orange !important;
        color: black !important;
	}
	.skip_date{
	    background-color: red !important;
	    color: black !important;
	}
	.completed_date {
	    background-color: green !important;
	    color: black !important;
	}
	.other_date{
	    background-color: white !important;
	    color: black !important;
	}

</style>
<div class="m-content">

	<div class="m-portlet m-portlet--mobile">

		
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						My Schedules
					</h3>
				</div>
			</div>
		</div>

		<div class="m-portlet__body">
			<!--begin: Search Form -->
			<?php $this->load->view("layout/flash_messages"); ?>

			<div>
				<div id="m_datepicker_schedule" class="SchedulePicker"></div>
			</div>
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
			<div class="filter_div">
				<table class="m-datatable" id="html_table" width="100%">
					<thead>
						<tr>
							<th title="Field #2">
								Checksheet Name
							</th>
							<th>
								Location Name
							</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if(isset($schedule_list) && $schedule_list !=''){
								foreach ($schedule_list as $key => $value) {
									$date = date("Y-m-d");
						?>
						<tr>
							<td>
								<?php if($value->schedule_audit_status == 'Completed' || $value->schedule_audit_status == 'Skip') { ?>
								<a class="<?=$value->schedule_audit_status;?>" onclick="return checksheetAuditDisable('<?=$value->schedule_audit_status;?>')"><?=$value->checksheet_name;?></a>
								<?php }else{ ?>
								<a class="<?=$value->schedule_audit_status;?>" href="<?=site_url();?>admin/audit/question/list?schedule_id=<?=$value->schedule_id;?>&checksheet_id=<?=$value->checksheet_id;?>&schedule_date=<?=$date;?>"><?=$value->checksheet_name;?></a>
								<?php } ?>
							</td>
							<td><?=$value->location_name;?></td>
						</tr>
						<?php
								}
							}
						?>
					</tbody>
				</table>
			</div>
			<!--end: Datatable -->
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>

<script type="text/javascript">
    $(function () {

    	$('#m_datepicker_schedule').datepicker({
    		inline: true,
            sideBySide: true,
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            },
            format: 'mm/dd/yyyy',
            //dateFormat: 'dd-mm-yy',
			beforeShowDay: checkDateStatusSchedule,
		}).change(dateChanged)
	    .on('changeDate', dateChanged);
	});
    
    function dateChanged(ev) {
    	var date = ev.format();
    	// console.log(date);
    	$.ajax({
            type: 'GET',
            url: site_url+"admin/audit/webaudit/ScheduleDashModuleController/ScheduleDateWise",
            data : {date:date},
            success: function (data)
            {
                $(".filter_div").html(data);
            }
        });
	}

	function checkDateStatusSchedule(date)
	{	   		
	    var pending_schedule_date = "<?=$pending_schedule_date;?>";
	    var skip_schedule_date = "<?=$skip_schedule_date;?>";
	    var completed_schedule_date = "<?=$completed_schedule_date;?>";

	    var pending_schedule_date = pending_schedule_date.split('##');
    	var skip_schedule_date = skip_schedule_date.split('##');
    	var completed_schedule_date = completed_schedule_date.split('##');

	    availday = ("0" + date.getDate()).slice(-2) + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + date.getFullYear(); // d-m-Y

		if (jQuery.inArray(availday, pending_schedule_date) > -1) {
	        //return [true,"pending_date",""]; //old code
	        return {classes: 'pending_date', tooltip: 'Audit Pending'};
	    }
	    if (jQuery.inArray(availday, skip_schedule_date) > -1) {
	        return {classes: 'skip_date', tooltip: 'Audit Skip'};
	    }
	    if (jQuery.inArray(availday, completed_schedule_date) > -1) {
	        return {classes: 'completed_date', tooltip: 'Audit Completed'};
	    } else {
	        return {classes: '', tooltip: 'Audit Completed'};
	    }
	}
</script>
<script type="text/javascript">
	function checksheetAuditDisable(status)
	{
		if(status == 'Skip' || status == ''){
			alert("You have missed this audit.");
		}
		if(status == 'Completed'){
			alert("You have already audited this audit.");
		}
	}
</script>