<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
$this->load->view("layout/header");
?>
<style type="text/css">
	.timePlan {
		background-color: #ebedf2 !important;
	}

	.select2-selection__arrow {
		top: 35% !important;
	}
</style>
<div class="m-content">
	<?php $this->load->view('reason_master/master_header'); ?>
	<!-- <div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title" style="width:100%;">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								<a class="btn btn-blueButton" href="<?= site_url('admin/reason/master') ?>">Rejection Reason</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/reason/master/downtime/reason/add') ?>">Downtime Reason</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/station/master/add') ?>"><?= $stationMasterDynamicLabel ?></a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/model/add') ?>">Add Model Planning</a>
								<a class="btn btn-success" href="<?= site_url('admin/model/interlock-mapping') ?>">Interlock Mapping</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/department/master/add') ?>">Department Master</a>
							</h3>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div> -->
	<div class="row">
		<div class="col-md-12">
			<div class="m-portlet m-portlet--tab">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title" style="width:100%;">
							<span class="m-portlet__head-icon m--hide">
								<i class="la la-gear"></i>
							</span>
							<h3 class="m-portlet__head-text">
								Interlock Mapping
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/modelMappingStore'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12">
								<div class="col-md-4"><label>Model</label></div>
								<div class="col-md-4"><label>Part No.</label></div>
								<div class="col-md-4"><label>Resource</label></div>
							</div>
							<div class="boxList" style="width:100%;">
								<div class="row col-md-12" id="rowId_1">
									<div class="col-md-4">
										<div class="form-group">
											<input type="hidden" value="<?= (!empty($edit_data) ? $edit_data->id : ''); ?>" name="id[]">
											<input type="text" class="form-control m-input" name="model_name[]" value="<?= (!empty($edit_data) && $edit_data->model_name != '' ? $edit_data->model_name : ''); ?>">
											<!-- <select class="form-control m-input" name="model_id[]">
												<option value="">Select Model</option>
												<?php if (!empty($model_list)) : ?>
													<?php foreach ($model_list as $key => $mrow) : ?>
														<option value="<?= $mrow->mould_id; ?>" <?= (!empty($edit_data) && $edit_data->model_id == $mrow->mould_id ? 'selected' : ''); ?> ><?= $mrow->mould_name; ?></option>
													<?php endforeach ?>
												<?php endif; ?>
											</select> -->
										</div>
									</div>
									<div class="col-md-4">
										<input type="text" class="form-control m-input" name="part_no[]" value="<?= (!empty($edit_data) && $edit_data->part_no != '' ? $edit_data->part_no : '') ?>">
									</div>
									<div class="col-md-4" style="display: flex;">
										<select class="form-control m-input" name="location_id[]" id="location_id">
											<option value=""></option>
											<?php if (!empty($location_list)) : ?>
												<?php foreach ($location_list as $key => $lrow) : ?>
													<option value="<?= $lrow->location_id; ?>" <?= (!empty($edit_data) && $edit_data->location_id == $lrow->location_id ? 'selected' : ''); ?>><?= $lrow->location_name; ?></option>
												<?php endforeach ?>
											<?php endif; ?>
										</select>
										<i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('1')" data-id="" data-rel="checkboxOptionTable"></i>
									</div>
								</div>
							</div>
						</div>
						<hr>
						<div class="row">
							<div class="col-8 text-left">
								<strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable">Add New Value</strong>
							</div>
							<div class="col-4 text-right">
								<button type="Submit" class="btn btn-success">Submit</button>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th>Sr.No</th>
						<th>Model Name</th>
						<th>Resource Name</th>
						<th>Part No.</th>
						<th>CreatedAt</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($mapping_list)) : $i = 0; ?>
						<?php foreach ($mapping_list as $key => $row) {
							// $model_name = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$row->model_id,"mould_name")[0]->mould_name ?? "";
							$location_name = $this->SitefunctionIot->get_data_by_id("locations", "location_id", $row->location_id, "location_name")[0]->location_name ?? "";
							$i++;
						?>
							<tr>
								<td><?= $i; ?></td>
								<td><?= $row->model_name ?? ''; ?></td>
								<td><?= $location_name; ?></td>
								<td><?= $row->part_no; ?></td>
								<td><?= date("d/m/Y H:i:s", strtotime($row->created_at)); ?></td>
								<td>
									<a class="btn action_btn" href="<?= site_url('admin/model/interlock-mapping'); ?>?id=<?= $row->id; ?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
									<a class="btn action_btn" href="<?= site_url('admin/reason_master/ReasonMasterController/delete_mapping/'); ?><?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
								</td>
							</tr>
						<?php } ?>
					<?php endif; ?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script type="text/javascript">
	$('#sample_1').dataTable({
		order: [],
		dom: 'Bfrtip',
		buttons: [
			'excel'
		],
		"drawCallback": function(settings) {
			$(".company_status_change").bootstrapSwitch();
		},
		aoColumnDefs: [{
			bSortable: false,
			aTargets: [-1]
		}]
	});
	var j = 1;
	$(".addNewRow").on("click", function() {
		j++;
		// <select class="form-control m-input" name="model_id[]"><option value="">Select Model</option><?php if (!empty($model_list)) : ?><?php foreach ($model_list as $key => $mrow) : ?><option value="<?= $mrow->mould_id; ?>"><?= $mrow->mould_name; ?></option><?php endforeach ?><?php endif; ?></select>
		var rowHtml = '<div class="row col-md-12" id="rowId_' + j + '"><div class="col-md-4"><div class="form-group"><input type="hidden" value="" name="id[]"><input type="text" class="form-control m-input" name="model_name[]" value="" ></div></div><div class="col-md-4"><input type="text" class="form-control m-input" name="part_no[]" value="" ></div><div class="col-md-4" style="display: flex;"><select class="form-control m-input" name="location_id[]"><option value="">Select Resource</option><?php if (!empty($location_list)) : ?><?php foreach ($location_list as $key => $lrow) : ?><option value="<?= $lrow->location_id; ?>"><?= $lrow->location_name; ?></option><?php endforeach ?><?php endif; ?></select><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow(' + j + ')" data-id="" data-rel="checkboxOptionTable"></i></div></div>'
		$(".boxList").append(rowHtml);
	});

	function functionDeleteRow(deleteId = "1") {
		var id = $(this).attr("data-id");
		var divRow = "#rowId_" + deleteId;
		if (typeof id != 'undefined' && id != '') {
			var confirm_action = confirm("Are you sure to delete!");
			if (confirm_action == true) {
				$(divRow).remove();
				return true;
			} else {
				return false;
			}
		} else {
			$(divRow).remove();
		}
	}
</script>
<!-- #Maulik@23-01-2024 -->
<script type="text/javascript">
	$("#location_id").select2({
		placeholder: "Select Resource"
	});
</script>
<!-- end -->

<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>