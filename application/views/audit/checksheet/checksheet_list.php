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
	<div class="row">
		<div class="col-md-12">
			<div style="display: block;text-align: right;">
				<a href="<?=site_url();?>admin/section/list" class="btn btn-default" style="margin-bottom: 10px;text-align: right;">Add Section</a>
			</div>
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								Checksheet Add
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/checksheet/insert" id="userInsert" novalidate>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
					<?php if(isset($checksheet_id)) { ?>
						<input type="hidden" name="checksheet_id" id="checksheet_id_id" value="<?=$checksheet_id;?>">
						<input type="hidden" name="checksheet_qr_code" id="checksheet_qr_code" value="<?=$edit_data->checksheet_qr_code;?>">
					<?php } ?>
					<div class="m-portlet__body">
						<div class="row col-md-12">
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										Checksheet Name<span id="alert">*</span>
									</label>
									<input class="form-control m-input" type="text" value="<?=isset($checksheet_id) ? $edit_data->checksheet_name : '';?>" name="checksheet_name" required="">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label for="example-email-input" class="form-label">
										Checksheet Control Number
									</label>
									<input class="form-control m-input" type="text" value="<?=isset($checksheet_id) ? $edit_data->device_id : '';?>" name="device_id">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-form__group row">
									<label class="form-label">Users</label>
									<select class="form-control m-select2" id="selected_user_id" name="selected_user_id[]" multiple>
										<option value="">---Select User---</option>
										<?php
											foreach ($user_list as $key => $value) {
											if($edit_data && $edit_data->selected_user_id && in_array($value->user_id, explode(',', $edit_data->selected_user_id))) {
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
							<!-- <div class="col-md-4 mt-3">
								<div class="form-group m-form__group row">
									<label class="form-label"><?=$dylabels->resource_label;?></label>
									<select class="form-control m-select2" id="location_id" name="checksheet_resources[]" multiple>
										<option value="">---Select <?=$dylabels->resource_label;?>---</option>
										<?php
											foreach ($resource_list as $key => $value) {
											if($edit_data && $edit_data->checksheet_resources && in_array($value->location_id, explode(',', $edit_data->checksheet_resources))) {
												$selected = "selected";
											}else{
												$selected = "";
											}
										?>
											<option value="<?=$value->location_id;?>" <?=$selected;?>><?=$value->location_name;?></option>
										<?php
											}
										?>
									</select>
								</div>
							</div> -->
							<div class="col-md-4 mt-3">
								<div class="form-group m-form__group row">
									<label class="form-label">Approvers</label>
									<select class="form-control m-select2" id="checksheet_approvers" name="checksheet_approvers[]" multiple>
										<option value="">---Select Approver---</option>
										<?php
											foreach ($user_list as $key => $value) {
											if($edit_data && $edit_data->checksheet_approvers && in_array($value->user_id, explode(',', $edit_data->checksheet_approvers))) {
												$selected = "selected";
											}else{
												$selected = "";
											}
											if($value->user_type == "Approver"):
										?>
											<option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
										<?php
											endif;
											}
										?>
									</select>
								</div>
							</div>
						</div>

						<div class="row col-md-12" style="margin-top: 20px;">
							<div class="col-md-12">
								<div class="form-group m-form__group row">
									<input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;" class="" name="is_section_wise_audit" value="1" <?=(isset($edit_data) && $edit_data->is_section_wise_audit == 1) ? "checked": ''; ?>> Is Section Wise Audit
									<input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;margin-left: 10px;" class="" name="is_signature" value="1" <?=(isset($edit_data) && $edit_data->is_signature == 1) ? "checked": ''; ?>> Is Signature
									<input type="checkbox" style="width: 20px;height: 18px;margin-right: 8px;margin-left: 10px;" class="" name="is_allow_new_audit" value="1" <?=(isset($edit_data) && $edit_data->is_allow_new_audit == 1) ? "checked": ''; ?>> Is allow Re-audit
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
	</div>
	
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th style="width: 20%;">Controls</th>
						<th>Checksheet Name</th>
						<th><?=$dylabels->resource_label;?></th>
						<th>Users</th>
						<th>Approver</th>
						<th>Control Number</th>
						<th>Is section audit</th>
						<th>Is signature</th>
						<th>Created</th>
						<th>Status</th>
						<?php if($user_role > 4) { ?> 
							<th>Preview</th>
						<?php } ?>
					</tr>
				</thead>
				<tbody>
					<?php
						if($checksheet_list){
							foreach ($checksheet_list as $key => $value) {
								$user_name = "";
								if($value->selected_user_id){
									$user_object = $this->ChecksheetModel->getSelectedChecksheetUser($value->selected_user_id);	
									$user_name = $user_object->name;
								}
								$checksheet_approvers = "";
								if($value->checksheet_approvers){
									$user_object = $this->ChecksheetModel->getSelectedChecksheetUser($value->checksheet_approvers);
									$checksheet_approvers = $user_object->name;
								}
								$resource_data = $this->ChecksheetModel->getChecksheetResources($value->checksheet_id);
								$checksheet_resources = $resource_data ? $resource_data->name : "";
					?>
					<tr>
						<td style="width: 20%;">
							<a class="btn action_btn" href="<?=site_url();?>admin/checksheet/clone/<?=$value->checksheet_id;?>" onclick="return confirm('Are you sure want to clone this checksheet?')"><i class="flaticon-file-1 deleteIcon" title="Clone"></i></a>
							<a class="btn action_btn" href="<?=site_url();?>admin/checksheet/list?checksheet_id=<?=$value->checksheet_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
							<a class="btn action_btn" href="<?=site_url();?>admin/checksheet/delete/<?=$value->checksheet_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
							<?php if($value->checksheet_qr_code):?>
								
								<a href="<?=site_url();?>uploads/qr_codes/checksheets/<?=$value->checksheet_id;?>/<?=$value->checksheet_qr_code;?>" class="btn action_btn" target="_blank" rel="noopener noreferrer"><img src="<?=site_url();?>uploads/qr_codes/checksheets/<?=$value->checksheet_id;?>/<?=$value->checksheet_qr_code;?>" width="20"></a>
								
							<?php endif;?>
							<a class="btn action_btn" href="<?=site_url();?>admin/question/list/new/<?=$value->checksheet_id;?>"><i class="fa fa-eye" title="View"></i></a>
						</td>
						<td><a href="<?=site_url();?>admin/question/list/new/<?=$value->checksheet_id;?>" style="color: #1B7EBC;"><?=$value->checksheet_name;?></a></td>
						<td><?=$checksheet_resources;?></td>
						<td><?=$user_name;?></td>
						<td><?=$checksheet_approvers;?></td>
						<td><?=$value->device_id;?></td>
                       	<td><?=$value->is_section_wise_audit == 1 ? "Yes" : "No";?></td>
                       	<td><?=$value->is_signature == 1 ? "Yes" : "No";?></td>
                       	
						<td><?=date("Y-m-d",strtotime($value->created_at));?></td>
						<td>
							<input data-switch="true" class="checksheet_status_change make-switch" rel="<?=$value->checksheet_id;?>" type="checkbox" data-on-text="Enable" data-off-text="Disable" <?php if(isset($value->checksheet_status) && $value->checksheet_status == 0){ ?> checked="checked"  <?php } ?> data-on-color="brand" >
						</td>
						<?php if($user_role > 4) { ?> 
							<td>
								<a href="<?=site_url();?>admin/checksheet/mobilepreview/<?=$value->checksheet_id;?>" class="btn btn-primary">Mobile Preview</a>
							</td>
						<?php } ?>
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
	        "drawCallback": function( settings ) {
		        $(".checksheet_status_change").bootstrapSwitch();
		    },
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
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>

<script src="<?=site_url();?>assets/js/serverJS/select2AjaxCall_checksheet.js?<?=time();?>" type="text/javascript"></script>

<script type="text/javascript">
	var resource_label = "<?=$dylabels->resource_label;?>";
    $('#selected_user_id').select2({
		placeholder:"Select User"
    });
    $('#checksheet_approvers').select2({
		placeholder:"Select Approver"
    });
    $('#location_id').select2({
		placeholder:"Select "+resource_label
    });
    $('#sample_1').on('switchChange.bootstrapSwitch', '.checksheet_status_change', function(e, state) {
        var status = e.target.checked;
        var checksheet_id = $(this).attr("rel");
        status = status == true ? 'Enable' : 'Disable';
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        $.ajax({
            type: 'POST',
            url: site_url+'admin/audit/ChecksheetController/checksheetStatus',
            data:{status:status,id:checksheet_id,csrf_token:csrf_token},   
            success:function(data){
                location.reload();
            }
        });
    }); 
</script>