<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<style type="text/css">
	.action-switch {
		float: right;
		margin-top: -50px;
	}
</style>
<!-- END: Left Aside -->
<!-- BEGIN: Subheader -->
<!-- <div class="m-subheader ">
	<div class="d-flex align-items-center">
		<div class="mr-auto">
			<h3 class="m-subheader__title m-subheader__title--separator">
				Dashboard
			</h3>
		</div>
	</div>
</div> -->
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div style="display: block;text-align: right;">
				<!-- <a href="<?= site_url(); ?>admin/user/csv_upload" class="btn btn-primary" style="margin-bottom: 10px;text-align: right;">User Bulk Upload</a> -->
			</div>
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								Bulk User Upload
							</h3>
						</div>
						<div class="action-switch">
							<a href="<?= site_url(); ?>admin/digital-twin-new/users" class="btn btn-secondary">Back</a>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<!--begin::Form-->
				<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url(); ?>admin/user/insert/csv" id="userInsert" novalidate enctype="multipart/form-data">

					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

					<div class="m-portlet__body">

						<div class="row col-md-12">
							<div class="col-md-4">
								<div class="form-group">
									<label>Name</label>
									<input type="file" name="user_csv" class="form-control" required="" value="" accept=".csv" />

									<a href="<?= site_url(); ?>sample_csv/user_add_csv_techfiles.csv" download>Download sample file</a>

								</div>
							</div>

							<div class="col-md-6" style="margin-top: 0.4rem;">
								<div class="form-group">
									<label>Modules</label><small> (New modules will be added to the user's existing modules.)</small>
									<select class="form-control m-select2" placeholder="Modules" id="assign_modules" name="assign_modules[]" style="width:100%;" multiple>
										<?php foreach ($module_list as $key => $value) {

										?>
											<option value="<?= $value->module_id; ?>" data-id="<?= $value->module_type; ?>"><?= $value->module_name; ?></option>
										<?php
										}
										?>
									</select>

								</div>
							</div>


							<div class="col-md-2" style="margin-top: 2.3rem;">
								<div class="form-group">
									<button type="Submit" class="btn btn-success">Upload</button>
								</div>
							</div>
						</div>

						<?php /*?>
					<div class="m-portlet__body">
						<div class="row col-md-12" style="margin-top: 20px;">
							<?php if($user_role == 2 || $user_role == 1) { ?>
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Site <span id="alert">*</span>
									</label>
									<select class="form-control m-select2" id="siteList_user" name="site_id" required>
										<option value="">---Select Site---</option>
										<?php
										$site_list = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$company_id);
										foreach ($site_list as $key => $value) {
										?>
										
										<option value="<?=$value->site_id;?>"  <?=isset($edit_data) && $edit_data->site_id == $value->site_id ? 'selected' : '';?>><?=$value->site_name;?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							<?php }else{ ?>
								<input type="hidden" name="site_id" value="<?=$SITE_ID;?>">
							<?php } ?>

							<?php if($user_role == 2 || $user_role == 1 || $user_role == 4) { ?>
							<div class="col-md-6">
								<div class="form-group m-form__group row" id="plantListDiv">
									<label for="example-text-input" class="form-label">
										Plant <span id="alert">*</span>
									</label>
									<select class="form-control m-select2" id="plantList_user" name="plant_id" required>
										
									</select>
								</div>
							</div>
							<?php }else{ ?>
								<input type="hidden" name="plant_id" value="<?=$PLANT_ID;?>">
							<?php } ?>

						</div>

						<div class="row col-md-12" id="DepartmentLocationDiv" style="margin-top: 20px;">
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										<?=$dylabels->area_label;?> <span id="alert">*</span>
									</label>
									<select class="form-control m-select2" id="departmentListSelect2" name="department_id[]" multiple required>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										<?=$dylabels->resource_label;?> <span id="alert">*</span>
									</label>
									<select class="form-control m-select2" id="locationListSelect2" name="location_id[]" multiple required>
									</select>
								</div>
							</div>
							<div class="col-md-6 mt-3">
								<div class="form-group m-form__group row">
									<label class="form-label">Sub Resource</label>
									<select class="form-control m-select2" id="subResourceList" name="subresource_id[]" multiple>
										<option value="">---Select Sub Resource---</option>
										<?php
										if(isset($user_id) && $edit_data->subresource_list){
											foreach ($edit_data->subresource_list as $key => $value) {
												if(in_array($value->subresource_id, explode(',',$edit_data->subresource_id) )) {
													$selected = "selected";
												}else{
													$selected = "";
												}
										?>
												<option value="<?=$value->subresource_id;?>" <?=$selected;?>><?=$value->subresource_name;?></option>
										<?php
											}
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-md-6 mt-3">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Shift <span id="alert">*</span>
									</label>
									<select class="form-control" id="asset_shift_id" name="user_shift" required>
										<option value="no_shift" <?= (isset($user_id) && $edit_data->user_shift == 'no_shift') ? 'selected' : ''?>>No Shift</option>
			                            <option value="shift1" <?= (isset($user_id) && ($edit_data->user_shift == 'shift1' || $edit_data->user_shift == 'Shift1')) ? 'selected' : ''?>>Shift 1</option>
			                            <option value="shift2" <?= (isset($user_id) && ($edit_data->user_shift == 'shift2' || $edit_data->user_shift == 'Shift2')) ? 'selected' : ''?>>Shift 2</option>
			                            <option value="shift3" <?= (isset($user_id) && ($edit_data->user_shift == 'shift3' || $edit_data->user_shift == 'Shift3')) ? 'selected' : ''?>>Shift 3</option>
			                            <option value="general_shift" <?= (isset($user_id) && $edit_data->user_shift == 'general_shift') ? 'selected' : ''?>>General Shift</option>
			                        </select>	
			                    </div>
							</div>
						</div>
						<div class="row col-md-12" id="ModuleDiv" style="margin-top: 20px;" >
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Module Groups
									</label>
									<select class="form-control m-select2" id="module_groups" name="module_group_id[]" multiple="">
										<option value="">Select Group</option>
										<?php foreach ($module_groups as $key => $value) { 
											$selected_groups = isset($edit_data) && $edit_data->module_group_id ? explode(',',$edit_data->module_group_id) : array();
										?>
										<option value="<?=$value->module_group_id;?>" <?=in_array($value->module_group_id, $selected_groups) ? "selected" : "";?>><?=$value->module_group_name;?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Modules
									</label>
									<select class="form-control m-select2" id="user_modules" name="user_modules[]" multiple>
									</select>
								</div>
							</div>
						</div>
						<div class="row col-md-12" style="margin-top: 20px;">
							<div class="col-md-6">
								<div class="form-group m-form__group row">
									<label for="example-text-input" class="form-label">
										Department
									</label>
									<select class="form-control m-select2" id="companyDepartmentList" name="company_department_id">
										<option></option>
									<?php
										if(isset($company_department_list) && $company_department_list !=''){
											foreach ($company_department_list as $dkey => $dvalue) {?>
												<option value="<?=$dvalue->department_id?>" <?=isset($edit_data) && $dvalue->department_id == $edit_data->company_department_id ? 'selected' : '';?>><?=$dvalue->department_name?></option>
												<?php
											}
										}
									?>
									</select>
								</div>
							</div>
						</div>
						<div class="row col-md-12" style="margin-top: 20px;">
                            <div class="col-md-6">
							   <div class="form-group m-form__group row">
        	                      <label class="form-label" style="text-align: left; width: calc(90vw);">
								  File <span id="alert">*</span>
							      </label>
                                  <input class="form-control m-input" type="file" value="" name="user_csv" placeholder="Upload Question" required="" accept=".csv">
                               </div>
							</div>
						</div>
					</div>
					<?php */ ?>

						<!-- <div class="m-portlet__body">
						<div class="row col-md-12" style="margin-top: 20px;">
                            <div class="col-md-6">
							   <div class="form-group m-form__group row">
        	                      <label class="form-label" style="text-align: left; width: calc(90vw);">
								  File <span id="alert">*</span>
							      </label>
                                  <input class="form-control m-input" type="file" value="" name="user_csv" placeholder="Upload User CSV file" required="">
                               </div>
							</div>
						</div>
					</div>
					<div class="m-portlet__foot m-portlet__foot--fit">
						<div class="m-form__actions">
							<div class="row">
								<div class="col-2"></div>
								<div class="col-10">
									<button type="Submit" class="btn btn-success">
										Submit
									</button>
									<a href="<?= site_url(); ?>sample_csv/user_add_csv_techfiles.csv" class="btn btn-secondary" download>
                                    Sample CSV
                                </a>

								</div>
							</div>
						</div>
					</div> -->
					</div>
				</form>
			</div>
		</div>
	</div>
</div>


<?php if (isset($edit_data) && $edit_data != '') { ?>
	<script type="text/javascript">
		var site_id = "<?= $edit_data->site_id; ?>";
		var plant_id = "<?= $edit_data->plant_id; ?>";
		var department_id_select2 = "<?= $edit_data->department_id; ?>";
		var location_id_select2 = "<?= $edit_data->location_id; ?>";
		var module_group_id = "<?= $edit_data->module_group_id; ?>";
	</script>
<?php } ?>

<?php $this->load->view("layout/footer"); ?>
<?php //this->load->view("layout/kendoui/KendoDatatableJsCss");
?>
<?php //$this->load->view("layout/kendoui/KendoDatatableIntialize");
?>


<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>

<script src="<?= site_url(); ?>assets/js/serverJS/select2AjaxCall_user.js?<?= time(); ?>" type="text/javascript"></script>


<script type="text/javascript">
	var area_label = "<?= $dylabels->area_label; ?>";
	var resource_label = "<?= $dylabels->resource_label; ?>";

	$('#assign_modules').select2({
		placeholder: "Select Modules"
	});

	$('#userroleList').select2({
		placeholder: "Select User Role"
	});
	$('#departmentListSelect2').select2({
		placeholder: "Select " + area_label
	});
	$('#locationListSelect2').select2({
		placeholder: "Select " + resource_label
	});
	$('#siteList_user').select2({
		placeholder: "Select Site"
	});
	$('#plantList_user').select2({
		placeholder: "Select Plant"
	});
	$('#userTypeList').select2({
		placeholder: "Select User Type"
	});
	$('#module_groups').select2({
		placeholder: "Select Module Groups"
	});
	$('#user_modules').select2({
		placeholder: "Select Modules"
	});
	$('#subResourceList').select2({
		placeholder: "Select Sub Resource"
	});
	$('#companyDepartmentList').select2({
		placeholder: "Select Department"
	});
</script>

<script type="text/javascript">
	$('#userroleList').on('change', function() {
		var user_role = $(this).val();
		if (user_role == 4) {
			$("#plantListDiv").css("display", "none");
		} else {
			$("#plantListDiv").css("display", "block");
		}

		if (user_role == 3 || user_role == 5 || user_role == 6) {
			$("#DepartmentLocationDiv").css("display", "inline-flex");
		} else {
			$("#DepartmentLocationDiv").css("display", "none");
		}

		if (user_role == 3) {
			var optionExists = ($('#userTypeList option[value="Operator"]').length > 0);
			if (!optionExists) {
				var o = new Option("Operator", "Operator");
				$(o).html("Operator");
				$("#userTypeList").append(o);
			}
		} else {
			$("#userTypeList option[value='Operator']").remove();
		}

	}).trigger('change');

	$('#module_groups').on('select2:select', function(e) {
		var module_group_id = e.params.data.id;
		if (module_group_id && module_group_id != '') {
			getModuleFromGroupFilter(module_group_id, "add"); /* ex : 2,4,5 */
		}
	});
	$('#module_groups').on('select2:unselect', function(e) {
		var module_group_id = e.params.data.id; //currently removed value
		if (module_group_id && module_group_id != '') {
			getModuleFromGroupFilter(module_group_id, "remove");
		}
	});

	if (typeof module_group_id != 'undefined') {
		var module_group_ids = module_group_id.split(",");
		getModuleFromGroupFilter(module_group_ids, "add")
	}

	function getModuleFromGroupFilter(module_group_id, calltype) {
		$.ajax({
			url: site_url + "admin/user/UserController/moduleListGroupIdFilter",
			type: 'GET',
			data: {
				module_group_id: module_group_id
			},
			cache: false,
			timeout: 20000,
			success: function(data) {
				var $select_line = $('#user_modules');
				var options = $select_line.data('select2').options.options;
				if (data && data != '' && data != 'false') {
					var data = JSON.parse(data);
					if (calltype == "remove") {
						$.each(data, function(key, value) {
							$("#user_modules option[value=\"" + value.module_id + "\"]").remove();
						});
					} else {
						$.each(data, function(key, value) {
							var selected = "";
							var edit_modules = "<?= $edit_data->user_modules; ?>";
							if (typeof edit_modules != 'undefined') {
								var edit_modules = edit_modules.split(",");
								if (edit_modules.indexOf(value.module_id) !== -1) {
									var selected = "selected";
								}
							}
							$select_line.append($("<option " + selected + "></option>").attr("value", value.module_id).text(value.module_name));
						});
					}
				}
			},
			error: function(request, error) {
				$("#loading_ajax").hide();
				return;
			}
		});

		return false;
	}
</script>

<?php if ($user_role == 4) { ?>
	<script type="text/javascript">
		var site_id = "<?= $SITE_ID; ?>";
		getPlantList_user(site_id);
	</script>
<?php } ?>

<!-- Sub Resource -->
<script type="text/javascript">
	$('#locationListSelect2').on('select2:select', function(e) {
		var location_id = $(this).val();
		getApproverListLocationWise(location_id); /* ex : 2,4,5 */
	});
	$('#locationListSelect2').on('select2:unselect', function(e) {
		var location_id = $(this).val();
		getApproverListLocationWise(location_id);
	});
	$('#departmentListSelect2').on('select2:unselect', function(e) {
		var location_id = $("#locationListSelect2").val();
		getApproverListLocationWise(location_id);
	});

	function getApproverListLocationWise(location_id) {
		var department_id = $("#departmentListSelect2").val();

		$.ajax({
			url: site_url + "admin/audit/ChecksheetController/ApproverListLocationWise",
			type: 'GET',
			data: {
				location_id: location_id,
				department_id: department_id
			},
			timeout: 10000,
			dataType: "json",
			success: function(data) {
				var $select_line = $('#subResourceList');
				var options = $select_line.data('select2').options.options;
				$select_line.empty();
				$.each(data.subresource_list, function(key, value) {
					$select_line.append("<option value=\"" + value.subresource_id + "\">" + value.subresource_name + "</option>");
				});
			},
			error: function(request, error) {
				alert("Request: " + JSON.stringify(request));
			}
		});
	}
</script>