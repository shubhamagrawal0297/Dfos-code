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


	<!-- Modal -->
		<div class="modal fade" id="tagModal" role="dialog" style="display:none">
			<div class="modal-dialog">
			
				<!-- Modal content-->
				<div class="modal-content" style="margin-top: 150px;width: 1136px;margin-left: -242px;">
					<div class="modal-header">
					 
					  <h4 class="modal-title"><strong>Trigger Push Notification</strong></h4>
					</div>
					<div class="modal-body">
					  
					</div>
					<div class="modal-footer">
					  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					</div>
				</div>
			  
			</div>
		</div>
	<!-- Modal -->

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
					  	<h3 class="m-portlet__head-text">
						  Trigger List
					  	</h3>
			  		</div>
			  		<div class="col-md-6">
			  			<div class="datefilter row mb-3">
							<div class="col-md-9">
								<label>Date</label>
								<input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
								<input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
								<div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
								    <i class="fa fa-calendar"></i>&nbsp;
								    <span></span> <i class="fa fa-caret-down"></i>
								</div>
							</div>
							<div class="col-md-2 mt-2">
								<button class="btn default applydatefilter mt-4">Apply</button>
							</div>
						</div>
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
							<th>Action</th>
							<th width="20%">Alarm Name</th>
							<th>Parameter Name</th>
							<th>Parameter Value</th>
							<th>Parameter Type</th>
							
							<th>User Name</th>
							<!--<th>Email</th>-->
							<th>Date Time</th>
							<!--<th>Notification Title</th>-->
							<th>Notification</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if($result){
								if($result->status == 'success'){
									$company_id = $this->session->userdata('company_data')['company_id'];
									foreach ($result->Root as $key => $value) {
									$allData = $this->AlarmModel->triggerListMailData($value->module_id,$company_id,$value->alarm_id);
									$user_name = $this->User->getUsernamesFromIds($value->user_id);	
						?>
						<tr>
							<td><a class="btn action_btn" href="#"><i class="fa fa-eye" style="color:#000" title="View"></i></a></td>
							<td><?=$allData->alarm_name;?></td>
							<td><?=$allData->tag_type;?></td>
							<td><?=$value->tag_value;?></td>
							<td><?=strtoupper($allData->parameter_name);?></td>
							
							<td><?=$user_name;?></td>
							<td><?=$value->created_at;?></td>
							<td><?=$value->description;?></td>
							
							
						</tr>
						<?php
									}
								}
							}
						?>
					</tbody>
				</table>
			</div>
			<div class="form-group text-left">
				<span class="btn btn-blueButton resetFilter">Reset</span>&nbsp;
				<!-- <a href="javascript:void(0)" class="btn btn-success btn_filter">Load More</a> -->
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

    var start = moment();	//moment().subtract(29, 'days');	//To pass default one month
    var end = moment();

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        console.log('start :'+start.format('MM/DD/YYYY'));
        console.log('end :'+end.format('MM/DD/YYYY'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
    }

    $('#datepicker_todate').daterangepicker({
        startDate: start,
        endDate: end,
        autoUpdateInput: false,
        locale: {
		  	cancelLabel: 'Clear'
		},
        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    }, cb);

    cb(start, end);
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script type='text/javascript'>
$(document).ready(function(){
	$('.notificationInfo').click(function(){
		var info_id = $(this).data('info_id');
		//alert("notificationInfo"+info_id);
		$.ajax({
			url: '<?php echo site_url("admin/alarms/alarm/AlarmController/infoModelPopupData"); ?>',
			type: 'post',
			data: {info_id: info_id},
			success: function(response){
				if(response!='')
				{
					$("#tagModal").modal({backdrop: false});
					$('.modal-body').html(response); 
					$('#tagModal').modal('show');
					console.log(response);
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
			var alarm_id = '<?php echo $this->uri->segment(4); ?>';
			$.ajax({
			type : 'POST',
			data : {alarm_id:alarm_id},
			timeout: 20000,
			cache: false,			
            url : site_url+"admin/alarms/alarm/AlarmController/tableIotTriggerFilter",
			type : 'GET',
            success : function(data) { 
			console.log(data);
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
		var fromdate = $('input[name=fromdate').val();
		var todate = $('input[name=todate]').val();
		var alarm_id = "<?=$alarm_id;?>";
		$.ajax({
			type: 'POST',
			url: site_url+"admin/alarms/alarm/AlarmController/tableIotTriggerFilter",
			// url: site_url+"admin/alarms/alarm/AlarmController/sendMainNotificaitonListFilter",
			data : {alarm_id:alarm_id,fromdate:fromdate,todate:todate},
			success: function (data){
				$("#divFilter").html(data);
			}
		});
	}
</script>