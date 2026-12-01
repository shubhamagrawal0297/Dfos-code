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
	.csv-help {
		margin: 0 0 16px;
		font-size: 14px;
		line-height: 1.5;
		color: #3f4254;
	}
	@media (max-width: 767px) {
		.csv-help {
			font-size: 13px;
			line-height: 1.45;
		}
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
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
	<?php $this->load->view("layout/flash_messages"); ?>

	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Bulk User Upload</h3>
                </div>
                <!-- <div style="float: right; margin-top: -50px;">
                    <a href="<?= site_url(); ?>admin/digital-twin-new/users" class="btn btn-secondary">Back</a>
                </div> -->
            </div>
        </div>
        <div class="m-portlet__body">
            <!--begin::Form-->
            <form class="m-form m-form--fit m-form--label-align-right" id="userInsert" method="post" action="<?= site_url(); ?>admin/user/insert/csv" enctype="multipart/form-data">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <p class="csv-help">
                                    Date of joining: use <strong>dd/mm/yyyy</strong> or <strong>dd-mm-yyyy</strong>.
                                    Resources: enter location IDs (same as Map → Resources), multiple values separated by <strong>##</strong> in the <strong>resource_id</strong> column.
                                    <?php if (!empty($show_employee_salary_sample)) { ?>
                                        Employee salary: use the <strong>employee_salary</strong> column in the sample file (Company Admin / IT Admin only, when Employee Salary is enabled for your company).
                                    <?php } ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label>Upload File</label>
								<input type="file" name="user_csv" class="form-control" required="" value="" accept=".csv" />
								<!-- <a href="<?= site_url(); ?>sample_csv/user_add_csv_techfiles.csv" download>Download sample file</a> -->
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Modules</label><small> (New modules will be added to the user's existing modules.)</small>
								<select class="form-control m-select2" placeholder="Modules" id="assign_modules" name="assign_modules[]" style="width:100%;" multiple>
									<?php foreach ($module_list as $key => $value) { ?>
										<option value="<?= $value->module_id; ?>" data-id="<?= $value->module_type; ?>"><?= $value->module_name; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
					</div>
                    <div class="row">
                        <div class="ml-3 mb-3">
                            <button type="button" onclick="window.location.href='<?= site_url(); ?>sample_csv/<?= $bulk_user_insert_sample; ?>'" download="" class="btn btn-secondary downloadBtn"><img src="<?=site_url();?>assets/image_used/import.svg">Download sample file</button>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success"> Submit </button>
                                <button type="button" onclick="window.location.href='<?= site_url(); ?>admin/digital-twin-new/users'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Bulk User Mapping / Update</h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <form class="m-form m-form--fit m-form--label-align-right" id="userMappingUpdate" method="post" action="<?= site_url(); ?>admin/user/mapping/csv" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <p class="csv-help">
                                    Update existing users by <strong>email</strong> or <strong>employee ID</strong>.
                                    Site, plant, area, line, modules, and resources are merged with existing mappings.
                                    Get Site / Plant / Area / Line IDs from
                                    <a href="<?= site_url(); ?>admin/infra/view/new" target="_blank" rel="noopener noreferrer">Setup Infra</a>.
                                    Use <strong>##</strong>-separated IDs for multiple site, plant, area, line, module, or resource values (primary <strong>site_id</strong> on the user is the first site in the list).
                                    Date of joining: <strong>dd/mm/yyyy</strong> or <strong>dd-mm-yyyy</strong>.
                                    Role type: same values as Edit (e.g. On Role, Contractual).
                                    Resources (<strong>mapped_resources</strong>): location IDs from Map → Resources.
                                    <?php if (!empty($show_employee_salary_sample)) { ?>
                                        Employee salary: use the <strong>employee_salary</strong> column in the sample file (Company Admin / IT Admin only, when Employee Salary is enabled for your company).
                                    <?php } ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Upload File</label>
                                <input type="file" name="user_mapping_csv" class="form-control" required="" value="" accept=".csv" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="ml-3 mb-3">
                            <button type="button" onclick="window.location.href='<?= site_url(); ?>sample_csv/<?= $bulk_user_mapping_sample; ?>'" class="btn btn-secondary downloadBtn"><img src="<?= site_url(); ?>assets/image_used/import.svg">Download sample file</button>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">Submit</button>
                                <button type="button" onclick="window.location.href='<?= site_url(); ?>admin/digital-twin-new/users'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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
<?php $this->load->view("layout/newDesignJsCss");?>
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