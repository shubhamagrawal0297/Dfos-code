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
</style>
<div class="m-content">
			

	<div class="m-portlet m-portlet--mobile">
	
		<div class="m-portlet__head">
		  <div class="m-portlet__head-caption">
			  <div class="m-portlet__head-title" style="width:100%;">
			  	<div class="row">
			  		<div class="col-md-6">
			  			&nbsp;&nbsp;
					  <span class="m-portlet__head-icon m--hide">
						  <i class="la la-gear"></i>
					  </span>
					  <h3 class="m-portlet__head-text" >
						  IOT Alarms <?=(!empty($resourceData) ? '/ '.$resourceData->location_name : '');?>
					  </h3>
					</div>
					<div class="col-md-6 mt-3 text-right">
						<!-- <div class="datefilter row mb-3">
							<div class="col-md-3"></div>
							<div class="col-md-6">
								<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
								<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
								<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
								    <i class="fa fa-calendar"></i>&nbsp;
								    <span></span> <i class="fa fa-caret-down"></i>
								</div>
							</div>
							<div class="col-md-2">
								<button class="btn default applydatefilter">Apply</button>
							</div>
						</div> -->
					</div>
				</div>
				 
			  </div>
		  </div>
		</div>
	
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<div id="divFilter">
				<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
					<thead>
						<tr>
							<th width="10%">Controls</th>
							<th>Alarm Name</th>
							<th>Today's Alarm Count</th>
							<th>Trigger Count</th>
							<th>Parameter</th>
							<th>Parameter Type</th>
							<?php if(empty($resourceData)) : ?>
								<th width="15%"><?=$dylabels->resource_label;?></th>
							<?php endif; ?>
							<th width="20%">Users</th>
							<th>Approver</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if($alarm_list){
								foreach ($alarm_list as $key => $value) {	
								$todayCountData = $this->db->query("SELECT count(alarm_id) as todayCount FROM `ank_trigger_push_notification` where alarm_id = $value->alarm_id and date_format(created_at, '%Y-%m-%d') = '".date('Y-m-d')."' ")->row();

								$countData = $this->db->query("SELECT count(alarm_id) as alarmCount FROM `ank_trigger_push_notification` where alarm_id = $value->alarm_id")->row();
								
						?>
						<tr style="background-color: <?=$value->alarm_closure == true ? 'red;' : '';?>;color: <?=$value->alarm_closure == true ? '#FFFFFF;' : '#575962;';?>">
							<td><a class="btn action_btn" href="<?php echo site_url("admin/alarmMail/details/".$value->alarm_id.""); ?>"><i class="fa fa-eye" style="color:#000" title="View"></i></a></td>
							<td><?=$value->alarm_name;?></td>
							<td><?=$todayCountData->todayCount;?></td>
							<td><?=$countData->alarmCount;?></td>
							<td><?=$value->tag_type;?></td>
							<td><?=strtoupper($value->parameter_name);?></td>
							<?php if(empty($resourceData)) : ?>
							<td><?=$value->location_name;?></td>
							<?php endif; ?>
							<td><?=$value->user_name;?></td>
							<td><?=$value->approve_user;?></td>
						</tr>
						<?php
								}
							}
						?>
					</tbody>
				</table>
			</div>
			<div class="form-group text-left">
				<span class="btn btn-blueButton resetFilter">Reset</span>&nbsp;
				<a href="javascript:void(0)" class="btn btn-success btn_filter">Load More</a>
			</div>  
		</div>
		
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "drawCallback": function( settings ) {
	        $(".checksheet_status_change").bootstrapSwitch();
	    },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
    // var start = moment().subtract(6, 'days');	//moment().subtract(29, 'days');	//To pass default one month
    // var end = moment();
    
    // function cb(start, end) {
    //     $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
    //     console.log('start :'+start.format('MM/DD/YYYY'));
    //     console.log('end :'+end.format('MM/DD/YYYY'));

    //     $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
    //     $('#todate').attr('value', end.format('MM/DD/YYYY'));
    // }

    // $('#datepicker_todate').daterangepicker({
    //     startDate: start,
    //     endDate: end,
    //     autoUpdateInput: false,
    //     locale: {
	// 	  	cancelLabel: 'Clear'
	// 	},
    //     ranges: {
    //        'Today': [moment(), moment()],
    //        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
    //        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
    //        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
    //        'This Month': [moment().startOf('month'), moment().endOf('month')],
    //        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    //     }
    // }, cb);

    // cb(start, end);
    $(document).on('click', '.resetFilter', function(){
    	$('#sample_1').DataTable().destroy();

    	$("#sample_1").DataTable({
	      	dom: 'Bfrtip',
	        order: [],
	        buttons: [
	            {extend: 'excel', text: 'Export to Excel'}	//'excel'
	        ],
	        "drawCallback": function( settings ) {
		        $(".checksheet_status_change").bootstrapSwitch();
		    },
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ 0 ]
	            }
	        ]
	    });
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type='text/javascript'>
$(document).ready(function(){
	$('.notificationInfo').click(function(){
		var info_id = $(this).data('info_id');
		//alert("notificationInfo"+info_id);
		$.ajax({
			url: '<?php echo site_url("admin/alarms/alarm/AlarmController/infoModelPopupData"); ?>',
			type: 'GET',
			data: {info_id: info_id},
			success: function(response){
				if(response!='')
				{
					$("#tagModal").modal({backdrop: false});
					$('.modal-body').html(response); 
					$('#tagModal').modal('show');
					// console.log(response);
				}
				
			}
		});
	});
});
</script>

<script type="text/javascript">
	var resource_label = "<?=$dylabels->resource_label;?>";
    $('#alarm_users').select2({
		placeholder:"Select User"
    });
    $('#parameter_id').select2({
		placeholder:"Select Paramter"
    });
    $('#location_id').select2({
		placeholder:"Select "+resource_label
    });
</script>
<script type="text/javascript">

	var parameter_id = "<?=isset($alarm_id) ? $edit_data->parameter_id : '';?>";

	$("#location_id").on("change",function(e){
		var resource_id = $(this).val();
		if(resource_id){
			getParameterList(resource_id);
		}
	}).trigger("change");

	function getParameterList(resource_id)
	{
		$.ajax({
		    url : site_url+"admin/alarms/alarm/AlarmController/getParametersFromResource",
		    type : 'GET',
		    timeout: 20000,
		    cache: false,
		    data : {resource_id:resource_id},
		    success : function(data) { 
		    	$('#parameter_id').find('option').remove(); 
		        if(data){
		        	var data = JSON.parse(data);
		        	$.each(data, function(key, value) {   
					     $('#parameter_id').append($("<option></option>").attr("value",value.tag_id).text(value.tag_type));
					});
					/* edit code */
		        	if(typeof parameter_id !='undefined'){
						$('#parameter_id option[value="'+parameter_id+'"]').attr("selected","selected");
					}
					/* end */
		        }
		    },
		    error : function(request,error){
		        $("#loading_ajax").hide();
		        return;
		    }
		});
	}
</script>

<script type="text/javascript">
    $(document).on('click', '.btn_filter',function(){
    	var resource_id = "<?=(!empty($resource_id) && $resource_id > 0 ? $resource_id : '0');?>";
		// var fromdate = $('input[name=fromdate').val();
		// var todate = $('input[name=todate]').val();
        $.ajax({
            url : site_url+"admin/alarms/alarm/AlarmController/tableIotAlarmListFilter",
            type : 'GET',
            data:{resource_id:resource_id}, //fromdate:fromdate,todate:todate
            success : function(data) { 
                $('#divFilter').html(data);
                $('.btn_filter').hide();
            }
        });
    });
	
	$(document).on('click', '.resetFilter', function(){
		  location.reload();
    });
	
</script>
<script type="text/javascript">
	$('.applydatefilter').on('click',function(e){
		e.preventDefault();
		filterReport();
	});
	function filterReport(){
		// var fromdate = $('input[name=fromdate').val();
		// var todate = $('input[name=todate]').val();
		$.ajax({
			type: 'GET',
			url: site_url+"admin/alarms/alarm/AlarmController/alarm_list_filter",
			// url: site_url+"admin/alarms/alarm/AlarmController/sendMainNotificaitonListFilter",
			data : {}, //fromdate:fromdate,todate:todate
			success: function (data){
				$("#divFilter").html(data);
			}
		});
	}
</script>