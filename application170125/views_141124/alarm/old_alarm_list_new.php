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
	}
</style>
<div class="m-content">
	<!--<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								Alarm Add
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/alarm/store" id="userInsert" novalidate>
					<?php if(isset($alarm_id)) { ?>
						<input type="hidden" name="alarm_id" id="alarm_id" value="<?=$alarm_id;?>">
					<?php } ?>
					<div class="m-portlet__body">
						<div class="row col-md-12">
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										Alarm Name<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="text" value="<?=isset($alarm_id) ? $edit_data->alarm_name : '';?>" name="alarm_name" required="">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label class="form-label"><?=$dylabels->resource_label;?></label>
									<select class="form-control" id="location_id" name="resource_id" required>
										<option value="">---Select <?=$dylabels->resource_label;?>---</option>
										<?php
											foreach ($resource_list as $key => $value) {
										?>
											<option value="<?=$value->location_id;?>" <?=isset($edit_data) && $edit_data->resource_id == $value->location_id ? "selected" : "";?>><?=$value->location_name;?></option>
										<?php
											}
										?>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label class="form-label">Parameter</label>
									<select class="form-control" id="parameter_id" name="parameter_id" required="">
										<option value="">---Select Parameter---</option>
									</select>
								</div>
							</div>
							<div class="col-md-4 mt-3">
								<div class="form-group m-form__group row">
									<label class="form-label">Users</label>
									<select class="form-control m-select2" id="alarm_users" name="alarm_users[]" multiple required="">
										<option value="">---Select User---</option>
										<?php
											foreach ($user_list as $key => $value) {
												if($edit_data && $edit_data->alarm_users && in_array($value->user_id, explode(',', $edit_data->alarm_users))) {
													$selected = "selected";
												}else{
													$selected = "";
												}
										?>
											<option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
										<?php
											}
										?>
									</select>
								</div>
							</div>
						</div>
					</div>

					<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<div class="col-12">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
									<a href="<?=site_url();?>admin/checksheet/list" class="btn btn-secondary">
										Cancel
									</a>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>-->
	
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<!--<th style="width: 20%;">Controls</th>-->
						<th>Mapping</th>
						<th>Parameter Name</th>
						<th>Alarm Name</th>
						<th>Parameter Value</th>
						<th>Mail Subject</th>
						<th>Mail Message</th>
						<th>Tag Name</th>
						<th>First Name</th>
						<th>Last Name</th>
						<th>Email</th>
						<th>Location Name</th>
						<th>Created</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($alarm_list){
							foreach ($alarm_list as $key => $value) {
							//print_r($value); exit;	
							
					?>
					<tr>
						<!--<td style="width: 20%;">
							<a class="btn action_btn" href="<?=site_url();?>admin/alarm/list?alarm_id=<?=$value->alarm_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
							<a class="btn action_btn" href="<?=site_url();?>admin/alarm/delete/<?=$value->alarm_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
						</td>-->
						<!--<td style="text-align: center;">
							<?php
								if($value->parameter_name == 'boolean'){ ?>
									<a href="<?=site_url();?>admin/booleanList/<?=$value->parameter_id;?>"><i class="fa fa-exchange" style="color:#000"></i></a>
								<?php }else if($value->parameter_name == 'counter') { ?>
									<a href="<?=site_url();?>admin/counterList/<?=$value->parameter_id;?>" ><i class="fa fa-calculator" style="color:#000"></i></a>
							<?php }else if($value->parameter_name == 'analog'){ ?>
									<a href="<?=site_url();?>admin/temperatureList/<?=$value->parameter_id;?>"><i class="fa fa-clock-o" style="color:#000"></i></a>
							<?php } ?>
                        </td>-->
						<td style="text-align: center;">
						
							<a href="#"><i class="fa fa-eye" style="color:#000"></i></a>
						
						</td>
						<td><?=strtoupper($value->parameter_name);?></td>
						<td><?=$value->alarm_name;?></td>
						<td><?=$value->tag_value;?></td>
						<td><?=$value->title;?></td>
						<td><?=$value->description;?></td>
						<td><?=$value->tag_type;?></td>
						<td><?=$value->firstname;?></td>
						<td><?=$value->lastname;?></td>
						<td><?=$value->email;?></td>
						<td><?=$value->location_name;?></td>
						<td><?=$value->created_at;?></td>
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

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
</style>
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
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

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