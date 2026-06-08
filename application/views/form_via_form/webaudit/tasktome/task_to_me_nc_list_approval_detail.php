<?php $this->load->view("layout/header"); ?>

<style>
	.active_btn {
		background: #007bff !important;
		color: #fff;
		border-color: #343a40 !important;
	}

	.btn.btn-secondary {
		background: white;
		border-color: #b0b2b7;
		margin-right: 5px;
	}

	label {
		margin-bottom: inherit;
	}

	.btn.active {
		border: 2px solid #000 !important;
	}

	input[type="radio"] {
		display: none;
		/* Hide the default radio button */
	}

	/* @Maulik@12062024 */
	.hidden {
		display: none;
	}

	.dataTables_filter {
		margin-bottom: 5px !important;
	}
	input[type="radio"]:checked+label {
		/* background-color: #bbb; Change background color when checked */
		border: 2px solid #000;
	}
</style>
<style>
	a {
		color: inherit;
	}

	.card-title {
		color: black;
	}

	a:hover {
		color: #575962;
	}

	.card:hover {
		/* padding: 10px; */
		box-shadow: 0px 1px 7px -1px black;
		cursor: pointer;
		/* margin-bottom: 15px; */
	}

	.card {
		min-height: 200px
	}

	.pending {
		border-top: 3px solid #ffc107;
	}

	.completed {
		border-top: 3px solid #28a745;
	}

	.disable {
		/* border-top: 3px solid #777; */
		border-top: 3px solid #f4516c;
	}

	.sentForApproval{
		border-top: 3px solid #9AB9EB;
	}
	.modal-header .close {
		cursor: pointer;
	}
    
	.nclist_datatable tbody td{
		font-size: 14px;
	}
	.rowCheckbox, .selectAllCheckbox {
		transform: scale(1.5);
		margin: 5px;
	}
	thead, table.dataTable thead tr>.dtfc-fixed-left {
		background-color: #1e3f9d !important;
		color: #fff;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="float-left mt-3 mr-3">
					<?php
					//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
					// Get the previous URL from the cookie
					$backUrl = get_ttm_previous_url_cookie();
					// Check if the cookie exists and set a default value if it doesn't
					if (!$backUrl) {
						$backUrl = site_url().'admin/web/formviaform/tasktome/nc-audit-list'; 
					}
					?>
					<a type="button" class="btn btn-secondary" href="<?= $backUrl ?>">Back</a>
				</div>
				<div class="m-portlet__head-title float-left">
					<h3 class="m-portlet__head-text">
						NC Audit List Details
					</h3>
				</div>
				<div class="float-right mt-3 mr-3">
					<?php
					//@mitesh@12092025#TTMDynamicButtonForNCAuditApproval
					if($dynamic_button)
					{
						foreach($dynamicButtonData as $dynamic_button_data)
						{
						?>
						<a type="button" target="<?=$dynamic_button_data->disp_new_tab==0?'_self':'_blank'?>" class="btn btn-primary text-white" href="<?=$dynamic_button_data->button_url ?>"><?=$dynamic_button_data->button_name?></a>
						<?php
						}
					}
					?>
					<!-- <a type="button" class="btn btn-primary text-white" id="table_view" href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-audit-list-detail/<?= $audit_id ?>?screen=tabular_view">Switch to Table View</a> -->
					<!-- <a type="button" class="btn btn-primary text-white" id="table_view">Switch to Tabular View</a> -->
				</div>

			</div>
		</div>
		<div class="m-portlet__body">
			<!-- <div id="origional-view" style="<?= ($screen === 'tabular_view') ? 'display:none;' : '' ?>"> -->
				<!-- <div class="row nc_list">
				<?php
					// $this->load->view('form_via_form/webaudit/tasktome/task_to_me_nc_approval_list_detail_data',[
					// 	'nc_list'=>$nc_list
					// ]);
				?>
				</div> -->
				<!-- <div class="dt-more-container mt-2">
					<center><button class="loadMore btn btn-primary" style="<?= (!$is_more_data) ? 'display:none;' : '' ?>" onclick='formList()' rel=<?= $offset ?>>Load More</button></center>
				</div> -->
			<!-- </div> -->
			<?php //$this->load->view("layout/flash_messages"); //@kiran@27062024 ?>
			<div id="tabular-view" class="table-responsive">
				<?php
				if($_SERVER['HTTP_HOST'] == HERO_URL)
				{
					$selectedModuleId = $this->module_id;
					$moduleDepartment = $this->db->query("SELECT module_department FROM modules WHERE module_id = ($selectedModuleId)")->row();
					if($moduleDepartment)
					{
						$modDept = $moduleDepartment->module_department;
						if(in_array($modDept, [2]))
						{
							?>
							<a style="float: right;margin-bottom: 25px;" target="_blank" type="button" class="btn btn-primary text-white" href="https://dfos.heromotocorp.com/dfos/admin/bold-report/view?reporturl=https://dfosreport.heromotocorp.com/reporting/site/site1/reports/252650af-d38c-4c7e-a88d-777ebd04246d/Hero_moto_corp/Hero%20Action%20Plan%20report?audit_id=<?= $audit_id ?>">Action Report</a>
							<?php
						}
					}
				}
				?>
			<!-- <div id="tabular-view" style="<?= ($screen === 'tabular_view') ? '' : 'display:block;' ?>"> -->
				<h4 class="card-title"><?= $data->form_name ?></h4>
				<?php
				foreach($grouped as $nc_form_id => $nc_list)
				{	
				?>
					<form id="audit_list_form" action="<?= site_url(); ?>admin/web/formviaform/auditStatus" method="post" style="margin-top: 30px;">
						<table data-nc-form-id="<?= $nc_form_id ?>" class="sample_1_<?=$nc_form_id?> nclist_datatable table table-bordered display nowrap dataTable no-footer" style="width: 100%;" role="grid">
							<thead>
								<tr>
									<th><input type="checkbox" name="" class="selectAllCheckbox" data-nc-form-id="<?= $nc_form_id ?>" id="selectAll_<?=$nc_form_id?>"> All</th>
									<th>Action</th>
									<th>Remark</th>
									<th><?= $dynamic_labels->app_question ? $dynamic_labels->app_question : 'Question' ?></th>
									<?php
									//@mitesh@11022026#AnswerRemarkColumn
									if($_SERVER['HTTP_HOST'] == HERO_URL)
									{
										?>
										<th>Process No</th>
										<?php
									}
									?>
									<?php if (isset($dynamic_labels->app_answer) && $dynamic_labels->app_answer !== '') { ?>
										<th><?= $dynamic_labels->app_answer ? $dynamic_labels->app_answer : 'Answer';  ?></th>
									<?php } ?>
									
									<!-- @mitesh@10022026#AnswerRemarkColumn -->
									
									<th><?=($_SERVER['HTTP_HOST'] == HERO_URL) ? 'NC Observation' : 'Answer Remark';?></th>
									
									<?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
										<th><?= $dynamic_labels->submitted_by_list ?></th>
									<?php } ?>
									<!-- <?php if (isset($dynamic_labels->ticket_no_list) && $dynamic_labels->ticket_no_list !== '') { ?>
										<th><?= $dynamic_labels->ticket_no_list ?></th>
									<?php } ?> -->
									<?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
										<th><?= $dynamic_labels->audit_date_list ?></th>
									<?php } ?>
									<!--@gunjan@04072024-Add closure form question as header-->
									<?php
									if($nc_list[0]->option_nc_form_id!='')
									{
										$this->db->select("fvf_main_field_name");
										$this->db->from('form_via_form_main_fields');
										$this->db->where('fvf_main_form_id', $nc_list[0]->option_nc_form_id);
										$query = $this->db->get();
										$closureFormQuestions = $query->result();
										$questionNumRows = $query->num_rows();
										foreach ($closureFormQuestions as $row) { ?>
											<th><?php echo $row->fvf_main_field_name; ?></th>
										<?php } 
									}?>	
									<!--@end -->
									
									<!--@gunjan@24062024-Add status-->
									<th>NC Closure Status</th> 
									<th>Sent for Approval Status</th>
									<th>Approval Status</th>
									<!--@end -->
								</tr>
							</thead>
							<tbody>
								<?php $i=1;
								foreach ($nc_list as $data) :  

								//@gunjan@25062024-Add is_remak_checked column on basis of main ans id
									//$approvalData = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_ans_id"=>$data->answer_id))[0] ?? "";
									$moduleId = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_ans_id"=>$data->fvf_main_form_id))[0] ?? "";
									//@end 

									$this->db->select("a.fvf_main_audit_id,ans.*");
									$this->db->from('form_via_form_main_audits a');
									$this->db->join('form_via_form_main_audit_answers ans', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
									$this->db->where('nc_id', $data->answer_id);
									$this->db->order_by('a.fvf_main_audit_id', 'DESC');//@kiran@01092025 - NC approval detail - show latest audit submitted against NC first
									$query = $this->db->get();
									$auditDetails1 = $query->result(); 
									$numRows = $query->num_rows();

									// @Maulik@17062024 add status field and color based on task_status
									$statusText = '';
									$backgroundColor = '';

									if ($data->process_cate_auditcolor != "") {
										$backgroundColor = $data->process_cate_auditcolor;
									} else {
										if ($data->task_status == 1) {
											$statusText = 'Pending';
											$backgroundColor = '#ffc107';
										} elseif ($data->task_status == 2) {
											if($_SERVER['HTTP_HOST'] == HERO_URL)
											{
												$statusText = 'Submitted';
												$backgroundColor = '#90ee90';
											}
											else
											{
												$statusText = 'Completed';
												$backgroundColor = '#90ee90';
											}
										}
									}

									?>
									<tr style="<?php 
												if ($data->process_cate_auditcolor != "") {
													echo "background-color: $data->process_cate_auditcolor;";
												} else {
													if ($data->task_status == 1) {
														echo "background-color: #ffc107;";
													} elseif ($data->task_status == 2) {
														echo "background-color: #90ee90;";
													}
												}
											?>color:black;">
											<!--@gunjan@24062024-Checkbox for multiple select-->
											<td style="background-color: <?= $backgroundColor; ?>; color: black;">
											<?php //if($data->task_status == 2 && $data->is_remark_checked == 1 && $data->fvf_nc_approvers == 1) { ?> 
											<?php if($data->show_checkbox == 1) { ?>
											<input type="checkbox" class="rowCheckbox rowCheckbox_<?=$nc_form_id?>" data-nc-form-id="<?=$nc_form_id?>" name="approveAudit[]" id="approveAudit<?=$i?>" onclick="checkBox('<?=$nc_form_id?>')" value="<?php echo $data->answer_id; ?>">
										<?php } ?>
											<input type="hidden" name="userId" value="<?php echo $data->user_id; ?>">
												<!-- <input type="checkbox" name="approveAudit[]" id="approveAudit" value="<?php echo $data->answer_id; ?>"> -->
											</td>
										
										<td style="background-color: <?= $backgroundColor; ?>; color: black;">
											<?php 
											if($data->show_checkbox == 1){
												?>
											<select class="form-control action-dropdown" name="action_dropdown[<?= $data->answer_id ?>]" data-id="<?= $data->answer_id ?>" style="display:none;">
												<option value="" selected disabled>Select</option>
												<option value="Approve">Approve</option>
												<option value="Reject">Reject</option>
											</select>
											<?php
											}else{
												echo "";
											}
											?>
										</td>
										<td style="background-color: <?= $backgroundColor; ?>; color: black;">
											<?php 
											if($data->show_checkbox == 1){
											?>
											<textarea class="form-control remark-input" name="remark_input[<?= $data->answer_id ?>]" id="remark_<?= $data->answer_id ?>" style="display:none;" disabled>
											<?= $data->answer_remark ?? ''; ?>
											</textarea>
											<?php
											}
											?>
										</td>

										<td style="background-color: <?= $backgroundColor; ?>; color: black;">
										<?= $data->question_name ?>
										</td>
										<!-- @uditprajapati@13062024-Add answer column in table 
										//@kiran@06092025 - column mismatch issue resolved -->

										<?php
										if($_SERVER['HTTP_HOST'] == HERO_URL)
										{
											$sectionName = $data->fvf_section_name;
											$sectionName = explode("-", $sectionName);
											$processNo = isset($sectionName[0])?trim($sectionName[0]):"-";
											?>
											<td><?=is_numeric($processNo)?$processNo:'-';?></td>
											<?php
										}
										?>

										<?php if (isset($dynamic_labels->app_answer) && $dynamic_labels->app_answer !== '') { ?>
										<td>
											<?= $data->answer ?? '' ?>
										</td>
										<?php } ?>

										<!-- @mitesh@10022026-#AnswerRemarkColumn -->
										<td>
											<?= $data->answer_remark ?? ''; ?>
										</td>
									
										
										<?php if (isset($dynamic_labels->submitted_by_list) && $dynamic_labels->submitted_by_list !== '') { ?>
											<td><?= $data->audited_by ?></td>
										<?php } ?>

										<!-- <?php if (isset($dynamic_labels->ticket_no_list) && $dynamic_labels->ticket_no_list !== '') { ?>
											<td><?= $data->audit_id ?></td>
										<?php } ?> -->

										<?php if (isset($dynamic_labels->audit_date_list) && $dynamic_labels->audit_date_list !== '') { ?>
											<td><?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?></td>
										<?php } ?>
										<?php
											//@gunjan@04072024-Staus background color as per nc_appropver_status column
											if($data->is_remark_checked==1)
											{
												$sentForApprovalStatus = 'Sent for approval';
												$sentForApprovalStatusbackgroundColor = '#9AB9EB';
											}
											//elseif($data->is_remark_checked==2)
											else
											{
												$sentForApprovalStatus = 'Closed';
												$sentForApprovalStatusbackgroundColor = '#90ee90';
											}
											// elseif($data->is_remark_checked==3)
											// {
											// 	$approveStatus = 'Reject';
											// 	$approveStatusbackgroundColor = '#f4516c';
											// }
											// else{
											// 	$approveStatus = 'Pending';
											// 	$approveStatusbackgroundColor = '#ffc107';
											// }
											//@end
										
										//@gunjan@28062024-Staus background color as per is_remark_checked column
											if($data->nc_approve_status==1)
											{
												$approveStatus = 'Approved';
												$approveStatusbackgroundColor = '#90ee90';
											}
											elseif($data->nc_approve_status==2)
											{
												$approveStatus = 'Reject';
												$approveStatusbackgroundColor = '#f4516c';
											}
											elseif($data->nc_approve_status==3)
											{
												$approveStatus = 'Return';
												$approveStatusbackgroundColor = '#ffc107';
											}
											else{
												$approveStatus = 'Pending';
												$approveStatusbackgroundColor = '#ffc107';
											}
											//@end
										?>

										<!--@gunjan@04072024-Add closure form answer as td-->
										<?php $i=0;
										for($k = 1; $k <= $questionNumRows; $k++) {
											$details = $auditDetails1[$i];
											if($details->answer!='') 
											{ 
												$ans = $details->answer;
												if($details->fvf_main_field_type == 'Attachment')
												{
													$ans = '<a href="'.base_url().'uploads/form_via_form/answertype_attachment/'.$ans.'" target="_blank">View '.$details->fvf_main_field_name.'</a>';
												}
											} 
											else 
											{ 
												$ans = ''; 
											}
											?>
												<td>
													<?php
													echo $ans; 
													?>
												</td>
											<?php $i++; 
										}
										//echo $questionNumRows;echo "<pre>";print_r($auditDetails1);
										?>
										<!-- @end -->
										<!--@gunjan@25062024-Add is_remak_checked and task_status column-->
											<td style="background-color: <?= $backgroundColor; ?>; color: black;">
												<?= $statusText; ?>
											</td>
											
											<td style="background-color: <?= $sentForApprovalStatusbackgroundColor; ?>; color: black;">
												<?= $sentForApprovalStatus; ?>
											</td>

											<td style="background-color: <?= $approveStatusbackgroundColor; ?>; color: black;">
												<?= $approveStatus; ?>
											</td>
										<!-- @end -->
									</tr>
								<?php $i++;
							endforeach; ?>
							</tbody>
						</table>
						
						<button type="submit" name="action" id="submitButton_<?= $nc_form_id ?>" class="btn btn-primary text-white" style="display:none;">Submit</button>
					</form>
				<?php
				}
				?>
			</div>
		</div>
	</div>
</div>

<!-- Filter Modal -->
<?php $this->load->view('form_via_form/webaudit/tasktome/task_to_me_filter_modal', ['showAnserFilter' => false, 'showResourceFilter' => false]); ?>
<!-- /.Filter Modal -->

<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<!-- FixedColumns -->
<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

<script>
	//$('#approveAudit').on('click', function(e) {
	var total=0;
	var checked;
	function checkBox(ncFormId)
	{
		//@bhavesh-25022026 Code modificaation for showing approval button
		var visibleRows = $('.sample_1_'+ncFormId).DataTable().rows({ page: 'current' }).nodes();
		var getCheckedBoxes = $(visibleRows)
			.find('input.rowCheckbox_'+ncFormId)
			.filter(':checked').length;

		var visibleCheckboxes = $(visibleRows)
									.find('input.rowCheckbox_'+ncFormId)
									.length;
		
		if (visibleCheckboxes === 0) {
			$('#selectAll_'+ncFormId).hide();
		} else {
			$('#selectAll_'+ncFormId).show();
		}
		
		if (getCheckedBoxes === 0) {
			$('#submitButton_'+ncFormId).hide();
		} else {
			$('#submitButton_'+ncFormId).show();
		}

		total = $('input.rowCheckbox_'+ncFormId, visibleRows).length;
		checked = $('input.rowCheckbox_'+ncFormId+':checked', visibleRows).length;

		$('#selectAll_'+ncFormId).prop('checked', total > 0 && total === checked);

		//@mitesh@18052026 - New functionality for rejecting individual NCs with remarks
		$('input.rowCheckbox_'+ncFormId, visibleRows).each(function() {
			var rowId = $(this).val();
			var actionDropdown = $('.action-dropdown[data-id="' + rowId + '"]');
			var remarkInput = $('#remark_' + rowId);
			if ($(this).is(':checked')) {
				actionDropdown.show();
			} else {
				actionDropdown.hide();
				actionDropdown.val('');
				actionDropdown.css('border-color', '');
				remarkInput.hide();
				remarkInput.val('');
				remarkInput.css('border-color', '');
				remarkInput.prop('required', false);
				remarkInput.prop('disabled', true);
			}
		});
		//@bhavesh-25022026 End Code modificaation for showing approval button

		// $('#approvalButton').show();
		// $('#rejectButton').show();
	}
	var dynamicLabel = JSON.parse('<?= json_encode($dynamic_labels); ?>');

	function searchFilter() {
		var filter_search = $('.search_filter').val(); //$('.search_filter').checked();
		if (filter_search != undefined || filter_search != '') {
			var offset = 0;
		}
		$('.loadMore').attr('rel', 0)
		formList();
	}

	var xhr;

	function formList() {
		if (xhr && xhr.readyState !== 4) {
			// If so, abort it
			xhr.abort();
		}
		var filter_status = $('.search_filter').val();
		var offset = $('.loadMore').attr('rel');
		if (offset == 0) {
			document.querySelector('.nc_list').innerHTML = '';
		}

		//FilterData
		var formDataArray = $('#filter').serializeArray();
		var formDataObject = {};
		$.each(formDataArray, function(index, item) {
			formDataObject[item.name] = item.value;
		});
		//FilterData

		// $('.loadMore').hide();
		xhr = $.ajax({
			type: 'POST',
			url: site_url + 'admin/form_via_form/webaudit/v3web/FormWebTaskToMeController/ncAuditTaskListDetailFilter',
			data: {
				audit_id: <?= $data->audit_id ?>,
				offset: offset,
				filter: formDataObject
			},
			success: function(data) {
				// console.log(filter_status);
				data = JSON.parse(data);
				document.querySelector('.nc_list').insertAdjacentHTML('beforeend',data.view);//@mitesh-24062024-Bind view that came from api so no need to redneer via javascript
				
				$('.loadMore').attr('rel', data.offset);
				if (!data.is_more_data) {
					$('.loadMore').hide()
				} else {
					$('.loadMore').show()
				}
				if (formDataObject) {
					$('#clear_filter').show();
				}
				$('#exampleModal').modal('hide');
			}
		});

	}


	window.addEventListener('pageshow', function() {
		if (event.persisted || (window.performance && window.performance.navigation.type == 2)) {
			var filter_status = $('.search_filter').val();
			if (filter_status == 2) {
				searchFilter();
				$('.search_filter').val(filter_status).trigger('change');
			}
		}
	});

	// $('.search_filter').select2({
	// 	minimumResultsForSearch: Infinity
	// });
</script>

<!-- @Maulik@12062024 - Tabular view -->
<script>
	//@bhavesh-24022026 Select all option provide to approve audit
	$('.selectAllCheckbox').click(function() {
		var ncFormId = $(this).data('nc-form-id');
		$('.rowCheckbox_'+ncFormId).prop('checked', this.checked);
		checkBox(ncFormId);
	});
	$(document).ready(function() {
		var url = new URL(window.location.href);
		var screenParam = url.searchParams.get('screen');

		// Set the initial button text and href based on the URL parameter
		if (screenParam === 'tabular_view') {
			$('#table_view').text('Switch to Normal View');
			url.searchParams.delete('screen');
			$('#table_view').attr('href', url.toString());
		} else {
			$('#table_view').text('Switch to Tabular View');
			url.searchParams.set('screen', 'tabular_view');
			$('#table_view').attr('href', url.toString());
		}

		// Handle button click event
		$('#table_view').on('click', function(e) {
			e.preventDefault(); // Prevent default link behavior

			var url = new URL(window.location.href);
			var screenParam = url.searchParams.get('screen');
			// Show the loader
			var loader = $('<div class="ajax-loader"></div>').appendTo('body');

			// Toggle the screen parameter
			if (screenParam === 'tabular_view') {
				url.searchParams.delete('screen');
				$('#table_view').text('Switch to Tabular View');
			} else {
				url.searchParams.set('screen', 'tabular_view');
				$('#table_view').text('Switch to Normal View');
			}

			// Update the href attribute and reload the page
			$('#table_view').attr('href', url.toString());
			window.location.href = url.toString();
			$.ajax({
				url: url.toString(),
				type: 'GET',
				success: function(data) {},
				complete: function() {
					// Hide the loader
					loader.remove();
				}
			});
		});

		//@bhavesh-24022026 Table column freeze and redesign
		var table;
		var ncFormId;
		$(".nclist_datatable").each(function(){
			ncFormId = $(this).data('nc-form-id');
			table = $(this).DataTable({
				order: [],
				dom: 'lBfrtip',
				pageLength: 100,
				lengthChange: false,
				ordering: false,
				scrollX: true,
				scrollY: 400,
				scrollCollapse: true,
				autoWidth: false,
				fixedColumns: {
					left: 4
				},
				columnDefs: [
					{ 
						targets: [1], // Action
						createdCell: function (td) {
							$(td).css({
								"min-width": "110px",
								"width": "110px"
							});
						}
					},
					{ 
						targets: [2], // Remark
						createdCell: function (td) {
							$(td).css({
								"min-width": "130px",
								"width": "130px"
							});
						}
					},
					{ 
						targets: [3], // Question
						createdCell: function (td) {
							$(td).css({
								"min-width": "250px",
								"width": "250px"
							});
						}
					}
					<?php if($_SERVER['HTTP_HOST'] != HERO_URL): ?>
					,{ 
						targets: [4],
						createdCell: function (td) {
							$(td).css({
								"min-width": "200px",
								"max-width": "200px",
								"width": "200px"
							});
						}
					}
					<?php endif; ?>
				]
			});

			table.columns.adjust();

			// Run on load
			checkBox(ncFormId);

			// Run on pagination / search / filter
			table.on('draw', function () {
				checkBox(ncFormId);
			});
		});
		//@bhavesh-24022026 End Table column freeze and redesign
	});
</script>
<script>
	//@mitesh@06042026#RejectRemarkForNCAudit //@mitesh@18052026 - New functionality for rejecting individual NCs with remarks
	$(document).on('change', '.action-dropdown', function() {
		var rowId = $(this).data('id');
		var action = $(this).val();
		if (action === 'Reject') {
			$('#remark_' + rowId).prop('disabled', false);
			$('#remark_' + rowId).prop('required', true);
			$('#remark_' + rowId).show();
		} else {
			$('#remark_' + rowId).prop('disabled', true);
			$('#remark_' + rowId).prop('required', false);
			$('#remark_' + rowId).val('');
			$('#remark_' + rowId).hide();
		}
	});

	$(document).on('click', '[id^=submitButton_]', function (e) {
		// Check if any visible rejection remarks for selected rows are empty
		var isValid = true;
		var form = $(this).closest('form');
		var errorMsg = 'Please enter rejection remark for selected rejected items.';
		
		form.find('.rowCheckbox:checked').each(function() {
			var rowId = $(this).val();
			var actionDropdown = form.find('.action-dropdown[data-id="' + rowId + '"]');
			var action = actionDropdown.val();
			
			if (!action) {
				isValid = false;
				actionDropdown.css('border-color', 'red');
				errorMsg = 'Please select an action for all selected rows.';
			} else {
				actionDropdown.css('border-color', '');
				
				if (action === 'Reject') {
					var remarkInput = form.find('#remark_' + rowId);
					if (!remarkInput.val().trim()) {
						isValid = false;
						remarkInput.css('border-color', 'red');
					} else {
						remarkInput.css('border-color', '');
					}
				}
			}
		});

		if (!isValid) {
			e.preventDefault();
			Swal.fire({
				icon: 'error',
				title: 'Oops...',
				text: errorMsg
			});
			return false; // Prevent submission
		}

		$("#loading_ajax").show();
	});
</script>