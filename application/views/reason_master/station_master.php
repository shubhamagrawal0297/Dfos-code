<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$stationMasterDynamicLabel = $this->Sitefunction->dynamicLabelAdmin(array('labelKey' => 'station_master'));
$this->load->view("layout/header");
?>
<style type="text/css">
	.timePlan {
		background-color: #ebedf2 !important;
	}
	div.dt-buttons{
		right: 0 !important;
	}
	#samplenew_1 td .form-control,
	#samplenew_1 .select2-container {
		width: 100% !important;
		max-width: 100%;
		box-sizing: border-box;
	}
	#samplenew_1 .select2-container {
		display: block;
	}
</style>
<div class="m-content">
	<?php $this->load->view('reason_master/master_header'); ?>
	<?php $this->load->view("layout/flash_messages"); ?>
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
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
		<div class="m-portlet__body">
			<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/master_add'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate data-trim-fields="master_name">
				<input type="hidden" name="reason_type" value="rejection">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="m-portlet__body table-responsive">
					<table id="samplenew_1" class="table table-bordered resourceTbl" style="width:100%;">
						<thead>
							<tr>
								<th>Master</th>
								<th>Resources</th>
								<th id="col-sm" class="text-center">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($edit_data)) : ?>
								<tr>
									<td>
										<input type="hidden" value="<?= (!empty($edit_data) ? $edit_data->id : ''); ?>" name="id[1]">
										<input type="text" class="form-control m-input" value="<?= (!empty($edit_data) ? $edit_data->master_name : ''); ?>" name="master_name[1]" placeholder="<?= $stationMasterDynamicLabel ?>">
									</td>
									<td>
										<select class="form-control m-select2 multiple_select" name="location_ids[1][]" multiple>
											<option value="">Select Resources</option>
											<?php foreach ($locations as $key => $rrow) { ?>
												<option value="<?= $rrow->location_id; ?>" <?= (!empty($resourceIds) && is_array($resourceIds) && in_array($rrow->location_id, $resourceIds) ? 'selected' : ''); ?>><?= $rrow->location_name ?? ''; ?></option>
											<?php } ?>
										</select>
									</td>
									
									<td id="col-sm" align="center" >
										<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="addNewKpiRow" data-rel="checkboxOptionTable" data-id="<?=(!empty($edit_data) ? $edit_data->id : '');?>">
									</td>
								</tr>
							<?php else : ?>
								<tr>
									<td>
										<input type="hidden" value="" name="id[1]">
										<input type="text" class="form-control m-input" value="" name="master_name[1]" placeholder="<?= $stationMasterDynamicLabel ?>">
									</td>
									<td>
										<select class="form-control m-select2 multiple_select" name="location_ids[1][]" multiple>
											<option value="">Select Resources</option>
											<?php foreach ($locations as $key => $rrow) { ?>
												<option value="<?= $rrow->location_id; ?>" ><?= $rrow->location_name ?? ''; ?></option>
											<?php } ?>
										</select>
									</td>
									
									<td id="col-sm" align="center">
										<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="addNewKpiRow" data-rel="checkboxOptionTable" data-id="">
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
							<div class="col-md-6">
								<button type="button" class="btn btn-add addNewRow mb-2" id="addNewRow" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
							</div>
                            <div class="col-md-6">
								<button type="Submit" class="btn btn-success mb-2">Submit</button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/station/master/add');?>'" class="btn btn-secondary mb-2">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display hidden" style="width:100%">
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
								<td><?= date('d/m/Y h:i A', strtotime($row->created_at)); ?></td>
								<td>
									<!-- <a href="<?= site_url('admin/station/master/add'); ?>?master_id=<?= $row->id; ?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a> -->
									<!-- <a class="btn action_btn" href="<?= site_url('admin/reason_master/ReasonMasterController/delete_station_master/'); ?><?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a> -->

									<div class="dropdown">
										<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                			<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                            			</a>
						  				<div class="dropdown-menu dropdown-menu-right">

											<a class="dropdown-item editSapBtn" href="<?= site_url('admin/station/master/add'); ?>?master_id=<?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" style="width: 17px; height: 17px;"> Edit </a>

											<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="<?= site_url('admin/reason_master/ReasonMasterController/delete_station_master/'); ?><?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>
						  				</div>
									</div>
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
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<!-- @Nilesh@28012026#responsive ui design for mobile screen -->
<style>
    @media (max-width: 767px) {
    /* 1. Force the container to stack items vertically */
    .dataTables_wrapper {
        display: flex;
        flex-direction: column;
    }

    /* 2. Position Buttons on the first row */
    .dt-buttons {
        width: 100% !important;
        float: none !important;
        display: flex !important;
        justify-content: flex-start; /* Aligns buttons to the left */
        margin-bottom: 10px !important;
    }

    /* 3. Position Search bar on the second row */
    .dataTables_filter {
        width: 100% !important;
        text-align: left !important;
        float: none !important;
        margin-left: 0 !important;
    }

    .dataTables_filter label {
        width: 100%;
        display: flex !important;
        align-items: center;
    }

    .dataTables_filter input {
        width: 100% !important;
        margin-left: 10px !important;
    }
    #sample_1_filter img{
        margin-top:0;
    }
    
    /* Ensure table scrolls horizontally if too wide */
    .dataTables_wrapper {
        overflow-x: auto;
    }
	.buttons-excel{
		margin-left:0 !important;
	}
}
</style>
<!-- @end -->
<script type="text/javascript">
	$(".multiple_select").select2({
		placeholder: "Select Resources",
		width: "100%"
	});
	$('#sample_1').dataTable({
		order: [],
        dom: 'fBrtlip',
        scrollX: true,
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                    format: {
                        body: function(data, row, column, node) {
                            return data;
                        }
                    }
                }
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 50,
		aoColumnDefs: [{
			bSortable: false,
			aTargets: [-1]
		}]
	});
	$('#samplenew_1').dataTable({
		"paging": false,
		"ordering": false,
		"info": false,
		"searching": false
	});

	var q_countar = 1;
	$(".addNewRow").click(function() {
		q_countar++;
		var moduleIdd = "module_id_"+q_countar;
		var row_html = '<tr><td><input type="hidden" value="" name="id[' + q_countar + ']"><input type="text" class="form-control m-input" value="" name="master_name[' + q_countar + ']" placeholder="<?= $stationMasterDynamicLabel ?>"></td><td><select class="form-control m-select2 multiple_select" name="location_ids[' + q_countar + '][]" multiple><option value="">Select Resources</option><?php foreach ($locations as $key => $rrow) { ?><option value="<?= $rrow->location_id; ?>" ><?= $rrow->location_name ?? ''; ?></option><?php } ?></select></td><td id="col-sm" align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="addNewKpiRow" data-rel="checkboxOptionTable" data-id=""></td></tr>';

		$("#samplenew_1").append(row_html);
		$(".multiple_select").select2({placeholder : 'Select Resources', width: "100%"});
	});
	$("#samplenew_1").on('click', '.addNewKpiRow', function() {
		var id = $(this).attr("data-id");
		var $row = $(this).parent().parent();
		if (typeof id != 'undefined' && id != '') {
			showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
				if (!result.isConfirmed) {
					return;
				}
				$row.remove();
				delete_kpi(id);
			});
			return;
		}
		$row.remove();
	});
	function delete_kpi(id) {
		$.ajax({
			type: 'get',
			url: site_url + "admin/reason_master/ReasonMasterController/deleteStationMaster",
			data: {
				id: id
			},
			success: function(data) {
				// location.reload();
				window.location.href = site_url + 'admin/station/master/add';

			}
		});
	}
</script>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>