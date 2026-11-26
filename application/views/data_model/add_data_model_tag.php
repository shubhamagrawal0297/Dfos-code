<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");

$columnJsonMap = [];
if (!empty($tag_list)) {
	foreach ($tag_list as $tagRow) {
		$columnName = trim((string) ($tagRow->data_tag_column ?? ''));
		if ($columnName === '') {
			continue;
		}
		$columnJsonMap[$columnName] = $columnName;
	}
}
$columnJsonText = json_encode($columnJsonMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
if ($columnJsonText === false) {
	$columnJsonText = '{}';
}
?>
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/css/datatable_custom.css">
<style>
	.back-btn {
        float: right;
        margin-top: -48px;
    }
    .table-bordered th{
        color: #6E7079 !important;
    }
    div.dt-buttons{
        right: auto !important;
    }
	.error-msg {
		font-size: 12px;
		margin-top: 4px;
		display: block;
	}
	.is-invalid {
		border-color: red;
	}
	.hidden{
        visibility:hidden;
    }
	.deletedColumn {
		color: #f4516c;
	}
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>

	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head" >
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title float-left">
                    <h3 class="m-portlet__head-text"><?=!empty($data_model) ? htmlspecialchars((string) $data_model->data_model_name, ENT_QUOTES, 'UTF-8').' / ' : '';?>Data-Model Tags Add</h3>
                </div>
				<a href="<?=site_url('admin/data/model/add');?>" class="btn btn-white hidden float-right" style="background-color: #F8FAFC !important;margin-top: 14px; margin-left: 7px; width:75px;" >Back</a>

				<a href="<?=site_url('admin/data/model/tag/csv_upload/');?><?=$data_model_id;?>" class="btn btn-white hidden float-right" style="background-color: #F8FAFC !important;margin-top: 14px;"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>
            </div>
        </div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url('admin/data/mode/tags/store');?>" id="tagsForm" >
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <input type="hidden" value="<?=$data_model_id;?>" id="data_model_id" name="data_model_id">
				<div class="m-portlet__body table-responsive">
					<table id="sample_2" class="table-bordered display nowrap hidden" style="width:100%;">
						<thead>
							<tr>
								<th>Parameter Name</th>
								<th>Column Name</th>
								<th>DataType</th>
								<th>Length</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>
									<input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->data_tag_id : '');?>" name="id[]">
                                    <input class="form-control m-input" type="text" value="<?=isset($tag_id) ? $edit_data->data_tag_name : '';?>" id="data_tag_name" name="data_tag_name[]" required >
									
								</td>
								<td>
									<input class="form-control m-input" type="text" value="<?=isset($tag_id) ? $edit_data->data_tag_column : '';?>" id="data_tag_column" name="data_tag_column[]" required pattern="^[a-zA-Z_][a-zA-Z0-9_]*$" >
								</td>
								<td>
                                    <select class="form-control" name="data_tag_data_type[]" id="data_tag_data_type" required >
										<option value="">---Data Type---</option>
										<option value="int" <?=(!empty($edit_data) && $edit_data->data_tag_data_type == 'int' ? 'selected' : '');?> >Integer</option>
										<option value="float" <?=(!empty($edit_data) && $edit_data->data_tag_data_type == 'float' ? 'selected' : '');?> >Float</option>
										<option value="varchar" <?=(!empty($edit_data) && $edit_data->data_tag_data_type == 'varchar' ? 'selected' : '');?> >Varchar</option>
										<option value="text"<?=(!empty($edit_data) && $edit_data->data_tag_data_type == 'text' ? 'selected' : '');?> >Text</option>
										<option value="date"<?=(!empty($edit_data) && $edit_data->data_tag_data_type == 'date' ? 'selected' : '');?> >Date</option>
										<option value="date_time"<?=(!empty($edit_data) && $edit_data->data_tag_data_type == 'date_time' ? 'selected' : '');?> >DateTime</option>
									</select>
								</td>
								<td>
									<input class="form-control m-input" type="number" value="<?=isset($tag_id) ? $edit_data->data_tag_length : '';?>" id="data_tag_length" name="data_tag_length[]" required >
								</td>
								<td align="center">
                                    <img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id="<?= (!empty($edit_data) ? $edit_data->data_tag_id : ''); ?>">
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="button" class="btn btn-add addNewRow" id="btnAddUser" data-rel="checkboxOptionTable"><img src="<?=site_url();?>assets/image_used/Group 1182.svg" style="margin-right: 6px;">Add New</button>
                                <button type="Submit" class="btn btn-success">
                                    Submit
                                </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/data/model/tags/add/');?><?=$data_model_id;?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body table-responsive">
			<table id="sample_1" class="table-bordered display nowrap hidden" style="width:100%">
				<thead>
					<tr>
						<th>Sr. No.</th>
                        <th>Data Model Name</th>
						<th>Parameter Name</th>
						<th>Column Name</th>
						<th>Data Type</th>
						<th>Data Length</th>
						<th>Indexing</th>
						<th>Display Status</th>
						<th>Unique Column</th>
						<th>QR String</th>
						<th>Editable</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($tag_list)) : ?>
                        <?php foreach ($tag_list as $key => $value) : ?>
							<?php
								$index_status = 0;
								$tablename = "data_model_" . $data_model_id;
								$index_name = "idx_" . $value->data_tag_column;
								if($this->db->table_exists($tablename)){
									$rCheck = $this->db->query("SHOW INDEX FROM ".$tablename." WHERE Key_name = '".$index_name."'");
									if ($rCheck->num_rows() > 0) {
										$index_status = 1;
									}
								}
							?>
                        <tr>
                            <td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>"><?=($key + 1);?></td>
                            <td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>"><?=!empty($data_model) ? htmlspecialchars((string) $data_model->data_model_name, ENT_QUOTES, 'UTF-8') : '';?></td>
                            <td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>"><?=$value->data_tag_name ?? '';?></td>
                            <td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>"><?=$value->data_tag_column ?? '';?></td>
                            <td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>"><?=$value->data_tag_data_type ?? '';?></td>
                            <td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>"><?=$value->data_tag_length ?? '';?></td>
							<td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>">
								<?php if($value->deleted_at == '0000-00-00 00:00:00') : ?>
								<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="index_status" name="index_status" rel="<?=$value->data_tag_column; ?>" <?=$index_status == 1 ? 'checked' : '';?> >
                                        <span></span>
                                    </label>
                                </span>
								<?php endif; ?>
							</td>
							<td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>">
								<?php if($value->deleted_at == '0000-00-00 00:00:00') : ?>
								<span class="m-switch m-switch--outline m-switch--warning">
                                    <label>
                                        <input type="checkbox" class="disp_status" name="disp_status" rel="<?=$value->data_tag_id; ?>" <?=$value->disp_status == 1 ? 'checked' : '';?> >
                                        <span></span>
                                    </label>
                                </span>
								<?php endif; ?>
							</td>
							<td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>">
								<div class="form-group">
									<?php if($value->deleted_at == '0000-00-00 00:00:00') : ?>
									<div class="m-checkbox-list">
										<label class="m-checkbox m-checkbox--brand">
											<input type="checkbox" value="1" name="is_unique" class="is_unique" rel="<?=$value->data_tag_id; ?>" <?=$value->is_unique == 1 ? 'checked' : '';?> >
											<span style="margin-top: -10px;"></span>
										</label>
									</div>
									<?php endif; ?>
								</div>
							</td>
							<td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>">
								<div class="form-group">
									<?php if($value->deleted_at == '0000-00-00 00:00:00') : ?>
									<div class="m-checkbox-list">
										<label class="m-checkbox m-checkbox--brand">
											<input type="checkbox" value="1" name="qr_string" class="qr_string" rel="<?=$value->data_tag_id; ?>" <?=$value->qr_string == 1 ? 'checked' : '';?> >
											<span style="margin-top: -10px;"></span>
										</label>
									</div>
									<?php endif; ?>
								</div>
							</td>
							<td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>">
								<div class="form-group">
									<?php if($value->deleted_at == '0000-00-00 00:00:00') : ?>
									<div class="m-checkbox-list">
										<label class="m-checkbox m-checkbox--brand">
											<input type="checkbox" value="1" name="editable" class="editable" rel="<?=$value->data_tag_id; ?>" <?=$value->editable == 1 ? 'checked' : '';?> >
											<span style="margin-top: -10px;"></span>
										</label>
									</div>
								<?php endif; ?>
								</div>
							</td>
                            <td class="<?= $value->deleted_at != '0000-00-00 00:00:00' ? 'deletedColumn' : ''; ?>">
								<?php if($value->deleted_at == '0000-00-00 00:00:00') : ?>
                                <div class="dropdown">
                                    <a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                        <img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a title="Edit" class="dropdown-item" href="javascript:void(0)" onclick="showSweetAlertForEdit('<?= site_url();?>admin/data/model/tags/add/<?=$data_model_id;?>?tag_id=<?=$value->data_tag_id; ?>')"><img src="<?= site_url(); ?>assets/image_used/edit.svg?>" alt="Edit"> Edit </a>
                                        <a title="Delete" class="dropdown-item dt-confirm-nav" data-confirm-badge="Delete" data-confirm-message="You won't be able to revert this!" data-confirm-button="Yes, delete it!" href="<?= site_url(); ?>admin/data/model/tag/delete/<?= $value->data_tag_id; ?>"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0"> Delete </a>
										<!-- //@bhavesh-02032026 assign user for editing data -->
										<a class="dropdown-item mapUser" rel="<?=$value->data_tag_id; ?>" href="#"><img src="<?= site_url(); ?>assets/image_used/Manage.svg?>" alt="Assign User"> Assign User </a>
										<!-- //@bhavesh-02032026 assign user for editing data end -->
                                    </div>
                                </div>
								<?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>	
<div class="modal fade" id="column-json-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Column JSON</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <pre id="column-json-output" class="column-json-output"><?= htmlspecialchars($columnJsonText, ENT_QUOTES, 'UTF-8'); ?></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-white" id="column-json-copy">Copy</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- //@bhavesh-02032026 assign user for editing data -->
<div class="modal fade" id="map-machinemodel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    User Assign
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="machine-mapassigndiv">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- //@bhavesh-02032026 assign user for editing data end -->
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<style type="text/css">
	#sample_1 tbody td {
	    max-width: 400px;
	    white-space: nowrap;
	}
	#data-model-column-json-btn {
		margin-right: 8px;
	}
	.column-json-output {
		margin: 0;
		padding: 16px;
		border: 1px solid #E8EAEF;
		border-radius: 10px;
		background: #F8FAFC;
		color: #45464E;
		font-size: 13px;
		white-space: pre-wrap;
		word-break: break-word;
	}
</style>
<!-- @Nilesh@22012026# mobile responsive css  -->
<style>
    div.dt-buttons{
        right: 0 !important;
    }
    @media (max-width: 767px) {
        /* Make the DataTable Search bar full width on mobile */
        .dataTables_filter {
            text-align: left !important;
            width: 100%;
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
        /* Ensure the table doesn't break the container */
        .dataTables_wrapper {
            overflow-x: auto;
        }

        #sample_1_wrapper{
            margin-top: 0px;
        }
        button.dt-button.buttons-excel{
            margin-left: 0;
            margin-bottom: 0.5rem !important;
        }
        div.dt-buttons{
            float: left !important;
            text-align: left !important;
        }

        .dropdown-menu.dropdown-menu-right{
            left: 100px !important;
        }
		#sample_1_filter img, #sample_2_filter img{
            margin-top:0px !important;
        }
      
    }
</style>
<!-- #end -->
<script type="text/javascript">
	$(document).ready(function () {
        $('.hidden').css('visibility', 'visible');
    });

    $('#sample_1').dataTable({
		"bSort":false,
        "ordering": false,
        dom: 'fBrtlip',
        order: [],
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                }
            },
        ],
		"language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
		initComplete: function() {
		//  Append the QR button once the table initializes
			$("div.dt-buttons").append(
				'<button type="button" id="data-model-column-json-btn" class="btn btn-white">JSON</button>' +
				'<a href="<?=site_url('admin/data/model/tags/order/');?><?=$data_model_id; ?>" style="width: 170px;" class="btn btn-white" >' +
				'<img src="' + site_url + 'assets/image_used/edit.svg" width="16px" style="margin-right:8px;">Order Preview</a>'
			);
		},
        "drawCallback": function( settings ) {
	        // $(".index_status").bootstrapSwitch();
			// Reinitialize dropdowns after each table redraw
        	//initDropdowns();
			//DropdownManager.init();
	    },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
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
		        $(".batch_status").bootstrapSwitch();
		    },
	        aoColumnDefs: [
	            {
	                bSortable: false,
	                aTargets: [ 0 ]
	            }
	        ]
	    });
    });

    var j = 0;
	$(".addNewRow").on("click", function() {
		j++;
		var rowHtml = '<tr><td><input type="hidden" value=""><input class="form-control m-input" type="text" value="" id="data_tag_name" name="data_tag_name[]" required ></td><td><input class="form-control m-input" type="text" value="" id="data_tag_column" name="data_tag_column[]" required pattern="^[a-zA-Z_][a-zA-Z0-9_]*$" ></td><td><select class="form-control" name="data_tag_data_type[]" id="data_tag_data_type" required ><option value="">---Data Type---</option><option value="int" >Integer</option><option value="float" >Float</option><option value="varchar" >Varchar</option><option value="text" >Text</option><option value="date" >Date</option><option value="date_time" >DateTime</option></select></td><td><input class="form-control m-input" type="number" value="" id="data_tag_length" name="data_tag_length[]" required ></td><td align="center"><img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="deleteRow" data-rel="checkboxOptionTable" data-id=""></td></tr>';
		$("#sample_2").append(rowHtml);
	});
	$("#sample_2").on('click', '.deleteRow', function() {
		var id = $(this).attr("data-id");
		if (typeof id != 'undefined' && id != '') {
			var dtConfirmTarget = $(this);
			//@Nilesh@16102026##-Data model tag delete uses the shared Digital Twin confirm popup
			showDtConfirmSwal('Delete', "Are you sure to delete? You won't be able to revert this!", 'Yes, delete it!').then(function(result) {
				if (result.isConfirmed) {
					dtConfirmTarget.parent().parent().remove();
					delete_mould(id);
				}
			});

			/*var confirm_action = confirm("Are you sure to delete!");
			if (confirm_action == true) {
				$(this).parent().parent().remove();
				delete_mould(id);
			} else {
				return false;
			}*/
		} else {
			$(this).parent().parent().remove();
		}
	});

	function delete_mould(id) {
        let url = site_url + "admin/data/model/tags/add/" + <?=$data_model_id;?>;
		$.ajax({
			type: 'get',
			url: site_url + "admin/data/model/tag/delete/" + id,
			data: {
				id: id
			},
			success: function(data) {
				window.location.replace(url);
			}
		});
	}

	function showError(input, message) {
		// find existing error span or create one
		let errorSpan = input.closest("td").find(".error-msg");

		if (errorSpan.length === 0) {
			input.after('<span class="error-msg text-danger"></span>');
			errorSpan = input.closest("td").find(".error-msg");
		}

		errorSpan.text(message);
		input.addClass("is-invalid");
	}

	function clearError(input) {
		input.closest("td").find(".error-msg").remove();
		input.removeClass("is-invalid");
	}


	function isValidColumnName(name) {
		// Must start with a letter, contain only letters, numbers, and underscore
		var regex = /^[a-zA-Z][a-zA-Z0-9_]*$/;
		return regex.test(name);
	}

	//@Nilesh@15102026## - System columns cannot be used as a parameter column
	function reservedColumnMessage(name) {
		var reserved = ["id", "created_at", "updated_at", "deleted_at", "reference_audit_id"];
		var column = $.trim(name).toLowerCase();
		if (reserved.indexOf(column) === -1) {
			return "";
		}
		return "Column name " + column + " is a reserved column name.";
	}


	$(document).on("blur", "input[name='data_tag_column[]']", function () {
		var input = $(this);
		var columnName = input.val().trim();
		var dataModelId = $("#data_model_id").val();

		if (columnName === "") return;

        //  Format check
        if (!isValidColumnName(columnName)) {
			input.closest("td").find(".error-msg").remove();
            input.after('<span class="error-msg text-danger">Invalid column name: ' + columnName + '. Use only letters, numbers, and underscore, starting with a letter.</span>');
			input.addClass("is-invalid");
            return false;
        }
		//@Nilesh@15102026## - Show the reserved-column message before the name is saved
		var reservedMessage = reservedColumnMessage(columnName);
		if (reservedMessage !== "") {
			input.closest("td").find(".error-msg").remove();
			input.after('<span class="error-msg text-danger">' + reservedMessage + '</span>');
			input.addClass("is-invalid");
			return false;
		}

		$.ajax({
			url: "<?= site_url('admin/data_model/DataModelController/check_column_exists'); ?>",
			type: "POST",
			dataType: "json",
			data: {
				column_name: columnName,
				data_model_id: dataModelId,
			},
			success: function (res) {
				// Remove previous error
				input.closest("td").find(".error-msg").remove();

				if (res.status === "error") {
					input.after('<span class="error-msg text-danger">' + res.message + '</span>');
					input.addClass("is-invalid");
					input.val('');
				} else {
					input.removeClass("is-invalid");
				}
			}
		});
	});

	$("form#tagsForm").on("submit", function(e) {
		let isValid = true;
		let regex = /^[a-zA-Z_][a-zA-Z0-9_]*$/;
		let seen = [];

		$(".error-msg").remove();

		$("input[name='data_tag_column[]']").each(function(index) {
			let value = $(this).val().trim().toLowerCase();

			if (value === "") {
				isValid = false;
				$(this).after('<span class="text-danger error-msg">Column name is required</span>');
			} else if (!regex.test(value)) {
				isValid = false;
				$(this).after('<span class="text-danger error-msg">Invalid column name</span>');
			} else if (reservedColumnMessage(value) !== "") {
				isValid = false;
				$(this).after('<span class="text-danger error-msg">' + reservedColumnMessage(value) + '</span>');
			} else if (seen.includes(value)) {
				isValid = false;
				$(this).after('<span class="text-danger error-msg">Duplicate column name not allowed</span>');
			} else {
				seen.push(value);
			}
		});

		//@Nilesh@15102026## - Length must be a whole number greater than zero
		$("input[name='data_tag_length[]']").each(function() {
			var lengthValue = $.trim($(this).val());
			if (!/^[1-9][0-9]*$/.test(lengthValue)) {
				isValid = false;
				$(this).after('<span class="text-danger error-msg">Length must be a positive number.</span>');
			}
		});

		if (!isValid) e.preventDefault();
	});

	$(document).on('change', '.index_status', function(e) {
        e.preventDefault();
        var $this = $(this);
        var status_state = e.target.checked;
        var status = status_state == true ? 1 : 0;
        var data_tag_column = $this.attr("rel");
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/data_model/DataModelController/indexStatusChange',
            data: {
                status: status,
                data_tag_column: data_tag_column,
				data_model_id : '<?=$data_model_id;?>'
            },
            success: function (data) {
				var alert_message = JSON.parse(data);
				var message = alert_message == null ? '' : String(alert_message);
				if (message.indexOf('Index created') === 0 || message.indexOf('Index dropped') === 0) {
					showDtResultSwal('Index', 'Success', message);
					return;
				}
				showDtNoticeSwal('Index', 'Please review', message);
			}
        });
    });

	$(document).on('click', '.is_unique', function(){
		// Uncheck all other checkboxes
		$('.is_unique').not(this).prop('checked', false);

		var data_tag_id = $(this).attr("rel");
		var is_unique = $(this).is(':checked') ? 1 : 0;
		$.ajax({
			type: 'POST',
			url: site_url + 'admin/data_model/DataModelController/uniqueStatusChange',
			data: {
				is_unique: is_unique,
				data_tag_id: data_tag_id,
				data_model_id : '<?=$data_model_id;?>'
			},
			success: function (data) {
				var alert_message = JSON.parse(data);
				//alert(alert_message);
			}
		});
	});
	// @Nilesh@13112025#display column status 
	$(document).on('change', '.disp_status', function(e) {
        e.preventDefault();
        var $this = $(this);
        var status_state = e.target.checked;
        var status = status_state == true ? 1 : 0;
        var data_tag_id = $this.attr("rel");
        $.ajax({
            type: 'POST',
            url: site_url + 'admin/data_model/DataModelController/tagDispStatus',
            data: {
                status: status,
                data_tag_id: data_tag_id
            },
            success: function (data) {
				var alert_message = JSON.parse(data);
				// alert(alert_message);
				console.log(data);
			}
        });
    });
	// end
	
	$(document).on('click', '.qr_string', function(){
		var data_tag_id = $(this).attr("rel");
		var qr_string = $(this).is(':checked') ? 1 : 0;
		$.ajax({
			type: 'POST',
			url: site_url + 'admin/data_model/DataModelController/qrStringChange',
			data: {
				qr_string: qr_string,
				data_tag_id: data_tag_id,
				data_model_id : '<?=$data_model_id;?>'
			},
			success: function (data) {
				var alert_message = JSON.parse(data);
				//alert(alert_message);
			}
		});
	});

	$(document).on('click', '.editable', function(){
		var data_tag_id = $(this).attr("rel");
		var editable = $(this).is(':checked') ? 1 : 0;
		$.ajax({
			type: 'POST',
			url: site_url + 'admin/data_model/DataModelController/fieldEditableChange',
			data: {
				editable: editable,
				data_tag_id: data_tag_id,
				data_model_id : '<?=$data_model_id;?>'
			},
			success: function (data) {
				var alert_message = JSON.parse(data);
				//alert(alert_message);
			}
		});
	});

	$(document).on("click", "#data-model-column-json-btn", function () {
		$("#column-json-modal").modal("show");
	});

	$(document).on("click", "#column-json-copy", function () {
		var output = document.getElementById("column-json-output");
		if (!output) {
			return;
		}
		var text = output.textContent || "";
		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard.writeText(text);
			return;
		}
		var area = document.createElement("textarea");
		area.value = text;
		document.body.appendChild(area);
		area.select();
		document.execCommand("copy");
		area.remove();
	});

	//@bhavesh-02032026 assign user for editing data
	$(document).on("click", ".mapUser", function () {
        var tag_id = $(this).attr("rel");
        $.ajax({
            type: 'get',
            url: site_url + 'admin/data_model/DataModelController/assignUserView',
            data: {
                tag_id: tag_id
            },
            success: function (data) {
                $(".machine-mapassigndiv").html(data);
                $('#map-machinemodel').modal('toggle');
            }
        });
    });
	//@bhavesh-02032026 assign user for editing data end

	function showSweetAlertForEdit(url) {
		//@Nilesh@16102026##-Data model tag edit uses the shared Digital Twin confirm popup
		showDtConfirmSwal('Edit', 'Data could be lost if you change data type', 'Yes, edit it!').then(function(result) {
			if (result.isConfirmed) {
				window.location.href = url;
			}
		});
	}
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>

