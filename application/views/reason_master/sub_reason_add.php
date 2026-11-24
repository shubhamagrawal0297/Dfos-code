<?php $this->load->view("layout/header"); ?>
<style>
	div.dt-buttons{
		right: 0 !important;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title" style="width:100%;">
					<h3 class="m-portlet__head-text">
						<span  style="float: left;margin-top:8px;" ><?=$reason_master->reason ?? ''?> / Sub Reason Add</span>
						<a href="<?=site_url('admin/reason/master/downtime/reason/add');?>" class="btn" style="float: right;"><b>Back</b></a>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<?php $this->load->view("layout/flash_messages"); ?>
			<form class="m-login__form m-form" action="<?= site_url('admin/reason_master/ReasonMasterController/subReasonStore'); ?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="reason_id" value="<?=$reason_id?>">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="m-portlet__body">
					<table id="samplenew_1" class="table table-bordered resourceTbl" style="width: 100%;">
						<thead>
							<tr>
								<th>Sub Reason</th>
								<th id="col-sm">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($edit_data)) : ?>
								<tr>
									<td>
										<input type="hidden" value="<?= (!empty($edit_data) ? $edit_data->id : ''); ?>" name="id[1]">
										<input type="text" class="form-control m-input" value="<?= (!empty($edit_data) ? $edit_data->reason_name : ''); ?>" name="reason_name[1]" placeholder="Sub Reason..." required >
									</td>
									<td id="col-sm">
										<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="remove_kpi" data-rel="checkboxOptionTable" data-id="<?=(!empty($edit_data) ? $edit_data->id : '');?>">
									</td>
								</tr>
							<?php else : ?>
								<tr>
									<td>
										<input type="hidden" value="" name="id[1]">
										<input type="text" class="form-control m-input" value="" name="reason_name[1]" placeholder="Sub Reason..." required >
									</td>
									<td id="col-sm">
										<!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="" data-rel="checkboxOptionTable"></i> -->
										<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="remove_kpi" data-rel="checkboxOptionTable" data-id="">
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
								<button type="button" class="btn btn-add addNewKpiRow" id="btnAddUser" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/reason/master/downtime-sub-reason/add/');?><?=$reason_id?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body table-responsive">
			<!--begin: Datatable -->
			<table id="sample_1" class=" table-bordered display nowrap " style="width:100%">
				<thead>
					<tr>
						<th>Sr.No</th>
						<th>Reason</th>
						<th>Sub Reason</th>
						<th>Resources</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($sub_reason)) : $i = 0; ?>
						<?php foreach ($sub_reason as $key => $row) {
							$rids = !empty($row->resource_ids) ? $row->resource_ids : 0;
							$location_name = "";
							if(!empty($rids)){
								$location_name = $this->ThingsConnectModel->get_group_location_list($rids);
							}
							$i++;
						?>
							<tr>
								<td><?= $i; ?></td>
								<td><?= (!empty($row->master_reason) ? $row->master_reason : ''); ?></td>
                                <td><?= (!empty($row->reason_name) ? $row->reason_name : ''); ?></td>
								<td><?= $location_name; ?></td>
								<td>
									<!-- <a href="<?= site_url('admin/reason/master/downtime-sub-reason/add/'); ?><?=$reason_id?>?id=<?= $row->id; ?>"><i class="flaticon-edit-1 editIcon control_icons" title="Edit"></i></a> -->
									<!-- <a class="" href="<?= site_url('admin/reason_master/ReasonMasterController/deletedSubReason'); ?>?id=<?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon control_icons" title="Delete"></i></a> -->

									<div class="dropdown">
										<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                			<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                            			</a>
						  				<div class="dropdown-menu dropdown-menu-right">
											<a class="dropdown-item editSapBtn" href="<?= site_url('admin/reason/master/downtime-sub-reason/add/'); ?><?=$reason_id?>?id=<?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit" style="width: 17px; height: 17px;"> Edit </a>
											<a class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete" href="<?= site_url('admin/reason_master/ReasonMasterController/deletedSubReason'); ?>?id=<?= $row->id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>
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
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script>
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
                            if (column === 3 || column === 4) {
                                // For columns 3 and 4, format the data as text
                                return '="' + data + '"';  // Excel formula to force text
                            }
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
        pageLength: 50
	});

    var q_countar = 1;
	$(".addNewKpiRow").click(function() {
		q_countar++;
		var row_html = '<tr><td><input type="hidden" value="" name="id[' + q_countar + ']"><input type="text" class="form-control m-input" value="" name="reason_name[' + q_countar + ']" placeholder="Sub Reason..." required ></td><td id="col-sm"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="remove_kpi" data-rel="checkboxOptionTable" data-id=""></td></tr>';
		$("#samplenew_1").append(row_html);
		$(".resource-id").select2({placeholder : 'Select Location'});
		$("#" + moduleIdd).select2();
	});

    $("#samplenew_1").on('click', '.remove_kpi', function() {
		var id = $(this).attr("data-id");
		var $row = $(this).parent().parent();
		if (typeof id != 'undefined' && id != '') {
			showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
				if (!(result.isConfirmed || result.value)) {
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
			url: site_url + "admin/reason_master/ReasonMasterController/deletedSubReason",
			data: {
				id: id
			},
			success: function(data) {

			}
		});
	}
</script>