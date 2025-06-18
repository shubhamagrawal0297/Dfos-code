<?php
	$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<style type="text/css">
	.select2-dropdown{
		z-index: 1050 !important;
	}
	.modal-dialog{
		max-width: 700px;
	}
	.select2-search__field {
		width: 100% !important;
	}
</style>
<div id="validationMessageContainer" class="col-md-12"></div>
<?php /*
<form action="<?=site_url();?>admin/user/mapuser/store" id="submit_map" method="post" novalidate>
	
	<input type="hidden" name="csrf_token" id="csrf_token_id" value="<?=$this->security->get_csrf_hash();?>" />
	<input type="hidden" name="user_id" value="<?=$user_data->user_id;?>">

	<p class="mb-3 pl-0 col-md-12">Name:&nbsp;<?=$user_data->name?></p>
	<div class="row col-md-12">
		<div class="col-md-4">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					User Role<span id="alert">*</span>
				</label>
				<select class="form-control m-select2" id="user_role_id" name="user_role" style="width:100%;" <?= ($user_role == 5) ? 'disabled' : '' ?>> <!-- @maulik@03102024 - disabled user role selection for normal admin -->>
					<option value="3" <?=$user_data->user_role == "3" ? 'selected' : '';?>>User</option>
					<option value="5" <?=$user_data->user_role == "5" ? 'selected' : '';?>>Normal Admin</option>
					<!-- @maulik@09102024 - ## add machine managar role to be visible in IT admin also -->
					<option value="8" <?=$user_data->user_role == "8" ? 'selected' : '';?>>Machine Manager</option>
					<?php if($user_role == 2):?>
						<option value="7" <?=$user_data->user_role == "7" ? 'selected' : '';?>>IT Admin</option>
					<?php endif;?>
				</select>
				<!-- @maulik@29102024 - ## add default role when role slection is disabled for normal admin -->
				<?php if($user_role == 5):?>
					<input type="hidden" id="hidden_user_role" name="user_role" value="<?= $user_data->user_role?>">
				<?php endif;?>	
				<!-- end -->
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					User Type<span id="alert">*</span>
				</label>
				<select class="form-control m-select2" id="user_type_id" name="user_type" style="width:100%;">
					<option value="Normal" <?=$user_data->user_type == "Normal" ? 'selected' : '';?>>Normal</option>
					<option value="Approver" <?=$user_data->user_type == "Approver" ? 'selected' : '';?>>Approver</option>
				</select>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					Mobile Number<!-- <span id="alert">*</span> -->
				</label>
				<input id="mobile_number" type="number" class="form-control m-input" name="mobile_number" value="<?=!empty($user_data->mobile_number) ? $user_data->mobile_number : '';?>" placeholder="Mobile Number" style="width:100%;" oninput="validateMobileNumber()">
				<span><strong>Note : </strong>Please do not enter prefix country code.</span>
				<div id="mobileNumberError" class="error"></div>
			</div>
		</div>
		<!-- @Nilesh@27012025##-manpower user checked added -->
		<div class="col-md-4" id="manpowerDiv">
			<div class="form-group m-form__group row">
				<label><input type="checkbox" id="is_man_power_planning" name="is_man_power_planning" value="1" <?=!empty($user_data) && $user_data->is_man_power_planning == 1 ? "checked" : '';?> > Manpower Planning</label>
			</div>
		</div>
		<!-- end -->
		<!-- // @maulik@29-08-2024 ##Userpersona -->
		<div class="col-md-12 userGroupDiv">
			<div class="form-group m-form__group row">
				<label class="form-label">User group (User Persona Group)</label>
				<select class="form-control m-select2" placeholder="Modules" id="user_group" name="user_group" style="width:100%;">
					<option value=""></option>
					<option value="0">NA</option>
					<?php foreach ($user_group as $key => $value) { 
						$selected_group = isset($user_data->group_id) && ($user_data->group_id == $value->id) ? 'selected' : '';
					?>
					<option value="<?=$value->id;?>" <?= $selected_group ?>><?=$value->name;?></option>
					<?php
					}
					?>
				</select>
			</div>
		</div>
		<!-- end@maulik -->
		<div class="col-md-12 moduleAssignView">
			<div class="form-group m-form__group row">
				<label class="form-label">User Modules Mapping</label>
				<select class="form-control m-select2" placeholder="Modules" id="user_modules" name="user_modules[]" style="width:100%;" multiple>
					<?php 
						$selected_modules = isset($user_data) && $user_data->user_modules ? explode(',', $user_data->user_modules) : array();
						foreach ($module_list as $key => $value) { 
					?>
					<option value="<?=$value->module_id;?>" data-id="<?=$value->module_type;?>" <?=in_array($value->module_id, $selected_modules) ? "selected" : "";?>><?=$value->module_name;?></option>
					<?php
						}
					?>
				</select>
				<label><input type="checkbox" id="checkAllModules" name="checkAllModules"> Select All</label>
			</div>
		</div>

		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label class="form-label">Resources</label>
				<select class="form-control m-select2" placeholder="Resources" id="user_resources" name="user_resources[]" style="width:100%;" multiple>
					<?php foreach ($resource_list as $key => $value) { 
						$selected_resources = isset($user_data) && $user_data->user_resources ? explode(',',$user_data->user_resources) : array();
					?>
					<option value="<?=$value->resource_id;?>" <?=in_array($value->resource_id, $selected_resources) ? "selected" : "";?>><?=$value->resource_name;?></option>
					<?php
					}
					?>
				</select>
				<label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label>
			</div>
		</div>
		
		<!-- @kiran@17062024#userAdminModule -->
		<div class="col-md-12 moduleAdminDiv">
			<div class="form-group m-form__group row">
				<label class="form-label">Modules For Admin Purpose</label>
				<select class="form-control m-select2" placeholder="Modules" id="user_admin_modules" name="user_admin_modules[]" style="width:100%;" multiple>
					<?php foreach ($module_list as $key => $value):
						//if($value->module_type !='form_via_form')continue;//@kiran@23092024- line commented
						$selected_admin_modules = isset($user_data) && $user_data->user_admin_modules ? explode(',',$user_data->user_admin_modules) : array();
					?>
						<option value="<?=$value->module_id;?>" data-id="<?=$value->module_type;?>" <?=in_array($value->module_id, $selected_admin_modules) ? "selected" : "";?>><?=$value->module_name;?></option>
					<?php endforeach;?>
				</select>
				<!-- @kiran@07042025 - 380511 - Select All Option for Modules For Admin Purpose -->
				<label class="mt-2"><input type="checkbox" class="checkbox" id="checkAllAdminModules" name="checkAllAdminModules"> Select All</label>
				<!-- end -->
				 <!-- @kiran@05052025 - Improvement - Add option to select NA in admin for module purpose -->
				<label class="mt-2 ml-2"><input type="checkbox" class="checkbox" id="moduleMarkNA" name="module_marked_na" value="1" <?=$user_data->user_admin_modules == '00000' ? 'checked' : '';?>> Marked as NA</label>
				<!-- end -->
			</div>
		</div>
		
		<div class="col-md-12 aggrigrationmodule" style="display: <?=$user_data->user_role == "5" ? 'block' : 'none';?>;" >
			<div class="form-group m-form__group row col-md-12">
				<div class="">
				  	<input class="form-check-input checkbox" style="margin-left: -1.25rem !important;" name="user_aggregator_status" type="checkbox" value="1" id="flexCheckDefault" <?=($user_data->user_aggregator_status == '1' ? 'checked' : '');?> >
				  	<label class="form-check-label" for="flexCheckDefault">Enable Aggregate Dashboard</label>
				</div>
			</div>
		</div>

		<div class="col-md-12 m-portlet__foot m-portlet__foot--fit">
			<div class="m-form__actions row">
				<div class="row">
					<div class="col-10">
						<button type="Submit"  class="btn btn-success">
							Submit
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>
*/?>

<form method="post" action="<?=site_url();?>admin/user/mapuser/store" id="submit_map" novalidate>
	<input type="hidden" name="csrf_token" id="csrf_token_id" value="<?=$this->security->get_csrf_hash();?>" />
	<input type="hidden" name="user_id" value="<?=$user_data->user_id;?>">

    <div class="m-portlet__body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">
                        User Name 
                    </label>
                    <!-- add onkeypress #vipin@10Apr2023 -->
                    <input class="form-control m-input" type="text" id="firstName" value="<?= $user_data->firstname ?? ''; ?>" title="First Name" disabled>
                </div>
            </div>
        </div>
        <div class="row">
			<div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">User Role <span id="alert">*</span></label>
                    <select class="form-control m-select2" id="user_role_id" name="user_role" style="width:100%;" <?= ($user_role == 5) ? 'disabled' : '' ?>> <!-- @maulik@03102024 - disabled user role selection for normal admin -->>
						<option value="3" <?=$user_data->user_role == "3" ? 'selected' : '';?>>User</option>
						<option value="5" <?=$user_data->user_role == "5" ? 'selected' : '';?>>Normal Admin</option>
						<!-- @maulik@09102024 - ## add machine managar role to be visible in IT admin also -->
						<option value="8" <?=$user_data->user_role == "8" ? 'selected' : '';?>>Machine Manager</option>
						<?php if($user_role == 2):?>
							<option value="7" <?=$user_data->user_role == "7" ? 'selected' : '';?>>IT Admin</option>
						<?php endif;?>
					</select>
					<!-- @maulik@29102024 - ## add default role when role slection is disabled for normal admin -->
					<?php if($user_role == 5):?>
						<input type="hidden" id="hidden_user_role" name="user_role" value="<?= $user_data->user_role?>">
					<?php endif;?>	
					<!-- end -->
                </div>
                <!-- End add onkeypress #vipin@10Apr2023 -->
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">User Type <span id="alert">*</span></label>
                    <select class="form-control m-select2" id="user_type_id" name="user_type" style="width:100%;">
						<option value="Normal" <?=$user_data->user_type == "Normal" ? 'selected' : '';?>>Normal</option>
						<option value="Approver" <?=$user_data->user_type == "Approver" ? 'selected' : '';?>>Approver</option>
					</select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 moduleAssignView">
                <div class="form-group">
                    <label class="form-label">User Modules Mapping</label>
                    <select class="form-control m-select2" placeholder="Modules" id="user_modules" name="user_modules[]" style="width:100%;" multiple>
						<?php 
							$selected_modules = isset($user_data) && $user_data->user_modules ? explode(',', $user_data->user_modules) : array();
							foreach ($module_list as $key => $value) { 
						?>
						<option value="<?=$value->module_id;?>" data-id="<?=$value->module_type;?>" <?=in_array($value->module_id, $selected_modules) ? "selected" : "";?>><?=$value->module_name;?></option>
						<?php
							}
						?>
					</select>
					<div class="m-checkbox-inline mt-1">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" id="checkAllModules" name="checkAllModules">Select All
							<span></span>
						</label>
					</div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Mobile Number</label> 
                    <input id="mobile_number" type="number" class="form-control m-input" name="mobile_number" value="<?=!empty($user_data->mobile_number) ? $user_data->mobile_number : '';?>" placeholder="Mobile Number" style="width:100%;" oninput="validateMobileNumber()">
					<span><strong>Note : </strong>Please do not enter prefix country code.</span>
					<div id="mobileNumberError" class="error"></div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Resources</label>
                    <select class="form-control m-select2" id="user_resources" name="user_resources[]" style="width:100%;" multiple>
						<?php foreach ($resource_list as $key => $value) { 
							$selected_resources = isset($user_data) && $user_data->user_resources ? explode(',',$user_data->user_resources) : array();
						?>
						<option value="<?=$value->resource_id;?>" <?=in_array($value->resource_id, $selected_resources) ? "selected" : "";?>><?=$value->resource_name;?></option>
						<?php
						}
						?>
					</select>
					<div class="m-checkbox-inline mt-1">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" id="checkAll" name="checkAll">Select All
							<span></span>
						</label>
					</div>
                </div>
            </div>

            <div class="col-md-6" id="manpowerDiv">
                <div class="form-group">
					<div class="m-checkbox-inline">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" id="is_man_power_planning" value="1" name="is_man_power_planning" <?=!empty($user_data) && $user_data->is_man_power_planning == 1 ? "checked" : '';?> >Manpower Planning
							<span></span>
						</label>
					</div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 userGroupDiv">
                <div class="form-group">
                    <label class="form-label">User group (User Persona Group) </label>
                    <select class="form-control m-select2" placeholder="Modules" id="user_group" name="user_group" style="width:100%;">
						<option value=""></option>
						<option value="0">NA</option>
						<?php foreach ($user_group as $key => $value) { 
							$selected_group = isset($user_data->group_id) && ($user_data->group_id == $value->id) ? 'selected' : '';
						?>
						<option value="<?=$value->id;?>" <?= $selected_group ?>><?=$value->name;?></option>
						<?php
						}
						?>
					</select>
                </div>
            </div>
            <div class="col-md-6 moduleAdminDiv">
                <div class="form-group">
                    <label class="form-label">Modules For Admin Purpose </label>
                    <select class="form-control m-select2" placeholder="Modules" id="user_admin_modules" name="user_admin_modules[]" style="width:100%;" multiple>
						<?php foreach ($module_list as $key => $value):
							//if($value->module_type !='form_via_form')continue;//@kiran@23092024- line commented
							$selected_admin_modules = isset($user_data) && $user_data->user_admin_modules ? explode(',',$user_data->user_admin_modules) : array();
						?>
							<option value="<?=$value->module_id;?>" data-id="<?=$value->module_type;?>" <?=in_array($value->module_id, $selected_admin_modules) ? "selected" : "";?>><?=$value->module_name;?></option>
						<?php endforeach;?>
					</select>
					<!-- @kiran@07042025 - 380511 - Select All Option for Modules For Admin Purpose -->
					<div class="m-checkbox-inline mt-1">
						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" id="checkAllAdminModules" name="checkAllAdminModules">Select All
							<span></span>
						</label>

						<label class="m-checkbox m-checkbox--brand">
							<input type="checkbox" id="moduleMarkNA" name="module_marked_na" value="1" <?=$user_data->user_admin_modules == '00000' ? 'checked' : '';?>>Marked as NA
							<span></span>
						</label>
					</div>
					<!-- end -->
					<!-- @kiran@05052025 - Improvement - Add option to select NA in admin for module purpose -->
					
					<!-- end -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 aggrigrationmodule" style="display: <?=$user_data->user_role == "5" ? 'block' : 'none';?>;" >
                <div class="form-group">
                    <input class="form-check-input checkbox" style="margin-left: -1.25rem !important;" name="user_aggregator_status" type="checkbox" value="1" id="flexCheckDefault" <?=($user_data->user_aggregator_status == '1' ? 'checked' : '');?> >
				  	<label class="form-check-label" for="flexCheckDefault">Enable Aggregate Dashboard</label>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- // @maulik@01102024 - ##show selected as it is when unchecked select all checkbox -->
<?php
$preserved_modules = $user_data->user_modules; // PHP array
$selected_resources = $user_data->user_resources; // PHP array
?>
<!-- end -->
<script src="<?=site_url();?>assets/js/serverJS/select2AjaxCall_user.js?<?=time();?>" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/js/validator/validation.js?<?= time(); ?>" type="text/javascript"></script>
<script src="<?= site_url(); ?>assets/js/validator/jquery.validate.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#user_modules').select2({
		placeholder:"Select Modules"
    });
	$("#user_admin_modules").select2({
		placeholder:"Select Admin Modules"
	})
    $('#user_resources').select2({
		placeholder:"Select Resource"
    });
    $('#user_role_id').select2({
    });
    $("#user_type_id").select2();
	// // @maulik@29-08-2024 ##Userpersona
	$('#user_group').select2({
		placeholder:"Select Group",
		//dropdownParent: $('#map-usermodel'),
    });
	// end@maulik

	// @Nilesh@27012025##--show/hide manpower planning checkbox
	$('#manpowerDiv').hide();
	var userRole = "<?=!empty($user_data) && $user_data->user_role == 8 ? 'show' : 'hide';?>";
	if(userRole == 'show'){
		$('#manpowerDiv').show();
	}
	// end

</script>

<script type="text/javascript">
	$("#submit_map").submit(function(e) {
	    e.preventDefault();
        if (!$(this).valid()) {
            return;
        }
		if ($(this).valid()) {
			$.ajax({
				type: 'post',
				url: $(this).attr('action'),
				data: $(this).serialize(),
				success: function(response) {
					// Parse the JSON response
					$('#validationMessageContainer').html('');
					var jsonResponse = JSON.parse(response);
					if (jsonResponse.success) {
						$('#sample_1').DataTable().ajax.reload(null, false);
						$('#map-usermodel').modal('hide');
					}
					else {
						let errorHtml = `<p class="error">* ${jsonResponse.error}</p>`;
						$('#validationMessageContainer').html(errorHtml);
					}
				},
				error: function(jqXHR, textStatus, errorThrown) {
					console.error('Error in AJAX request:', textStatus, errorThrown);
					let errorHtml = `<p class="error">* An error occurred while processing your request.</p>`;
					$('#validationMessageContainer').html(errorHtml);
				}
			});
		}
	});
	$("#user_role_id").on("change",function(e){
		let selected_role = $(this).val();
		$('.moduleAdminDiv').hide();
		$('.userGroupDiv').hide();
		$('#manpowerDiv').hide();
		// @maulik@18072024 - Allow user role IT admin to select admin modules.
		if(selected_role == 5 || selected_role == 7){
			$('.moduleAdminDiv').show();
			$('.userGroupDiv').show();
		}

		if(selected_role == 8){
			$('#manpowerDiv').show();
		}

	}).trigger("change");

	function validateMobileNumber() {
        var mobileNumberInput = document.getElementById('mobile_number');
        var mobileNumberError = document.getElementById('mobileNumberError');

        var mobileNumber = mobileNumberInput.value.trim(); // Remove leading/trailing spaces

        // checking number length and also checking it should be numeric only
        if ((mobileNumber.length === 10 && /^\d+$/.test(mobileNumber)) || (mobileNumber.length === 0)) {
            mobileNumberError.textContent = '';
        } else {
            mobileNumberError.textContent = 'Please enter a valid 10-digit mobile number';
        }
    }
</script>
<!-- @Nilesh@10072024##check all users  -->
<script>
	// get modules wise resources list
	$(document).on('change', '#user_modules', function() {
		var modules_ids = $(this).val();
		if(modules_ids) {
			// $('#user_resources').empty(); 	// @maulik@14082024 - keep resource selected when select user modules 
			// $("#user_resources").append('<option value="">Select Resources</option>');
			$.ajax({
				type: 'GET',
				url: site_url+"admin/digital_twin_new/DigitalTwinNewUserController/getModulesWiseResources",
				data : {modules_ids:modules_ids},
				success: function (data){
					var dataObject = JSON.parse(data);
					// console.log(dataObject);
					$.each(dataObject, function(key, value) {
						$('#user_resources').append("<option value=\""+ value.location_id + "\"  >" + value.location_name+ "</option>");
					});
					// Reinitialize the select2 (if you're using it) to reflect changes
					$('#user_resources').trigger('change');
				}
			});
		}
	});

	// @maulik@23092024 - ##selectAllModule
	// @maulik@01102024 - ##show selected as it is when unchecked select all checkbox
	// Convert PHP arrays to JavaScript arrays, ensure the arrays are correctly parsed
    var initiallySelectedModules = <?php echo json_encode(!empty($preserved_modules) ? explode(',', $preserved_modules) : []); ?>;
    var initiallySelectedResources = <?php echo json_encode(!empty($selected_resources) ? explode(',', $selected_resources) : []); ?>;

    // Handle the 'Select All' for Modules
    $("#checkAllModules").click(function() {
        if ($(this).prop('checked') == true) {
            // Select all modules when "Select All" is checked
            $("#user_modules > option").prop("selected", "selected");
        } else {
            if (initiallySelectedModules.length === 0) {
                // If initiallySelectedModules is empty, unselect everything
                $("#user_modules > option").prop("selected", false);
            } else {
                // Unselect only the modules that were not initially selected when "Select All" is unchecked
                $("#user_modules > option").each(function() {
                    if (!initiallySelectedModules.includes($(this).val())) {
                        $(this).prop("selected", false);
                    }
                });
            }
        }
        $("#user_modules").trigger("change");
    });


    // Handle the 'Select All' for Resources
    $("#checkAll").click(function() {
        if ($(this).prop('checked') == true) {
            // Select all resources when "Select All" is checked
            $("#user_resources > option").prop("selected", "selected");
        } else {
            if (initiallySelectedResources.length === 0) {
                // If initiallySelectedResources is empty, unselect everything
                $("#user_resources > option").prop("selected", false);
            } else {
                // Unselect only the resources that were not initially selected when "Select All" is unchecked
                $("#user_resources > option").each(function() {
                    if (!initiallySelectedResources.includes($(this).val())) {
                        $(this).prop("selected", false);
                    }
                });
            }
        }
        $("#user_resources").trigger("change");
    });
	// end@maulik@01102024

	//@kiran@07042025 - 380511 - Select All Option for Modules For Admin Purpose
	var initiallySelectedAdminModules = <?php echo json_encode(!empty($selected_admin_modules) ? $selected_admin_modules : []); ?>;
	$("#checkAllAdminModules").click(function() {
		var $selectElement = $("#user_admin_modules");
		var isChecked = $(this).prop('checked');
		if (isChecked) {
			// Select all options when "Select All" is checked
			$selectElement.find("option").prop("selected", true);
		} else {
			if (initiallySelectedAdminModules.length === 0) {
				// If no initial selections, unselect everything
				$selectElement.find("option").prop("selected", false);
			} else {
				// Unselect only non-initially selected options
				$selectElement.find("option").each(function() {
					if (!initiallySelectedAdminModules.includes($(this).val())) {
						$(this).prop("selected", false);
					}
				});
			}
		}
		// Trigger Select2 change event to update UI
		$selectElement.trigger("change");
	});
	//end@kiran

</script>
<!-- end -->

<!-- @kiran@05052025 - Improvement - Add option to select NA in admin for module purpose -->
<script type="text/javascript">
$(document).ready(function() {
    // Single change handler for user_admin_modules
    $("#user_admin_modules").change(function(e) {
        if ($(this).val() && $(this).val().length > 0) {
            $("#moduleMarkNA").prop('checked', false);
        }
    });

    // When "Select All" is checked, uncheck "Mark as NA"
    $("#checkAllAdminModules").change(function(e) {
        if ($(this).prop('checked')) {
            $("#moduleMarkNA").prop('checked', false);
        }
    });

    // When "Mark as NA" is checked
    $("#moduleMarkNA").change(function(e) {
        if ($(this).prop('checked')) {
            $("#user_admin_modules").val(null).trigger('change');
            $("#checkAllAdminModules").prop('checked', false);
        }
    });
});
</script>
<!-- end@kiran@05052025 - Improvement - Add option to select NA in admin for module purpose -->