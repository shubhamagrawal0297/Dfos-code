<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$flow_id = $this->input->get('alarm_id');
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
                            <h3 class="m-portlet__head-text" style="width: 100%;">
							<?php 
								if(!empty($_GET))
								{
									$result = $this->db->query("SELECT alarms.resource_id,alarms.parameter_id,ank_tags.tag_type,locations.location_name,ank_tags.parameter_name,alarms.alarm_name FROM `alarms` INNER JOIN ank_tags ON ank_tags.tag_id = alarms.parameter_id INNER JOIN locations ON locations.location_id = alarms.resource_id WHERE alarms.alarm_id = ".$_GET['alarm_id']."")->row();
									
									$check = $this->db->query("SELECT alarm_id,analog_id,analog_trigger_name,tag_id FROM `ank_analog` WHERE alarm_id = ".$_GET['alarm_id']."")->row();
									
									
								} 
								echo $result->alarm_name.' >> '.$result->tag_type;
								if($analog_list != '' && empty($edit_data->message))
								{
									$style = "style=display:none";
								}
								else if($analog_list != '' && !empty($edit_data->message))
								{
									$style = '';
								}
								else if($analog_list == '' && empty($edit_data->message))
								{
									$style = '';
								}
							?>
								<!--&nbsp;<button data-id='<?php echo $result->tag_type; ?>' data-analog_id="<?php echo $check->analog_id; ?>" data-trigger_name="<?php echo $check->analog_trigger_name; ?>" data-tag_id="<?php echo $check->tag_id; ?>" class='taginfo btn btn-success'>Fetch Status</button>-->
								
                            </h3>
                           <!--  <a href="<?=site_url()?>admin/process/flow/create?alarm_id=<?=(!empty($flow_id) ? $flow_id : '');?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a> -->
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?=site_url();?>admin/computervision/analogInserts" method="post" id="registerForm" novalidate <?php echo $style; ?>>

					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

					<?php if(isset($analog_id)) { ?>
                        <input type="hidden" name="analog_id" value="<?=$analog_id;?>">
                    <?php } ?>
					
					<?php if(isset($analog_id)) { ?>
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
                                <select class="form-control" name="counter_type" id="trigger_name" onchange="connection_change(this.value,1)" required>
										
										<option value="">---Select Type---</option>
										
										<option value="1"  <?php if(isset($analog_id)){if($edit_data->counter_type == '1'){ ?> selected="selected"<?php }} ?>>Aggregate</option>
										
										<option value="2"  <?php if(isset($analog_id)){if($edit_data->counter_type == '2'){ ?> selected="selected"<?php }} ?>>Time Based</option>
										<option value="3"  <?php if(isset($analog_id)){if($edit_data->counter_type == '3'){ ?> selected="selected"<?php }} ?>>Offline</option>
										<option value="4"  <?php if(isset($analog_id)){if($edit_data->counter_type == '4'){ ?> selected="selected"<?php }} ?>>Character Based</option>
                                    
                                </select>
								
                            </div>
                        </div>
						
						<div class="col-md-3 ank_counter"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Trigger Condition
                                </label>
								<span id="alert">*</span>
                                
								<select class="form-control" name="trigger_condition" id="trigger_condition" required>
										
										<option value="">---Select Condition---</option>
										
										<option value=">="  <?php if(isset($analog_id)){if($edit_data->trigger_condition == '>='){ ?> selected="selected"<?php }} ?>>>=</option>
										
										<option value="<="  <?php if(isset($analog_id)){if($edit_data->trigger_condition == '<='){ ?> selected="selected"<?php }} ?>><=</option>
										
										<option value="!="  <?php if(isset($analog_id)){if($edit_data->trigger_condition == '!='){ ?> selected="selected"<?php }} ?>>!=</option>
										
										<option value="="  <?php if(isset($analog_id)){if($edit_data->trigger_condition == '='){ ?> selected="selected"<?php }} ?>>=</option>
										<option value="On change"  <?php if(isset($analog_id)){if($edit_data->trigger_condition == 'On change'){ ?> selected="selected"<?php }} ?>> On change </option>
                                    
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 char_type"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Trigger Condition
                                </label>
								<span id="alert">*</span>
								<select class="form-control" name="trigger_condition_char" id="trigger_condition_char" required>
										<option value="">---Select Condition---</option>
										<option value="!="  <?php if(isset($analog_id)){if($edit_data->trigger_condition == '!=' && $edit_data->counter_type == '4'){ ?> selected="selected"<?php }} ?>>!=</option>
										
										<option value="="  <?php if(isset($analog_id)){if($edit_data->trigger_condition == '=' && $edit_data->counter_type == '4'){ ?> selected="selected"<?php }} ?>>=</option>
                                </select>
                            </div>
                        </div>
						
						<input type="hidden" name="alarm_id" value="<?=$_GET['alarm_id'];?>">
						
						<div class="col-md-3 mb-3 ank_counter"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Trigger Value
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($analog_id) ? $edit_data->analog_trigger_name : '';?>" id="analog_trigger_name" name="analog_trigger_name" <?= isset($analog_id) ? ($edit_data->tag ? '' : 'required=""') : 'required=""';?>>
								
                            </div>
                        </div>
                        <div class="col-md-3 mb-3 char_type"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Trigger Value
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($analog_id) && $edit_data->counter_type == '4' ? $edit_data->analog_trigger_name : '';?>" id="analog_trigger_name" name="analog_trigger_name_char" <?= isset($analog_id) ? ($edit_data->tag ? '' : 'required=""') : 'required=""';?>>
								
                            </div>
                        </div>
                        <div class="col-md-3 ank_counter"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Dynamic Tag
                                </label>
                                <select class="form-control" name="dynamic_tag" id="dynamic_tag">
									<option value="">---Select Tag---</option>
									<?php 
									$alarmData = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$_GET['alarm_id']);
									$resourceSensorTags = $this->Sitefunction->fetchData("ank_tags",array("resource_id"=>$alarmData->resource_id, "tag_classification"=>"Sensor", "parameter_name"=>"analog","deleted_at"=>'0000-00-00 00:00:00'));
									if($resourceSensorTags){
										foreach ($resourceSensorTags as $tkey => $tvalue) {?>
											<option value="<?="tag".$tvalue->tag_id?>" <?php if(isset($analog_id)){if($edit_data->tag == 'tag'.$tvalue->tag_id){ ?> selected="selected"<?php }} ?> ><?=$tvalue->tag_id?>-<?=$tvalue->tag_type?></option>
											<?php
										}
									}
									?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 char_type"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Dynamic Tag
                                </label>
                                <select class="form-control" name="dynamic_tag_char" id="dynamic_tag">
									<option value="">---Select Tag---</option>
									<?php 
									$alarmData = $this->Sitefunction->getIdWiseData("alarms","alarm_id",$_GET['alarm_id']);
									$resourceSensorTags = $this->Sitefunction->fetchData("ank_tags",array("resource_id"=>$alarmData->resource_id, "tag_classification"=>"Sensor", "parameter_name"=>"analog","deleted_at"=>'0000-00-00 00:00:00'));
									if($resourceSensorTags){
										foreach ($resourceSensorTags as $tkey => $tvalue) {?>
											<option value="<?="tag".$tvalue->tag_id?>" <?php if(isset($analog_id)){if($edit_data->tag == 'tag'.$tvalue->tag_id && $edit_data->counter_type == '4'){ ?> selected="selected"<?php }} ?> ><?=$tvalue->tag_id?>-<?=$tvalue->tag_type?></option>
											<?php
										}
									}
									?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3 ank_counter"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Lower Limit
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($analog_id) ? $edit_data->lower_limit : '';?>" id="lower_limit" name="lower_limit" <?= isset($analog_id) ? ($edit_data->tag ? 'required=""' : '') : '';?> />
                            </div>
                        </div>

                        <div class="col-md-3 ank_counter"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Upper Limit
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($analog_id) ? $edit_data->upper_limit : '';?>" id="upper_limit" name="upper_limit" <?= isset($analog_id) ? ($edit_data->tag ? 'required=""' : '') : '';?> />
                            </div>
                        </div>
						
						<div class="col-md-3 ank_counter"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Notification Duration(In Min.)
                                </label>
								<span id="alert">*</span>
                                <input class="form-control" type="text" value="<?=isset($analog_id) ? $edit_data->interval_time_min : '';?>" id="interval_time_min" name="interval_time_min" required>
								
                            </div>
                        </div>
						
						<div class="col-md-2 ank_counter1"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Counter Time
                                </label>
								
                                <input class="form-control" type="time" value="<?=isset($analog_id) ? $edit_data->counter_time : '';?>" id="counter_time" name="counter_time">
								
                            </div>
                        </div>
						
						<div class="col-md-3"> 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Notification Title
                                </label>
								<span id="alert">*</span>
                                <textarea cols="50" class="form-control" type="text" id="message" name="message" required=""><?=isset($analog_id) ? $edit_data->message : '';?></textarea>
								
                            </div>
                        </div>
                        <div class="col-md-3">
                        	<div class="form-group m-form__group">
                        		<label class="form-label" for="delay_minutes">Delay(in min)</label>
                        		<input type="number" name="delay_minutes" class="form-control" id="delay_minutes" value="<?=(isset($analog_id) && !empty($edit_data->delay_minutes) ? $edit_data->delay_minutes : 0);?>" >
                        	</div>
                        </div>
                        <div class="col-md-2 notwholeday">
                        	<label class="m-checkbox">
                        		<input type="checkbox" name="checkWholeDay" id="checkWholeDay" <?=(isset($analog_id) && !empty($edit_data->start_time) && $edit_data->start_time != '00:00:00' ? 'checked' : '');?> >Not Whole day<span></span>
							</label>
                        </div>
                        <div class="col-md-3 blockStart" style="display: <?=(isset($analog_id) && !empty($edit_data->start_time) && $edit_data->start_time != '00:00:00' ? 'block' : 'none');?>;" > 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Day Start Time
                                </label>
								<!-- <span id="alert">*</span> -->
                                <!-- <input class="form-control" type="text" value="<?=isset($analog_id) ? $edit_data->lower_limit : '';?>" id="start_time" name="start_time"  /> -->
                                <div class='input-group timepicker'>
									<input type='text' name="start_time" id="start_time" class="form-control m-input" readonly placeholder="Select Start time" type="text" value="<?=isset($analog_id) && !empty($edit_data->start_time) ? date("h:i a",strtotime($edit_data->start_time))  : '';?>" style="border-radius: 0;" />
									<!-- <span class="input-group-addon">
										<i class="la la-clock-o"></i>
									</span> -->
									<!--  -->
								</div>
                            </div>
                        </div>

                        <div class="col-md-3 blockEnd" style="display: <?=(isset($analog_id) && !empty($edit_data->end_time) && $edit_data->end_time != '00:00:00' ? 'block' : 'none');?>;" > 
                           <div class="form-group m-form__group">
                                <label for="example-email-input" class="form-label">
                                    Day End Time
                                </label>
								<!-- <span id="alert">*</span> -->
                                <!-- <input class="form-control" type="text" value="<?=isset($analog_id) ? $edit_data->upper_limit : '';?>" id="end_time" name="end_time" /> -->
                                <div class='input-group timepicker'>
                                	<!-- <input type='text' class="form-control" id="m_timepicker_1" readonly placeholder="Select time" type="text"/> -->
									<input type='text' name="end_time" id="end_time" class="form-control " readonly placeholder="Select end time" type="text" value="<?=isset($analog_id) && !empty($edit_data->end_time) ? date("h:i a",strtotime($edit_data->end_time))  : '';?>" style="border-radius: 0;" />
									<!-- <span class="input-group-addon">
										<i class="la la-clock-o"></i>
									</span> -->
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
                    <div class="m-portlet__foot m-portlet__foot--fit" style="margin-top:10px;">
					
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
					
                    <div>
                        <div class="m-form__actions">
                            <div class="row" style="margin-top: -20px;">
                               <div class="col-12 text-left">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a href="#" class="btn btn-secondary">
                                        Cancel
                                    </a>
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
					 
					  <h4 class="modal-title"><strong>Counter Information</strong></h4>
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
						<tr>
						
						<th title="Field #4">
                            Action
                        </th>
						 <th title="Field #2">
                            Alarm Type
                        </th>
                        <th title="Field #2">
                            Trigger
                        </th>
						
						<th title="Field #2">
                            Trigger Condition
                        </th>
						
						<th title="Field #2">
                            Counter Time
                        </th>
						
                        <th title="Field #2">
                            Notification Duration (In Min.)
                        </th>
						
                        <th title="Field #2">
                            Notification
                        </th>
                        <!--<th title="Field #2">
                           Last Name
                        </th>-->
                        
                        <th title="Field #2">
                            Parameter Type
                        </th>
						
						<th title="Field #2">
                            Parameter Type
                        </th>
                       
                        
					</tr>
				</thead>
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
					
                        if($analog_list !=''){
                            foreach ($analog_list as $key => $value){
							//echo "<pre>"; print_r($value);	exit;
                    ?>
                    <tr>
						
						<td>
                            <a href="<?=site_url();?>admin/computervision/AnalogListEdit/<?=$value->analog_id;?>?list_id=<?=$list_id;?>&alarm_id=<?=$value->alarm_id?>"><i class="flaticon-edit-1 editIcon"></i></a>
                            <a href="<?=site_url();?>admin/computervision/analogdelete/<?=$value->analog_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
							&nbsp;
							<button data-id='<?php echo $value->tag_type; ?>' data-analog_id="<?php echo $value->analog_id; ?>" data-trigger_name="<?php echo $value->analog_trigger_name; ?>" data-alarm_id="<?php echo $value->alarm_id; ?>" data-tag_id="<?php echo $value->tag_id; ?>" class='taginfo btn btn-success'>Test Trigger</button>
                        </td>
                        
						<td>
                            <?php 
							
								if($value->counter_type==1)
								{
									echo "Aggregate";
								}else if($value->counter_type==2){
									echo "Time Based";
								}else if($value->counter_type==4){
									echo "Character Based";
								}else{
									echo "Offline";
								}
							
							?>
                        </td>
						
						<td>
                            <?=$value->analog_trigger_name;?>
                        </td>
						
						<td>
                            <?=$value->trigger_condition;?>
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
	$("#checkWholeDay").change(function(){
		if(this.checked) {
			$(".blockStart").show();
			$(".blockEnd").show();
		}else{
			$(".blockStart").hide();
			$(".blockEnd").hide();ss
		}
	});

	//== Class definition

	var BootstrapTimepicker = function () {
	    
	    //== Private functions
	    var demos = function () {

	    	// $('#m_timepicker_1, #m_timepicker_1_modal').timepicker();
	    	$('#start_time, #m_timepicker_1_modal').timepicker();
	    	$('#end_time, #m_timepicker_1_modal').timepicker();
	       
	        // minimum setup
	        // $('#start_time').timepicker({
	        //     minuteStep: 1,
	        //     showSeconds: false,
	        //     showMeridian: false,
	        //     snapToStep: true
	        // });

	        // default time
	        // $('#end_time').timepicker({
	        //     minuteStep: 1,
	        //     showSeconds: false,
	        //     showMeridian: false,
	        //     snapToStep: true
	        // });
	    }

	    return {
	        // public functions
	        init: function() {
	            demos(); 
	        }
	    };
	}();

	jQuery(document).ready(function() {    
	    BootstrapTimepicker.init();
	});

	$(document).on('change', '[name="dynamic_tag"]', function() {
    	var dynamicLimit = $(this).val();
    	if(dynamicLimit) {
    		$('#analog_trigger_name').removeAttr('required');

    		$('[name="lower_limit"]').attr("required","");
    		$('[name="upper_limit"]').attr("required","");
    	} else {
    		$('#analog_trigger_name').attr("required","");

    		$('[name="lower_limit"]').removeAttr("required");
    		$('[name="upper_limit"]').removeAttr("required");
    	}
    });
    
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
	
function connection_change(val, id){
	$(".ank_counter").hide();
	$(".ank_counter1").hide();
	$(".notwholeday").show();
	if(val==='1'){
		$(".ank_counter").show();
		$(".ank_counter1").hide();
		$(".char_type").hide();
	}else if(val==='2'){
		$(".ank_counter").hide();
		$(".ank_counter1").show();
		$(".char_type").hide();
	}
	else if(val==='3'){
		$(".ank_counter").hide();
		$(".ank_counter1").hide();
		$(".notwholeday").hide();
		$(".char_type").hide();
	}else if(val==='4'){
		$(".ank_counter").hide();
		$(".ank_counter1").hide();
		$(".notwholeday").hide();
		$(".char_type").show();
	}
}

  $(function () {
	  $(".ank_counter").hide();
	  $(".ank_counter1").hide();
	  $(".notwholeday").show();
	  $(".char_type").hide();
    $('#trigger_name').on('change', function () {
        if ($(this).val() === "1") {
            $(".ank_counter").show();
            $(".ank_counter1").hide()
			$(".char_type").hide();
			
        } else if($(this).val() === "2") {
            $(".ank_counter1").show();
            $(".ank_counter").hide();
            $(".char_type").hide();
        }
        else if($(this).val() === "3")
        {
        	$(".notwholeday").hide();
        	$(".ank_counter").hide();
			$(".ank_counter1").hide();
			$(".char_type").hide();
        }
        else if($(this).val() === "4")
        {
        	$(".notwholeday").hide();
        	$(".ank_counter").hide();
			$(".ank_counter1").hide();
			$(".char_type").show();
        }
    }).change();
});

	
</script>
<script type='text/javascript'>
$(document).ready(function(){
	$('.taginfo').click(function(){
		//alert("hello");
		$('#tagModal').modal('hide'); 
		var counter_id = $(this).data('id');
		var analog_id = $(this).data('analog_id');
		var trigger_name = $(this).data('trigger_name');
		var tag_id = $(this).data('tag_id');
		var col_name = "tag"+tag_id;
		var alarm_id=$(this).data('alarm_id');

//alert(tag_id+ "," +counter_id+ "," +analog_id+ "," +trigger_name+", "+col_name+", "+alarm_id );


		$.ajax({
			//url: '<?php echo site_url("admin/computervision/ComputerVisionControllerNew/infoAnalogModelPopup"); ?>',
			url: '<?php echo site_url("admin/computervision/ComputerVisionController/triggerAlarmNotification"); ?>',
			type: 'GET',
			//data: {counter_id: counter_id, analog_id: analog_id, trigger_name: trigger_name, tag_id: tag_id, tag_col_name: col_name, alarm_id: alarm_id},
			data: {id: analog_id, tag_id: tag_id, alarm_id: alarm_id},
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
</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
