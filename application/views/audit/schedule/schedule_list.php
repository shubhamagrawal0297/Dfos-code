<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$flow_id = $this->input->get('checksheet_id_flow');
$this->load->view("layout/header");
?>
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
								Schedule Add
							</h3>
							<a href="<?=site_url()?>admin/process/flow/create?checksheet_id=<?=(!empty($flow_id) ? $flow_id : '');?>" style="margin-top: 15px;" class=" float-right"><button type="button" class="btn btn-blueButton">Back To Workflow</button></a>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/schedule/insert" id="userInsert" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<?php if(isset($schedule_unique_id)) { ?>
						<input type="hidden" name="schedule_unique_id" id="schedule_id_id" value="<?=$schedule_unique_id;?>">
						<input type="hidden" name="unselected_user" id="unselected_user" value="">
						<input type="hidden" name="checksheet_id"  value="<?=$edit_data->checksheet_id;?>">
						
					<?php } ?>

					<div class="m-portlet__body">

						<div class="row col-md-12">
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Schedule Type<span id="alert">*</span>
									</label>
									<select class="form-control m-select2" name="schedule_type" id="scheduleType" required>
										<option value="">---Select Type---</option>
										<option value="Static" <?=isset($edit_data) && $edit_data->schedule_type == 'Static' ? 'selected' : '';?>>Static</option>
										<option value="Dynamic" <?=isset($edit_data) && $edit_data->schedule_type == 'Dynamic' ? 'selected' : '';?>>Dynamic</option>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Repeat / No Repeat<span id="alert">*</span>
									</label>
									<select class="form-control m-select2" name="schedule_repeat" id="scheduleRepeat" required>
										<option value="">---Select Type---</option>
										<option value="1" <?=isset($edit_data) && $edit_data->schedule_repeat == '1' ? 'selected' : '';?>>Repeat</option>
										<option value="0" <?=isset($edit_data) && $edit_data->schedule_repeat == '0' ? 'selected' : '';?>>No Repeat</option>
									</select>
								</div>
							</div>
							<?php if(!$checksheet_id_flow){ ?>
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Checksheet<span id="alert">*</span>
									</label>
									<select class="form-control m-select2" name="checksheet_id" id="checksheetListSchedule" required <?=isset($schedule_unique_id) ? 'disabled' : '';?>>
										<option value="">------Checksheet------</option>
										<?php
											foreach ($checksheet_list as $key => $value) {
										?>
											<option value="<?=$value->checksheet_id;?>" <?=$edit_data && $edit_data->checksheet_id == $value->checksheet_id ? "selected" : "";?>><?=$value->checksheet_name?></option>
										<?php 
											}
										?>
									</select>
								</div>
							</div>
							<?php }else{?>
								<input type="hidden" name="checksheet_id" value="<?=$checksheet_id_flow;?>">
							<?php } ?>

							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										User<span id="alert">*</span>
									</label>
									<select class="form-control m-select2" id="userListSelect2" name="user_id[]" multiple required>
									</select>
								</div>
							</div>

							<div class="col-md-4 mt-3">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										Schedule Start Date
									</label>
									<input class="form-control m-input" id="schedule_date_picker" type="text" value="<?=isset($schedule_unique_id) ? date("m/d/Y",strtotime($edit_data->schedule_date)) : '';?>"  readonly placeholder="Select date" name="schedule_date" required="">
								</div>
							</div>
							<div class="col-md-4 mt-3" id="scheduleEndDate" <?=isset($edit_data) && $edit_data->schedule_repeat == '1' ? '' : 'style="display: none;"';?>>
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										Schedule End Date
									</label>
									<input class="form-control m-input" id="schedule_end_picker" type="text" value="<?=(isset($schedule_unique_id) && $edit_data->schedule_end_date != NULL) ? date("m/d/Y",strtotime($edit_data->schedule_end_date)) : '';?>"  readonly placeholder="Select date" name="schedule_end_date" />
								</div>
							</div>

							<div class="col-md-4 mt-3" id="frequencySection" <?=isset($edit_data) && $edit_data->schedule_repeat == '1' ? '' : 'style="display: none;"';?>>
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Frequency<span id="alert">*</span>
									</label>
									<select class="form-control m-select2" name="frequency" id="frequencySelect" required style="width: 100%;">
										<option value="">------Frequency------</option>
										<?php
											$data_frequency = array("Daily","Weekly","Monthly","Custom");
											foreach ($data_frequency as $key => $value) {
										?>
											<option value="<?=$value;?>" <?=isset($schedule_unique_id) && $edit_data->frequency == $value ? "selected" : "";?>><?=$value;?></option>
										<?php 
											}
										?>
									</select>
								</div>
							</div>
							<div class="col-md-4 mt-3" id="frequency_days_chk" <?=isset($edit_data) && $edit_data->frequency == 'Custom' ? '' : 'style="display: none;"';?>>
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Frequency Days
                                    </label>
                                    <input class="form-control m-input" id="frequency_days" type="number" value="<?=isset($edit_data) && $edit_data->frequency_days != NULL ? $edit_data->frequency_days : '';?>"  placeholder="" name="frequency_days" />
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
									<a href="<?=site_url();?>admin/schedule/list" type="reset" class="btn btn-secondary">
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
	
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body table-responsive">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>User</th>
						<th>Checksheet</th>
						<th>Schedule Type</th>
						<th>Start Date</th>
						<th>Frequecny</th>
						<th>Created</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($schedule_list){
							foreach ($schedule_list as $key => $value) {

								$selected_username = $this->ScheduleModel->getScheduleSelectedUserName($value->schedule_unique_id);
					?>
					<tr>
						<td><?=$selected_username;?></td>
						<td><?=$value->checksheet_name;?></td>
						<td><?=$value->schedule_type;?></td>
						<td><?=$value->schedule_date;?></td>
						<td><?=$value->frequency;?></td>
						<td><?=date("Y-m-d",strtotime($value->created_at));?></td>
						<td>
							<a href="<?=site_url();?>admin/schedule/list?schedule_unique_id=<?=$value->schedule_unique_id;?>&checksheet_id_flow=<?=$value->checksheet_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
							<a href="<?=site_url();?>admin/schedule/delete/<?=$value->schedule_unique_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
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
<?php if(isset($edit_data) && $edit_data !='') { ?>
<script type="text/javascript">
	var checksheet_id_edit = "<?=$edit_data->checksheet_id;?>";
	var user_id_edit_schedule = "<?=$edit_data->user_id;?>";
</script>
<?php } ?>		
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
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
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ -1 ]
	            }
	        ]
	    });
    });
</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/serverJS/select2AjaxCall.js?<?=time();?>" type="text/javascript"></script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script type="text/javascript">

	$('#scheduleType').select2({
		placeholder:"Select Schedule"
    });
    $('#checksheetListSchedule').select2({
		placeholder:"Select Checksheet"
    });
	$('#userListSelect2').select2({
		placeholder:"Select User"
    });
    $("#schedule_date_picker").datepicker({
    	todayHighlight: true,
    	startDate: "now()",
    	orientation: "bottom auto",
    });
    $("#schedule_end_picker").datepicker({
    	todayHighlight: true,
    	startDate: "now()",
    	orientation: "bottom auto",
    });
    $("#scheduleRepeat").select2({
    	placeholder: "Select Type"
    });
    $("#frequencySelect").select2({
    	placeholder: "Select Frequency"
    });
</script>

<script type="text/javascript">
	$('#frequencySelect').on('change', function(){
        var frequency = $(this).val();
        $('#frequency_days_chk').hide();
        $('#frequency_days').val('');
        if(frequency == 'Custom'){
            $('#frequency_days_chk').show();
        }
    });
    $('#scheduleRepeat').on('change', function(){
        var type = $(this).val();
        $('#frequencySection').hide();
        $('#frequency_days_chk').hide();
        $('#scheduleEndDate').hide();

        $('#frequencySelect option:selected').prop('selected',false);
        $('#frequency_days').val('');
        if(type == '1'){
            $('#frequencySection').show();
            $('#scheduleEndDate').show();

            var frequency = $('#frequencySelect').val();
            if(frequency == 'Custom'){
	            $('#frequency_days_chk').show();
	        }
        }
    });
</script>

<script type="text/javascript">
	var checksheet_id_flow = '<?=$checksheet_id_flow;?>';
	if(checksheet_id_flow && checksheet_id_flow !=''){
	  	getUserListChecksheetWise(checksheet_id_flow);
	}
</script>