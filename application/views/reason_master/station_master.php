<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
$this->load->view("layout/header");
?>
<style type="text/css">
	.timePlan {
		background-color: #ebedf2 !important;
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
								<a class="btn btn-success" href="<?= site_url('admin/station/master/add') ?>"><?= $stationMasterDynamicLabel ?></a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/model/add') ?>">Add Model Planning</a>
								<a class="btn btn-blueButton" href="<?= site_url('admin/model/interlock-mapping') ?>">Interlock Mapping</a>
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
								<?= $stationMasterDynamicLabel ?>
							</h3>
						</div>
					</div>
				</div>
				<?php $this->load->view("layout/flash_messages"); ?>
				<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/master_add'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
					<input type="hidden" name="reason_type" value="rejection">
					<input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
					<div class="m-portlet__body">
						<div class="row">
							<div class="row col-md-12">
								<div class="col-md-4"><label>Master</label></div>
								<div class="col-md-4"><label>Resources</label></div>
								<div class="col-md-2"><label>Action</label></div>
							</div>
							<div class="boxList" style="width:100%;">
								<div class="row col-md-12" id="rowId_1">
									<div class="col-md-4">
										<div class="form-group">
											<input type="hidden" value="<?= (!empty($edit_data) ? $edit_data->id : ''); ?>" name="id[1]">
											<input type="text" class="form-control m-input" value="<?= (!empty($edit_data) ? $edit_data->master_name : ''); ?>" name="master_name[1]" placeholder="<?= $stationMasterDynamicLabel ?>">
										</div>
									</div>
									<div class="col-md-4">
										<select class="form-control m-select2 multiple_select" name="location_ids[1][]" multiple>
											<option value="">Select Resources</option>
											<?php foreach ($locations as $key => $rrow) { ?>
												<option value="<?= $rrow->location_id; ?>" <?= (!empty($resourceIds) && is_array($resourceIds) && in_array($rrow->location_id, $resourceIds) ? 'selected' : ''); ?>><?= $rrow->location_name ?? ''; ?></option>
											<?php } ?>
										</select>
									</div>
									<div class="col-md-2">
										<div class="form-group" style="display: flex;">
											<i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow('1')" data-id="" data-rel="checkboxOptionTable"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-8 text-left">
								<strong style="text-decoration: underline;cursor: pointer;" class="addNewRow" data-rel="checkboxOptionTable">Add New Value</strong>
							</div>
							<div class="col-4 text-right">
								<button type="Submit" class="btn btn-success">
									Submit
								</button>
								<!-- <a href="<?= site_url(); ?>admin/digital/twin?machine=2" class="btn btn-secondary"> Cancel</a> -->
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
						<th title="Field #3">Master</th>
						<th>Resources</th>
						<th>CreatedAt</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($result)) : $i = 0; ?>
						<?php foreach ($result as $key => $row) {
							$i++;

							$resources_name = "";
							if ($row->location_ids) {
								$resources_name = $this->db->query("SELECT GROUP_CONCAT(location_name) AS location_name FROM locations WHERE location_id IN(" . $row->location_ids . ")")->row()->location_name ?? "";
							}
						?>
							<tr>
								<td><?= $i; ?></td>
								<td><?= (!empty($row) ? $row->master_name : ''); ?></td>
								<td><?= $resources_name; ?></td>
								<td><?= date("d/m/Y H:i:s", strtotime($row->created_at)); ?></td>
								<td>
									<a href="<?= site_url('admin/station/master/add'); ?>?master_id=<?= $row->id; ?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
									<a class="btn action_btn" href="<?= site_url('admin/reason_master/ReasonMasterController/delete_station_master/'); ?><?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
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
	$(".multiple_select").select2({
		placeholder: "Select Resources"
	});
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
		var rowHtml = '<div class="row col-md-12" id="rowId_' + j + '" ><div class="col-md-4"><div class="form-group"><input type="hidden" value="" name="id[' + j + ']"><input type="text" class="form-control m-input" value="" name="master_name[' + j + ']" placeholder="<?= $stationMasterDynamicLabel ?>" ></div></div><div class="col-md-4"><select class="form-control m-select2 multiple_select" name="location_ids[' + j + '][]" multiple><option value="">Select Resources</option><?php foreach ($locations as $key => $rrow) { ?><option value="<?= $rrow->location_id; ?>"><?= $rrow->location_name ?? ''; ?></option><?php } ?></select></div><div class="col-md-2"><div class="form-group" style="display: flex;" ><i style="float: left;cursor: pointer;" class="fa fa-close mt-3 ml-3 unitkpideleterow" onclick="functionDeleteRow(' + j + ')" data-id="" data-rel="checkboxOptionTable"></i></div></div></div>';
		$(".boxList").append(rowHtml);
		$(".multiple_select").select2({
			placeholder: "Select Resources"
		});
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


<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>