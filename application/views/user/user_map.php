<?php
	$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
?>
<style type="text/css">
	.select2-dropdown{
		z-index: 1050 !important;
	}
	.select2-container{
		text-align: left;
	}
	.select2-search__field{
		width: 100% !important;
	}
	.form-check-input{
		margin-top: 6px;
		margin-left: 0;
	}
</style>
<form action="<?=site_url();?>admin/user/mapuser/store" method="post">

	<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
	
	<input type="hidden" name="user_id" value="<?=$user_id;?>">
	<div class="row col-md-12">
		
		<p class="mb-3 pl-0">Name:&nbsp;<?=$user_data->firstname." ".$user_data->lastname;?></p>
			
		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					User Role<span id="alert">*</span>
				</label>
				<select class="form-control m-select2" id="user_role_id" name="user_role">
					<option value="3" <?=$user_data->user_role == "3" ? 'selected' : '';?>>User</option>
					<option value="5" <?=$user_data->user_role == "5" ? 'selected' : '';?>>Normal Admin</option>

					<?php if($user_role == 2):?>
						<option value="7" <?=$user_data->user_role == "7" ? 'selected' : '';?>>IT Admin</option>
					<?php endif;?>

				</select>
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					User Type<span id="alert">*</span>
				</label>
				<select class="form-control m-select2" id="user_type_id" name="user_type">
					<option value="Normal" <?=$user_data->user_type == "Normal" ? 'selected' : '';?>>Normal</option>
					<option value="Approver" <?=$user_data->user_type == "Approver" ? 'selected' : '';?>>Approver</option>
				</select>
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					Mobile Number<span id="alert">*</span>
				</label>
				<input type="text" class="form-control" name="mobile_number" value="<?=!empty($user_data->mobile_number) ? $user_data->mobile_number : '';?>" placeholder="Mobile Number" required>
			</div>
		</div>

		<!-- <div class="col-md-12">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					Site<span id="alert">*</span>
				</label>
				<select class="form-control m-select2" id="siteList_user" name="site_id">
					<option value="">---Select Site---</option>
					<?php foreach ($site_list as $key => $value) { ?>
					<option value="<?=$value->site_id;?>"  <?=isset($user_data) && $user_data->site_id == $value->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
					<?php
					}
					?>
				</select>
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					Plant<span id="alert">*</span>
				</label>
				<select class="form-control m-select2" id="plantList_user" name="plant_id">
					<option value="">---Select Plant---</option>
				</select>
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group m-form__group row">
				<label for="example-text-input" class="form-label">
					Area<span id="alert">*</span>
				</label>
				<select class="form-control m-select2" id="departmentListSelect2" name="department_id[]">
					<option value="">---Select Area---</option>
				</select>
			</div>
		</div> -->

		<div class="col-md-12 moduleAssignView">
			<div class="form-group m-form__group row">
				<label class="form-label">Modules</label>
				<select class="form-control m-select2" placeholder="Modules" id="user_modules" name="user_modules[]" multiple>
					<?php foreach ($module_list as $key => $value) { 
						$selected_modules = isset($user_data) && $user_data->user_modules ? explode(',',$user_data->user_modules) : array();
					?>
					<option value="<?=$value->module_id;?>" data-id="<?=$value->module_type;?>" <?=in_array($value->module_id, $selected_modules) ? "selected" : "";?>><?=$value->module_name;?></option>
					<?php
					}
					?>
				</select>
			</div>
			<div class="form-group m-form__group row">
				<label class="form-label">Resources</label>
				<select class="form-control m-select2" placeholder="Resources" id="user_resources" name="user_resources[]" multiple>
					<?php foreach ($location_list as $key => $value) { 
						$selected_resources = isset($user_data) && $user_data->user_resources ? explode(',',$user_data->user_resources) : array();
					?>
					<option value="<?=$value->location_id;?>" <?=in_array($value->location_id, $selected_resources) ? "selected" : "";?>><?=$value->location_name;?></option>
					<?php
					}
					?>
				</select>
			</div>
		</div>
		<div class="col-md-12 aggrigrationmodule" style="display: <?=$user_data->user_role == "5" ? 'block' : 'none';?>;" >
			<div class="form-group m-form__group row">
				<!-- <label class="form-label">Enable Aggregate Dashboard</label> -->
				<div class="form-check">
				  	<input class="form-check-input" name="user_aggregator_status" type="checkbox" value="1" id="flexCheckDefault" <?=($user_data->user_aggregator_status == '1' ? 'checked' : '');?> >
				  	<label class="form-check-label" for="flexCheckDefault">Enable Aggregate Dashboard</label>
				</div>
			</div>
		</div>

		<div class="m-portlet__foot m-portlet__foot--fit">
			<div class="m-form__actions">
				<div class="row">
					<div class="col-10">
						<button type="Submit" class="btn btn-success">
							Submit
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>

<!-- <script type="text/javascript">
	var plant_id = "<?=$user_data->plant_id;?>";
	var department_id_select2 = "<?=$user_data->department_id;?>";
</script> -->

<script src="<?=site_url();?>assets/js/serverJS/select2AjaxCall_user.js?<?=time();?>" type="text/javascript"></script>
<script type="text/javascript">
	/*$('#siteList_user').select2({
		placeholder:"Select Site"
    });  
    $('#plantList_user').select2({
		placeholder:"Select Plant"
    });
    $('#departmentListSelect2').select2({
		placeholder:"Select Department"
    });*/
    $('#user_modules').select2({
		placeholder:"Select Modules"
    });
    $('#user_resources').select2({
		placeholder:"Select Resource"
    });
    $('#user_role_id').select2({
    });
    $("#user_type_id").select2();
</script>

<script type="text/javascript">
	$("#user_role_id").on("change",function(e){
		var role = $(this).val();
		$(".aggrigrationmodule").hide();
		$(".moduleAssignView").show();
		if(role && role == 7){
			$(".moduleAssignView").hide();
		}
		if(role && role == 5){
			$(".aggrigrationmodule").show();
		}
	}).trigger("change");
</script>
<script type="text/javascript">
	$("#user_modules").on("change", function(){
		$("#user_resources").find('option').remove();
		var selected = $(this).find('option:selected', this);
	    var module_ids = [];

	    selected.each(function() {
	    	var module_type = $(this).data('id');
	    	if(module_type == 'audit'){
	    		module_ids.push($(this).val());
	    	}
	    });
	    if(module_ids.length > 0){
	    	$.ajax({
	            url : site_url+"admin/module/ModuleController/getResourceList",
	            type : 'GET',
	            data : {module_ids:module_ids},
	            cache: false,
	            timeout: 20000,
	            success : function(data) { 
	                // $(fvf_main_field_id).find('option').remove();
	                // $(fvf_main_field_id).append($("<option></option>").attr("value",'').text("---Select Question---"));              
	                if(data && data !='' && data !='false'){
	                    var data = JSON.parse(data);
	                    // console.log(data);
	                    $.each(data, function(key, value) {   
	                        $("#user_resources").append($("<option></option>").attr("value",value.location_id).text(value.location_name)); 
	                    });
	                }
	            },
	            error : function(request,error)
	            {
	                $("#loading_ajax").hide();
	                return;
	            }
	        });
	        return false;
	    }
	});
</script>