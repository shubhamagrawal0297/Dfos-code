<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
	.addUsers{
	    border: 1px solid;
	    text-align: center;
	    width: 30px;
	    height: 30px;
	    line-height: 30px;
	    border-radius: 20px;
	    background-color: darkgray;
	    color: #fff;
	    cursor: pointer;
	    margin-top: 10px;
	    margin-left: 10px;
	}
	.form-control {
		border-radius: 20px;
	}
	.select2-container--default.select2-container--focus .select2-selection--multiple{
		border-radius: 20px !important;
	}
	.select2-container--default .select2-selection--multiple{
		border-radius: 20px !important;
	}
	/* <!-- @maulik@24012025 - back button --> */
	.back-btn {
        float: right;
        margin-top: -48px;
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
                            <h3 class="m-portlet__head-text" style="width: 90rem;">
							<?php 
							if(!empty($_GET))
								{
									$result = $this->db->query("SELECT alarms.resource_id,alarms.parameter_id,ank_tags.tag_type,locations.location_name,ank_tags.parameter_name,alarms.alarm_name FROM `alarms` INNER JOIN ank_tags ON ank_tags.tag_id = alarms.parameter_id INNER JOIN locations ON locations.location_id = alarms.resource_id WHERE alarms.alarm_id = ?", array((int) $_GET['alarm_id']))->row();
									
									$check = $this->db->query("SELECT alarm_id,counter_id FROM `ank_counter` WHERE alarm_id = ?", array((int) $_GET['alarm_id']))->row();
									
									//print_r($edit_data); exit;
									
								}
							echo htmlspecialchars((string) $result->alarm_name, ENT_QUOTES, 'UTF-8').' >> '.htmlspecialchars((string) $result->tag_type, ENT_QUOTES, 'UTF-8');
							
							if($boolean_list != '' && empty($edit_data->message))
							{
								$style = "style=display:none";
							}
							else if($boolean_list != '' && !empty($edit_data->message))
							{
								$style = '';
							}
							else if($boolean_list == '' && empty($edit_data->message))
							{
								$style = '';
							}
							?>
                                
                            </h3>
                        </div>
						<!-- @maulik@24012025 - back button -->
						<div>
							<?php 
								$list_id = $_GET['list_id'];
								$alarm_id = $_GET['alarm_id'];
								$backUrl = !empty($list_id && $alarm_id) ? site_url('admin/booleanList/' . $list_id . '?alarm_id=' . $alarm_id) : site_url('admin/process/flow/view');
							?>
							<a href="<?= htmlspecialchars((string) $backUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-dark back-btn">Back</a>
						</div>
						<!-- end -->
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url();?>admin/computervision/booleanInserts" method="post" id="registerForm" novalidate <?php echo $style; ?>>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					
					<?php if(isset($boolean_id)) { ?>
                        <input type="hidden" name="boolean_id" value="<?=$boolean_id;?>">
                    <?php } ?>
					
					<?php if(isset($boolean_id)) { ?>
                        <input type="hidden" name="tag_id" value="<?=$edit_data->tag_id;?>">
                    <?php }else{ ?>
					<input type="hidden" name="tag_id" value="<?=$this->uri->segment(3);?>">
                    <?php } ?>
                    <div class="m-portlet__body" style="display: block;margin-left: 30px;margin-right: 30px;" class="userCreate">
                      <div class="userCreate">  
						<div class="row col-md-12">
						
						
						<div class="col-md-3"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Alarm Type
                                </label>
								<span id="alert">*</span>
                                <select class="form-control" name="counter_type" id="counter_type" onchange="connection_change(this.value,1)" required>
										
										<option value="">---Select Type---</option>
										
										<option value="1"  <?php if(isset($boolean_id)){if($edit_data->counter_type == '1'){ ?> selected="selected"<?php }} ?>>Aggregate</option>
										
										<option value="2"  <?php if(isset($boolean_id)){if($edit_data->counter_type == '2'){ ?> selected="selected"<?php }} ?>>Time Based</option>
										<option value="3"  <?php if(isset($boolean_id)){if($edit_data->counter_type == '3'){ ?> selected="selected"<?php }} ?>>Offline</option>
                                    
                                </select>
								
                            </div>
                        </div>
						
						
						<input type="hidden" name="alarm_id" value="<?=htmlspecialchars((string) $_GET['alarm_id'], ENT_QUOTES, 'UTF-8');?>">
					
						<div class="col-md-3 ank_counter" > 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Boolean Condition
                                </label>
								
                                <select class="form-control" name="trigger_name" id="trigger_name">
										
										<option value="">---Select Condition---</option>
										
										<option value="!="  <?php if(isset($boolean_id)){if($edit_data->trigger_condition == '!='){ ?> selected="selected"<?php }} ?>>!=</option>
										
										<option value="="  <?php if(isset($boolean_id)){if($edit_data->trigger_condition == '='){ ?> selected="selected"<?php }} ?>>=</option>

										<option value="On change"  <?php if(isset($boolean_id)){if($edit_data->trigger_condition == 'On change'){ ?> selected="selected"<?php }} ?>> On change </option>
                                    
                                </select>
								
                            </div>
                        </div>
						
						
						<div class="col-md-3 ank_counter"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Boolean Value
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($boolean_id) ? $edit_data->analog_trigger_name : '';?>" id="to" name="to" required>
								
                            </div>
                        </div>
						
						<div class="col-md-3 ank_counter"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Notification Duration (In Min.)
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($boolean_id) ? $edit_data->interval_time_min : '';?>" id="interval_time_min" name="interval_time_min" required>
								
                            </div>
                        </div>
						
						<div class="col-md-2 mt-4 ank_counter1"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Counter Time
                                </label>
								
                                <input class="form-control" type="time" value="<?=isset($boolean_id) ? $edit_data->counter_time : '';?>" id="counter_time" name="counter_time">
								
                            </div>
                        </div>
						<div class="col-md-3 from-value" style="display:<?=(isset($boolean_id) && $edit_data->trigger_condition == 'On change' ? 'block;' : 'none;');?>" >
                        	<div class="form-group m-form__group">
                        		<label class="form-label" for="from_value">From</label>
                        		<input type="number" name="from_value" class="form-control" id="from_value" min="0" max="1" value="<?=(isset($boolean_id) && !empty($edit_data->from_value) ? $edit_data->from_value : 0);?>" >
                        	</div>
                        </div>
						<div class="col-md-3 to-value" style="display:<?=(isset($boolean_id) && $edit_data->trigger_condition == 'On change' ? 'block;' : 'none;');?>" >
                        	<div class="form-group m-form__group">
                        		<label class="form-label" for="to_value">To</label>
                        		<input type="number" name="to_value" class="form-control" id="from_value" min="0" max="1" value="<?=(isset($boolean_id) && !empty($edit_data->to_value) ? $edit_data->to_value : 0);?>" >
                        	</div>
                        </div>
						
						<div class="col-md-3 "> <!-- mt-4 -->
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Notification Title 
                                </label>
								<span id="alert">*</span>
                                <textarea cols="50" class="form-control" type="text" id="message" name="message" required=""><?=isset($boolean_id) ? $edit_data->message : '';?></textarea>
								
                            </div>
                        </div>	
						
                        <div class="col-md-3 delay-minutes">
                        	<div class="form-group m-form__group">
                        		<label class="form-label" for="delay_minutes">Delay(in min)</label>
                        		<input type="number" name="delay_minutes" class="form-control" id="delay_minutes" value="<?=(isset($boolean_id) && !empty($edit_data->delay_minutes) ? $edit_data->delay_minutes : 0);?>" >
                        	</div>
                        </div>
                        <div class="col-md-2 mt-4 notwholeday">
                        	<label class="m-checkbox" style="margin-top:42px;" >
                        		<input type="checkbox" name="checkWholeDay" id="checkWholeDay" <?=(isset($boolean_id) && !empty($edit_data->start_time) && $edit_data->start_time != '00:00:00' ? 'checked' : '');?> >Not Whole day<span></span>
							</label>
                        </div>
                        <div class="col-md-3 mt-4 blockStart" style="display: <?=(isset($boolean_id) && !empty($edit_data->start_time) && $edit_data->start_time != '00:00:00' ? 'block' : 'none');?>;" > 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Day Start Time
                                </label>
                                <div class='input-group timepicker'>
									<input type='text' name="start_time" id="start_time" class="form-control m-input" readonly placeholder="Select Start time" type="text" value="<?=isset($boolean_id) && !empty($edit_data->start_time) ? date("h:i a",strtotime($edit_data->start_time))  : '';?>" style="border-radius: 0;" />
								</div>
                            </div>
                        </div>
                        <div class="col-md-3 mt-4 blockEnd" style="display: <?=(isset($boolean_id) && !empty($edit_data->end_time) && $edit_data->end_time != '00:00:00' ? 'block' : 'none');?>;" > 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Day End Time
                                </label>
                                <div class='input-group timepicker'>
                                	<!-- <input type='text' class="form-control" id="m_timepicker_1" readonly placeholder="Select time" type="text"/> -->
									<input type='text' name="end_time" id="end_time" class="form-control " readonly placeholder="Select end time" type="text" value="<?=isset($boolean_id) && !empty($edit_data->end_time) ? date("h:i a",strtotime($edit_data->end_time))  : '';?>" style="border-radius: 0;" />
								</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                        	<div class="form-group m-form__group">
                        		<label class="form-label" for="tagids">Tag</label>
                        		<select class="form-control m-input m-select2" name="tagids[]" id="tagids" multiple>
                        			<?php if(!empty($tag_list)) :
                        				$id_arr = !empty($edit_data->tag_ids) ? explode(",",$edit_data->tag_ids) : array();
                        			 ?>
                        				<?php foreach ($tag_list as $tkey => $trow) : ?>
                        					<option value="<?=$trow->tag_id;?>" <?=(in_array($trow->tag_id,$id_arr) ? 'selected' : '');?> ><?=$trow->tag_type;?></option>
                        				<?php endforeach; ?>
                        			<?php endif; ?>

                        		</select>
                        	</div>
                        </div>
                    </div>
					</div>
            <div class="m-portlet__foot m-portlet__foot--fit" style="margin-top:10px"> 
                    <div>
						<?php
							if(!empty($_GET['list_id']))
							{
								$list_id = $_GET['list_id'];
								$alarm_id = $_GET['alarm_id'];
							}
							else
							{
								$list_id = $this->uri->segment(3);
								$alarm_id = $_GET['alarm_id'];
							} 
						?>
                        <div class="m-form__actions">
                            <div class="row" style="margin-top: -20px;">
                                <div class="col-12 text-left">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                     <a href="#" class="btn btn-secondary">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
				</form>
            </div>
        </div>
    </div>
	<!-- Modal -->
			<div class="modal fade" id="tagModal" role="dialog" style="display:none">
				<div class="modal-dialog">
				
					<!-- Modal content-->
					<div class="modal-content" style="margin-top: 100px;">
						<div class="modal-header">
						 
						  <h4 class="modal-title"><strong>Boolean Information</strong></h4>
						</div>
						<div class="modal-body">
						  
						</div>
						<div class="modal-footer">
						  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
						</div>
					</div>
				  
				</div>
			</div>
	<!---- End Model Code ----->
			<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>
                            Action
                        </th>
						
                       <th>
                            Alarm Type
                        </th>
						
                        <th>
                            Alarm Condition
                        </th>
						<th>
                           Boolean Value
                        </th>
						<th>
                            Boolean Time
                        </th>
						
						<th>
                            Notification Duration (In Min.)
                        </th>
						
                        <th>
                            Notification
                        </th>
                        
                        
                        <th>
                            Parameter Name
                        </th>
						
						<th>
                            Parameter Type
                        </th>
					</tr>
				</thead>
				<tbody>
					<?php
					
						if(!empty($_GET['list_id']))
						{
							$list_id = $_GET['list_id'];
						}
						else
						{
							$list_id = $this->uri->segment(3);
						}
					
                        if($boolean_list !=''){
                            foreach ($boolean_list as $key => $value){
							//echo "<pre>"; print_r($value);	//exit;
                    ?>
                    <tr>
						
						<td>
                            <a href="<?=site_url();?>admin/computervision/booleanListEdit/<?=htmlspecialchars((string) $value->ank_boolean_id, ENT_QUOTES, 'UTF-8');?>?list_id=<?=htmlspecialchars((string) $list_id, ENT_QUOTES, 'UTF-8');?>&alarm_id=<?=htmlspecialchars((string) $value->alarm_id, ENT_QUOTES, 'UTF-8');?>"><i class="flaticon-edit-1 editIcon"></i></a>
							
                            <a href="<?=site_url();?>admin/computervision/booleandelete/<?=$value->ank_boolean_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
							&nbsp;<button data-id='<?php echo $value->tag_type; ?>' data-tag_id="<?php echo $value->tag_id; ?>" data-ank_boolean_id="<?=$value->ank_boolean_id;?>" data-trigger_name="<?php echo $value->to; ?>" data-alarm_id="<?=$value->alarm_id?>" class='taginfo btn btn-success'>Test Trigger</button>
                        </td>
                        
						<td>
                            <?php 
							
								if($value->counter_type==1)
								{
									echo "Aggregate";
									
								}else if($value->counter_type==2){
									
									echo "Time Based";
								}else{
									echo "Offline";
								}	
							
							?>
                        </td>
                        
						<td>
                            <?=$value->trigger_name;?>
                        </td>
						
						<td>
                            <?=$value->to;?>
                        </td>
						
						<td>
                            <?=$value->counter_time;?>
                        </td>
                        
						<td>
                            <?=$value->interval_time_min;?>
                        </td>
						
						<td>
                            <?=$value->message;?>
                        </td>
                        
						<!--<td>
							<?//=$value->lastname; ?>
                        </td>-->
                        
                        <td>
                            <?=$value->tag_type;?>
                        </td>
                        
                        <td>
                            <?=strtoupper($value->parameter_name);?>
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
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
</style>
<script type="text/javascript">
	$("#tagids").select2({placeholder:"Select Tag"});
	$('#start_time, #m_timepicker_1_modal').timepicker();
	$('#end_time, #m_timepicker_1_modal').timepicker();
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
    $("#checkWholeDay").change(function(){
		if(this.checked) {
			$(".blockStart").show();
			$(".blockEnd").show();
		}else{
			$(".blockStart").hide();
			$(".blockEnd").hide();ss
		}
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


<script type='text/javascript'>
$(document).ready(function(){
	$('.taginfo').click(function(){
		 $('#tagModal').modal('hide'); 
		var tag_id = $(this).data('tag_id');
		var ank_boolean_id = $(this).data('ank_boolean_id');
		var alarm_id = $(this).data('alarm_id');
		// var csrf_token = '<?=$this->security->get_csrf_hash();?>';
		$.ajax({
			url: '<?php echo site_url("admin/computervision/ComputerVisionController/triggerAlarmNotification"); ?>',
			type: 'GET',
			data: {tag_id: tag_id,id: ank_boolean_id,alarm_id: alarm_id},
			success: function(response){
				if(response!='')
				{
					$("#tagModal").modal({backdrop: false});
					$('.modal-body').html(response); 
					$('#tagModal').modal('show');
				}
				//console.log(response);
			}
		});
	});
});

function connection_change(val, id){
	$(".ank_counter").hide();
	$(".ank_counter1").hide();
	$(".notwholeday").hide();
	
	if(val == '1'){
		$(".ank_counter").show();
		$(".ank_counter1").hide();
		$(".notwholeday").show();
	}else if(val == '2'){
		$(".ank_counter").hide();
		$(".ank_counter1").show();
		$(".notwholeday").show();
	}else if(val == '3'){
		$(".ank_counter").hide();
		$(".ank_counter1").hide();
		$(".notwholeday").hide();
	}
}

$(function () {
  	$(".ank_counter").hide();
  	$(".ank_counter1").hide();
  	$(".notwholeday").hide();
    $('#counter_type').on('change', function () {
        if ($(this).val() == "1") {
            $(".ank_counter").show();
            $(".ank_counter1").hide()
			$(".notwholeday").show();
        } else if($(this).val() == "2") {
            $(".ank_counter1").show();
            $(".ank_counter").hide();
            $(".notwholeday").show();
        }
        else if($(this).val() == "3")
        {
        	$(".ank_counter").hide();
			$(".ank_counter1").hide();
			$(".notwholeday").hide();
        }
    }).change();

    $('#trigger_name').on('change', function () {
        if ($(this).val() === "On change") {
            $(".ank_counter").hide();
			// $(".delay-minutes").hide();
			$(".from-value").show();
			$(".to-value").show();
            $(this).parents('.ank_counter').show();
        } else {
        	$(".ank_counter").show();
			// $(".delay-minutes").show();
			$(".from-value").hide();
			$(".to-value").hide();
        }
    }).change();

});


</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
