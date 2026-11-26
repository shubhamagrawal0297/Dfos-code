<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
?>
<style>
	#sample_1 > thead, #sample_2 > thead{ background-color: #fff;}
	/* @maulik@27092024 */
	.swal2-icon.swal2-warning {
		font-size: 14px !important;
    }
	div.dt-buttons{ right: 0 !important;}
    button.dt-button { margin-right: 0 !important;}
    table#sample_1.dataTable.no-footer { border-bottom: none !important;}
	#sample_2_wrapper { margin-top: 0;}
	#sample_2 th:nth-child(8) { min-width: 115px; }
	.model-plan-note {
		margin: 0 0 12px;
		font-size: 12px;
		color: #7e8299;
	}
	.req-star {
		color: #f4516c;
		font-weight: 700;
		margin-left: 2px;
	}
	#sample_2 > thead > tr > th {
		background: #f8fafc;
		vertical-align: middle;
		line-height: 1.35;
		white-space: normal;
	}
	#sample_2 tbody td {
		vertical-align: top !important;
		padding: 12px 8px !important;
	}
	#sample_2 .form-group {
		margin-bottom: 0;
	}
	#sample_2 label.model-field-error,
	#sample_2 label.error {
		color: #f4516c !important;
		font-size: 11px !important;
		font-weight: 500;
		display: block !important;
		width: 100% !important;
		max-width: 100%;
		margin: 4px 0 0 !important;
		line-height: 1.35;
		text-align: left;
		white-space: normal !important;
		word-break: break-word;
		position: static !important;
	}
	#sample_2 .form-control.error {
		border-color: #f4516c !important;
	}
	/* Listing grid fills the card. table-responsive display:block kept columns content-sized and left a gap after Status. */
	#sample_1_wrapper {
		width: 100%;
		max-width: 100%;
	}
	#sample_1.table-responsive {
		display: table !important;
		width: 100% !important;
		max-width: 100%;
		table-layout: auto;
		overflow: visible;
	}
	#sample_1.table-responsive th,
	#sample_1.table-responsive td {
		white-space: normal;
		vertical-align: middle;
	}
</style>
<div class="m-content">
	<?php $this->load->view('digital_twin_new/digital_twin_header'); ?>
	<!-- Sub menu @bhavesh30052025 -->
	<?php $this->load->view('digital_twin_new/machines/digital_twin_machine_submenu'); ?>
	<!-- End Sub menu -->
	
	<!-- <a style="float: right;" href="<?=($back_url);?>" class="btn btn-blueButton "> Back</a> -->

	<!-- Nilesh 25/04/2023 -->
	<?php if($user_role != 8) : ?>
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text"><?=$locations ? $locations->location_name : '';?> / Add Models</h3>
					<a href="<?=site_url('admin/model/bulk/upload');?>?location_id=<?=$location_id;?>" class="btn btn-white hidden" style="position: absolute; right: 38px; margin-top:14px; background-color: #F8FAFC"><img src="<?=site_url();?>assets/image_used/Group 1180.svg" width="16px" style="margin-right: 8px;">Bulk Upload</a>
				</div>
				<!-- <div class="action-switch">
					<a href="<?= site_url('admin/digital-twin-new/materials'); ?>" class="btn btn-secondary">Back</a>
				</div> -->
			</div>
		</div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<form class="m-login__form m-form" action="<?=site_url('admin/settings/digital_twin/DigitaltwinController/mouldStore');?>" method="post" id="registerForm" enctype="multipart/form-data" novalidate>
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<input type="hidden" name="location_id" value="<?=$location_id;?>">
				<p class="model-plan-note"><span class="req-star">*</span> Required fields</p>
				<div class="m-portlet__body">
					<table id="sample_2" class="table table-bordered resourceTbl model-plan-table">
						<thead>
							<tr>
								<th>Model/Product/SKU<span class="req-star">*</span></th>
								<th>FG/SAP Code<span class="req-star">*</span></th>
								<th>Multiplier<span class="req-star">*</span></th>
								<th>Active Multiplier<span class="req-star">*</span></th>
								<th class="model-col-weight"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Cavity Weight (g)', 'unitTip' => 'Weight of one cavity, in grams', 'unitRequired' => true)); ?></th>
								<th>Energy Multiplier<span class="req-star">*</span></th>
								<th class="model-col-ict"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Ideal Cycle Time (ms)', 'unitTip' => '1 sec = 1000 ms', 'unitRequired' => true)); ?></th>
								<!-- <th>ICT Frequency</th> -->
								<th>UploadImage</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>
									<input type="hidden" value="<?=(!empty($edit_data) ? $edit_data->mould_id : '');?>" name="id[]">
									<div class="form-group">
										<input type='text' class="form-control m-input" value="<?=(!empty($edit_data) ? $edit_data->mould_name : '');?>" name="mould_name[]"    placeholder="Model Name" required="required" data-msg-required="Please enter model name." />
									</div>
								</td>
								<td>
									<input type='text' class="form-control m-input" name="sap_code[]" value="<?=(!empty($edit_data) ? $edit_data->sap_code : '');?>"   placeholder="FG/SAP Code" required="required" data-msg-required="Please enter FG/SAP code." />
								</td>
								<td>
									<input type='number' class="form-control m-input" name="no_of_cavities[]" min="1"  value="<?=(!empty($edit_data) ? $edit_data->no_of_cavities : 1);?>"   placeholder="No. Of Cavities" required="required" data-msg-required="Please enter multiplier." data-msg-min="Multiplier must be at least 1." />
								</td>
								<td>
									<input type='number' class="form-control m-input" name="active_cavities[]"  step="0.1"  min="0" value="<?=(!empty($edit_data) ? $edit_data->active_cavities : "");?>"    placeholder="No. of Active Cavities" required="required" data-msg-required="Please enter active multiplier." data-rule-activenotgreater="true" />
								</td>
								<td>
									<input type='number' class="form-control m-input" name="cavity_weight[]" value="<?=(!empty($edit_data) ? $edit_data->cavity_weight : "");?>" min="0"    placeholder="e.g. 12" required="required" data-msg-required="Please enter cavity weight." data-msg-min="Cavity weight cannot be negative." />
								</td>
								<td>
									<input type='number' class="form-control m-input" name="energy_multipler[]" value="<?=(!empty($edit_data) ? $edit_data->energy_multipler : "");?>" min="0"    placeholder="Energy Multiplier" required="required" data-msg-required="Please enter energy multiplier." data-msg-min="Energy multiplier cannot be negative." />
								</td>
								<td>
									<input type='number' class="form-control m-input" name="ideal_cycle_time[]" min="1" value="<?=(!empty($edit_data) ? $edit_data->ideal_cycle_time : 1);?>" min="0"  placeholder="e.g. 1500" required="required" data-msg-required="Please enter ideal cycle time." data-msg-min="Ideal cycle time must be at least 1." /><span class="model-unit-note">1 sec = 1000 ms</span>
								</td>
								<!-- <td>
									<input type='number' class="form-control m-input" name="ict_frequency[]" min="0" value="<?=(!empty($edit_data) ? $edit_data->ict_frequency : "");?>"    placeholder="No. of Active Cavities" required="required" />
								</td> -->
								<td>
									<?php if(!empty($edit_data->model_image)) : ?>
										<a href="<?=site_url();?>/uploads/model_image/<?=$edit_data->model_image;?>" target="_blank" rel="noopener noreferrer" >
											<img src="<?=site_url();?>/uploads/model_image/<?=$edit_data->model_image;?>" width="100px" >
										</a>
									<?php endif; ?>
									<label for="file-upload" class="file-upload-button" data-text="Choose File">
										<input type="file" accept="image/*" class="form-control m-input"  name="model_image[]" id="file-upload" />
									</label>
								</td>
								<td align="center">
									<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="unitkpideleterow" data-rel="checkboxOptionTable" data-id="<?=(!empty($edit_data) ? $edit_data->mould_id : '');?>">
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
                                <button type="button" onclick="window.location.href='<?=(site_url('admin/mould/add/'));?><?=$location_id;?>?type=<?=$type?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
	<?php endif;?>
    <!-- end -->

	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display table-responsive model-plan-table" style="width:100%">
				<thead>
					<tr> 
						<th>Sr.No</th>
						<th>Resource</th>
						<th>Model/Product/SKU</th>
						<th>QR Code</th>
						<th>FG/SAP Code</th>
						<th>Multiplier</th>
						<th>Active Multiplier</th>
						<th class="model-col-weight"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Cavity Weight (g)', 'unitTip' => 'Weight of one cavity, in grams', 'unitRequired' => false)); ?></th>
						<th>Energy Multiplier</th>
						<th class="model-col-ict"><?php $this->load->view('layout/model_unit_header', array('unitLabel' => 'Ideal Cycle Time (ms)', 'unitTip' => '1 sec = 1000 ms', 'unitRequired' => false)); ?></th>
						<th>ICT Frequency</th>
						<?php if($user_role != 8) : ?>
							<th>Status</th>
						<?php endif;?>
						<!-- <th>Action</th> -->
					</tr>
				</thead>
				<tbody>
					<?php if(!empty($mould_list)) : $i = 0; ?>
						<?php foreach ($mould_list as $key => $row) {
							$location = $this->Sitefunction->getIdWiseData("locations","location_id",$row->location_id);
							$i++;
							$qr_code = "";
							if($row->model_qrcode && file_exists(QR_CODE_PATH."models/".$row->model_qrcode)){
								$qr_code = site_url().QR_CODE_PATH."models/".$row->model_qrcode;
							}
							?>
							<tr>
								<td><?=$i;?></td>
								<td><?=$locations ? $locations->location_name : '';?></td>
								<td><?=$row->mould_name;?></td>
								<td>
								<?php if($qr_code != "") : ?>
									<a href="<?=$qr_code;?>" class=" ml-2" target="_blank" rel="noopener noreferrer" style="padding: 15px 10px 12px 10px;"><img src="<?=$qr_code;?>" width="30"></a>
								<?php endif; ?>
								</td>
								<td><?=$row->sap_code ?? '';?></td>
								<td><?=$row->no_of_cavities;?></td>
								<td><?=$row->active_cavities;?></td>
								<td><?=$row->cavity_weight;?></td>
								<td><?=$row->energy_multipler;?></td>
								<td><?=$row->ideal_cycle_time;?></td>
								<td><?=$row->ict_frequency ?? 0;?></td>
								<?php if($user_role != 8) : ?>
									<td>
										<span class="m-switch m-switch--outline m-switch--warning">
											<label>
												<input type="checkbox" class="model_status" name="model_status" rel="<?=$row->mould_id?>" <?=($row->model_status == 1 ? "checked" : "");?> id="model_status">
												<span></span>
											</label>
										</span>
										<!-- <input type="checkbox" value="<?=$row->model_status;?>" <?=($row->model_status == 1 ? "checked" : "");?> onclick="model_status(this);" id="model_status" style="width:18px;height:18px;" rel="<?=$row->mould_id?>" name="model_status"> -->
									</td>
								<?php endif;?>
									<!-- <td>
										<a href="<?=site_url('admin/mould/add/');?><?=$location_id?>?mould_id=<?=$row->mould_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
										<a class="btn action_btn" href="<?=site_url('admin/settings/digital_twin/DigitaltwinController/deletemould/');?><?=$row->mould_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
									</td> -->
							</tr>
						<?php } ?>
					<?php endif; ?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>
			
<?php $this->load->view("layout/footer");?>
<?php $this->load->view('layout/model_unit_tip_assets'); ?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
		"bSort":false,
        "ordering": false,
        "autoWidth": false,
        order: [],
        dom: 'fBrtlip',
        buttons: [
            //'excel'
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
				exportOptions: {
                    format: {
                        body: function(data, row, column, node) {
                            // Get the actual DOM node instead of HTML string
                            var cellContent = $(node).text().trim();    
                            // Check switch state
                            if ($('.model_status').is(':checked') && column === 11) {
                                return cellContent + ' Active '; // Append 'Active' if switch is checked
                            }
                            if ($('.model_status').not(':checked') && column === 11) {
                                return cellContent + ' Disabled '; // Append 'Disabled' if switch is not checked
                            }
                            return cellContent;
                        }
                    }
                },
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        "drawCallback": function( settings ) {
            $(".company_status_change").bootstrapSwitch();
        },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
    $('#sample_2').dataTable({
        "paging":   false,
        "ordering": false,
        "info":     false,
        "searching": false
    });
    var j = 1;
    $(".addNewRow").on("click", function (){
    	j++;
    	var rowHtml = 	`<tr>
							<td>
								<input type="hidden" value="" name="id[]">
								<div class="form-group">
									<input type="text" class="form-control m-input" value="" name="mould_name[]" placeholder="Model Name" required="required" data-msg-required="Please enter model name." />
								</div>
							</td>
							<td>
								<input type="text" class="form-control m-input" name="sap_code[]" value="" placeholder="FG/SAP Code" required="required" data-msg-required="Please enter FG/SAP code." />
							</td>
							<td>
								<input type="number" class="form-control m-input" name="no_of_cavities[]" min="1"  value="1" placeholder="No. Of Cavities" required="required" data-msg-required="Please enter multiplier." data-msg-min="Multiplier must be at least 1." />
							</td>
							<td>
								<input type="number" class="form-control m-input" name="active_cavities[]" step="0.1" min="0" value="" placeholder="No. of Active Cavities" required="required" data-msg-required="Please enter active multiplier." data-rule-activenotgreater="true" />
							</td>
							<td>
								<input type="number" class="form-control m-input" name="cavity_weight[]" value="" min="0"   placeholder="e.g. 12" required="required" data-msg-required="Please enter cavity weight." data-msg-min="Cavity weight cannot be negative." />
							</td>
							<td>
								<input type="number" class="form-control m-input" name="energy_multipler[]" value="" min="0" placeholder="Energy Multiplier" required="required" data-msg-required="Please enter energy multiplier." data-msg-min="Energy multiplier cannot be negative." /></td><td><input type="number" class="form-control m-input" name="ideal_cycle_time[]" min="1" value="1" placeholder="e.g. 1500" required="required" data-msg-required="Please enter ideal cycle time." data-msg-min="Ideal cycle time must be at least 1." /><span class="model-unit-note">1 sec = 1000 ms</span>
							</td>
							<td>
								<label for="file-upload" class="file-upload-button" data-text="Choose File">
									<input type="file" accept="image/*" class="form-control m-input"  name="model_image[]" id="file-upload" />
								</label>
							</td>
							<td align="center">
								<img src="<?= site_url(); ?>assets/image_used/Delete.svg" class="unitkpideleterow" data-rel="checkboxOptionTable" data-id="">
							</td>
						</tr>`;
    	var $newRow = $(rowHtml);
    	assignMouldRowIds($newRow);
    	$("#sample_2").append($newRow);
    });
    $(document).on('click','.unitkpideleterow',function(){
        var id = $(this).attr("data-id");
        if(typeof id !='undefined' && id != ''){
            var dtConfirmTarget = $(this);
//@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
                dtConfirmTarget.parent().parent().remove();
                // deletebooleanKPI(id);
            
    }
});
        }else{
            $(this).parent().parent().remove();
        }
    });
    function delete_mould(id){
    	$.ajax({
            type: 'get',
            url: site_url+"admin/settings/digital_twin/DigitaltwinController/deletemould/"+id,
            data: {id:id},
            success: function (data) {
            }
        });
    }
    function functionDeleteRow(deleteId = "1"){
    	var id = $(this).attr("data-id");
    	var divRow = "#rowId_"+deleteId;
        if(typeof id !='undefined' && id != ''){
        	//@Nilesh@16102026##-Delete confirm uses the shared Digital Twin popup
showDtConfirmSwal('Delete', 'Are you sure to delete!', 'Yes, Delete').then(function(result) {
    if (result.isConfirmed) {
				$(divRow).remove();
	        
    }
});
        }else{
        	$(divRow).remove();
        }
    }

	// @Nilesh@16082024##- model status chagnes 
	//function model_status(thisStatus) {
	$(document).on('change', '.model_status', function(e) {
		e.preventDefault(); // Prevent immediate toggle
    	var $this = $(this);
		var status_state = e.target.checked; // Use the `state` parameter to determine the status
    	var status = status_state == true ? 'Enable' : 'Disable';
    	var model_id = $this.attr("rel");

		//var model_id = $(thisStatus).attr("rel");
		//var $this = $(thisStatus);
		//status = thisStatus.checked == true ? 'Enable' : 'Disable';
		var csrf_token = '<?= $this->security->get_csrf_hash(); ?>';

		//@Nilesh@16102026##-Model status confirm uses the shared Digital Twin popup
		showDtConfirmSwal('Status', 'Do you really want to change the model status?', 'Yes').then(function(result) {
			if (result.isConfirmed) {
				// User confirmed the change, proceed with the status update
				$.ajax({
					type: 'POST',
					url: site_url + 'admin/reason_master/ReasonMasterController/modelStatusChange',
					data: {
						status: status,
						id: model_id,
						'csrf_token': csrf_token
					},
					success: function(data) {
						//@Nilesh@21102026##-Model status success uses the shared Digital Twin popup
						showDtResultSwal('Status', 'Updated!', 'Model status has been updated successfully.');
					},
					error: function(xhr, status, error) {
						$this.prop('checked', !status_state);
						//@Nilesh@21102026##-Model status error uses the shared Digital Twin popup
						showDtNoticeSwal('Error', 'Error!', 'An error occurred while updating model statuts.');
					}
				});
			} else {
				// User cancelled the change, revert the checkbox to its previous state
				$this.prop('checked', !status_state);
			}
		});
    });
	// end

	function isMouldActiveMultiplierAllowed(value, element) {
		var activeValue = Number(value);
		if (isNaN(activeValue) || activeValue <= 0) {
			return false;
		}
		var multiplierValue = Number($(element).closest("tr").find('input[name="no_of_cavities[]"]').val());
		if (!isNaN(multiplierValue) && multiplierValue > 0 && activeValue > multiplierValue) {
			return false;
		}
		return true;
	}

	function mouldActiveMultiplierMessage(element) {
		var activeValue = Number($(element).val());
		if (isNaN(activeValue) || activeValue <= 0) {
			return "Active multiplier must be greater than 0.";
		}
		var multiplierValue = Number($(element).closest("tr").find('input[name="no_of_cavities[]"]').val());
		return "Active multiplier cannot be greater than multiplier (" + multiplierValue + ").";
	}

	function placeMouldFieldError(error, element) {
		error.addClass("model-field-error");
		error.insertAfter(element);
	}

	function markMouldFieldInvalid(element, errorClass, validClass) {
		$(element).addClass(errorClass).removeClass(validClass);
	}

	function markMouldFieldValid(element, errorClass, validClass) {
		$(element).removeClass(errorClass).addClass(validClass);
	}

	var mouldFieldSeq = 0;

	function ensureMouldFieldId(element) {
		if (!element || element.id) {
			return;
		}
		mouldFieldSeq += 1;
		element.id = "mould_plan_field_" + mouldFieldSeq;
	}

	function assignMouldRowIds($row) {
		$row.find("input, select, textarea").each(function () {
			if (this.type === "hidden" || this.type === "file" || this.type === "checkbox") {
				return;
			}
			ensureMouldFieldId(this);
		});
	}

	function collectMouldFormElements() {
		var validator = this;
		var seen = {};
		return $(this.currentForm)
			.find("input, select, textarea, [contenteditable]")
			.not(":submit, :reset, :image, :disabled")
			.not(this.settings.ignore)
			.filter(function () {
				if (!this.name) {
					return false;
				}
				ensureMouldFieldId(this);
				var key = validator.idOrName(this);
				if (seen[key] || !validator.objectLength($(this).rules())) {
					return false;
				}
				seen[key] = true;
				return true;
			});
	}

	function shouldRecheckMouldField($field) {
		return $field.hasClass("error") || $.trim($field.val()) !== "";
	}

	$(document).ready(function () {
		if (!$.fn.validate) {
			return;
		}
		$.validator.addMethod("activenotgreater", function (value, element) {
			if (this.optional(element)) {
				return true;
			}
			return isMouldActiveMultiplierAllowed(value, element);
		}, function (params, element) {
			return mouldActiveMultiplierMessage(element);
		});

		$("#sample_2 tbody tr").each(function () {
			assignMouldRowIds($(this));
		});

		var $form = $("#registerForm");
		var validator = $form.data("validator") || $form.validate();
		validator.settings.errorPlacement = placeMouldFieldError;
		validator.settings.highlight = markMouldFieldInvalid;
		validator.settings.unhighlight = markMouldFieldValid;
		validator.elements = collectMouldFormElements;
	});

	$(document).on("input change", 'input[name="active_cavities[]"]', function () {
		ensureMouldFieldId(this);
		if (shouldRecheckMouldField($(this))) {
			$(this).valid();
		}
	});

	$(document).on("input change", 'input[name="no_of_cavities[]"]', function () {
		var $active = $(this).closest("tr").find('input[name="active_cavities[]"]');
		ensureMouldFieldId($active.get(0));
		if ($.trim($active.val()) !== "") {
			$active.valid();
		}
	});
</script>


<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-switch.js" type="text/javascript"></script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
